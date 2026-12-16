<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_pengajuan_krs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        is_logged_in();

        $this->load->model('M_Pengajuan_Krs');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Pa');
        $this->load->model('M_Periode');
    }


    /**
     * =========================================================
     * RIWAYAT PENGAJUAN
     * =========================================================
     */
    public function index()
    {
        $data['title'] =
            'Pengajuan Pembukaan Periode KRS';

        $data['table'] =
            'Riwayat Pengajuan Pembukaan Periode KRS';

        $data['user'] = akses();


        // =====================================================
        // PASTIKAN HANYA MAHASISWA
        // =====================================================

        if (
            $data['user']['role']
            != 'mahasiswa'
        ) {
            show_error(
                'Anda tidak memiliki akses ke halaman ini.',
                403
            );
        }


        $nim =
            $data['user']['username'];

        $periode =
            $data['user']['semester'];


        // =====================================================
        // DATA MAHASISWA
        // =====================================================

        $data['mahasiswa'] =
            $this->M_Mahasiswa
            ->getByNimNew($nim);


        // =====================================================
        // DOSEN PA
        // =====================================================

        $data['pa'] =
            $this->M_Pa
            ->getByNim($nim);


        // =====================================================
        // RIWAYAT PENGAJUAN
        // =====================================================

        $data['pengajuan'] =
            $this->M_Pengajuan_Krs
            ->getByNim($nim);


        // =====================================================
        // CEK AKSES KRS
        //
        // Ini digunakan untuk mengetahui apakah mahasiswa
        // saat ini mempunyai akses KRS normal/individual.
        // =====================================================

        $data['akses_krs'] =
            $this->M_Pengajuan_Krs
            ->cekAksesKrs(
                $nim,
                $periode
            );


        // =====================================================
        // CEK KELAYAKAN MEMBUAT PENGAJUAN
        // =====================================================

        $data['kelayakan'] =
            $this->M_Pengajuan_Krs
            ->cekKelayakanPengajuan(
                $nim,
                $periode
            );


        // =====================================================
        // LOAD VIEW
        // =====================================================

        $this->load->view(
            'admin/templates/header',
            $data
        );

        $this->load->view(
            'admin/templates/sidebar',
            $data
        );

        $this->load->view(
            'admin/templates/navbar',
            $data
        );

        $this->load->view(
            'admin/module/mhs_pengajuan_krs/index',
            $data
        );

        $this->load->view(
            'admin/templates/footer',
            $data
        );
    }


    /**
     * =========================================================
     * FORM TAMBAH PENGAJUAN
     * =========================================================
     */
    public function tambah()
    {
        $data['title'] =
            'Pengajuan Pembukaan Periode KRS';

        $data['table'] =
            'Pengajuan Pembukaan Periode KRS';

        $data['user'] = akses();


        // =====================================================
        // PASTIKAN HANYA MAHASISWA
        // =====================================================

        if (
            $data['user']['role']
            != 'mahasiswa'
        ) {
            show_error(
                'Anda tidak memiliki akses ke halaman ini.',
                403
            );
        }


        $nim =
            $data['user']['username'];

        $periode =
            $data['user']['semester'];


        // =====================================================
        // DATA MAHASISWA
        // =====================================================

        $data['mahasiswa'] =
            $this->M_Mahasiswa
            ->getByNimNew($nim);


        // =====================================================
        // DOSEN PA
        // =====================================================

        $data['pa'] =
            $this->M_Pa
            ->getByNim($nim);


        // =====================================================
        // CEK KELAYAKAN PENGAJUAN
        //
        // Semua aturan dipusatkan di model.
        // =====================================================

        $data['kelayakan'] =
            $this->M_Pengajuan_Krs
            ->cekKelayakanPengajuan(
                $nim,
                $periode
            );


        // =====================================================
        // JIKA TIDAK BOLEH
        // =====================================================

        if (
            !$data['kelayakan']['boleh']
        ) {

            error(
                $data['kelayakan']['pesan']
            );

            redirect(
                'mhs_pengajuan_krs'
            );
        }


        // =====================================================
        // PENGAJUAN SEBELUMNYA
        //
        // Biasanya hanya akan berisi record "ditolak"
        // jika mahasiswa sedang mengajukan ulang.
        // =====================================================

        $data['pengajuan'] =
            $this->M_Pengajuan_Krs
            ->getByNimPeriode(
                $nim,
                $periode
            );


        // =====================================================
        // LOAD VIEW
        // =====================================================

        $this->load->view(
            'admin/templates/header',
            $data
        );

        $this->load->view(
            'admin/templates/sidebar',
            $data
        );

        $this->load->view(
            'admin/templates/navbar',
            $data
        );

        $this->load->view(
            'admin/module/mhs_pengajuan_krs/form',
            $data
        );

        $this->load->view(
            'admin/templates/footer',
            $data
        );
    }


    /**
     * =========================================================
     * SIMPAN PENGAJUAN
     * =========================================================
     */
    public function simpan()
    {
        $data['user'] = akses();


        // =====================================================
        // PASTIKAN HANYA MAHASISWA
        // =====================================================

        if (
            $data['user']['role']
            != 'mahasiswa'
        ) {
            show_error(
                'Anda tidak memiliki akses ke halaman ini.',
                403
            );
        }


        $nim =
            $data['user']['username'];

        $periode =
            $data['user']['semester'];


        // =====================================================
        // CEK KELAYAKAN
        //
        // WAJIB dicek ulang di server.
        // Jangan hanya mengandalkan halaman tambah().
        // =====================================================

        $kelayakan =
            $this->M_Pengajuan_Krs
            ->cekKelayakanPengajuan(
                $nim,
                $periode
            );


        if (
            !$kelayakan['boleh']
        ) {

            error(
                $kelayakan['pesan']
            );

            redirect(
                'mhs_pengajuan_krs'
            );
        }


        // =====================================================
        // VALIDASI ALASAN
        // =====================================================

        $alasan =
            trim(
                $this->input
                    ->post(
                        'alasan',
                        true
                    )
            );


        if (
            empty($alasan)
        ) {

            error(
                'Alasan pengajuan wajib diisi.'
            );

            redirect(
                'mhs_pengajuan_krs/tambah'
            );
        }


        // =====================================================
        // VALIDASI FILE
        // =====================================================

        if (
            empty($_FILES['file_surat']['name'])
        ) {

            error(
                'Surat pengajuan yang telah ditandatangani wajib diupload.'
            );

            redirect(
                'mhs_pengajuan_krs/tambah'
            );
        }


        // =====================================================
        // FOLDER UPLOAD
        // =====================================================

        $upload_path =
            FCPATH .
            'uploads/pengajuan_krs/';


        if (
            !is_dir(
                $upload_path
            )
        ) {

            mkdir(
                $upload_path,
                0755,
                true
            );
        }


        // =====================================================
        // CONFIG UPLOAD
        // =====================================================

        $config['upload_path'] =
            $upload_path;

        $config['allowed_types'] =
            'pdf|jpg|jpeg|png';

        $config['max_size'] =
            2048;

        $config['encrypt_name'] =
            TRUE;


        $this->load->library(
            'upload',
            $config
        );


        // =====================================================
        // UPLOAD FILE
        // =====================================================

        if (
            !$this->upload
                ->do_upload(
                    'file_surat'
                )
        ) {

            error(
                'File surat gagal diupload.<br>' .
                    $this->upload
                    ->display_errors(
                        '',
                        ''
                    )
            );

            redirect(
                'mhs_pengajuan_krs/tambah'
            );
        }


        $upload =
            $this->upload->data();


        // =====================================================
        // CEK DATA EXISTING
        // =====================================================

        $existing =
            $this->M_Pengajuan_Krs
            ->getByNimPeriode(
                $nim,
                $periode
            );


        // =====================================================
        // DATA PENGAJUAN
        // =====================================================

        $data_pengajuan = [

            'nim' =>
            $nim,

            'periode' =>
            $periode,

            'alasan' =>
            $alasan,

            'file_surat' =>
            $upload['file_name'],

            'status' =>
            'diajukan',

            'catatan_admin' =>
            null,

            'durasi_hari' =>
            null,

            'tgl_mulai' =>
            null,

            'tgl_akhir' =>
            null,

            'diverifikasi_oleh' =>
            null,

            'date_diajukan' =>
            date('Y-m-d H:i:s'),

            'date_verifikasi' =>
            null
        ];


        // =====================================================
        // JIKA RECORD LAMA ADA
        //
        // Hanya mungkin jika status sebelumnya "ditolak",
        // karena status lain sudah ditolak oleh
        // cekKelayakanPengajuan().
        // =====================================================

        if (
            $existing
        ) {

            // -------------------------------------------------
            // Hapus file lama
            // -------------------------------------------------

            if (
                !empty($existing['file_surat']) &&
                file_exists(
                    $upload_path .
                        $existing['file_surat']
                )
            ) {

                @unlink(
                    $upload_path .
                        $existing['file_surat']
                );
            }


            // -------------------------------------------------
            // Update
            // -------------------------------------------------

            $simpan =
                $this->M_Pengajuan_Krs
                ->update(
                    $existing['id'],
                    $data_pengajuan
                );
        } else {

            // -------------------------------------------------
            // Insert baru
            // -------------------------------------------------

            $simpan =
                $this->M_Pengajuan_Krs
                ->insert(
                    $data_pengajuan
                );
        }


        // =====================================================
        // CEK HASIL SIMPAN
        // =====================================================

        if (
            !$simpan
        ) {

            // Jika database gagal, hapus file baru
            if (
                file_exists(
                    $upload_path .
                        $upload['file_name']
                )
            ) {

                @unlink(
                    $upload_path .
                        $upload['file_name']
                );
            }


            error(
                'Pengajuan gagal disimpan. Silahkan coba kembali.'
            );

            redirect(
                'mhs_pengajuan_krs'
            );
        }


        // =====================================================
        // BERHASIL
        // =====================================================

        success(
            'Pengajuan pembukaan periode KRS berhasil dikirim.<br>' .
                'Silahkan menunggu proses verifikasi dari akademik.'
        );


        redirect(
            'mhs_pengajuan_krs'
        );
    }


    /**
     * =========================================================
     * DOWNLOAD TEMPLATE SURAT
     * =========================================================
     */
    public function template()
    {
        $data['user'] = akses();

        // =====================================================
        // PASTIKAN HANYA MAHASISWA
        // =====================================================
        if ($data['user']['role'] != 'mahasiswa') {
            show_error(
                'Anda tidak memiliki akses.',
                403
            );
        }

        $nim = $data['user']['username'];
        $periode = $data['user']['semester'];

        // =====================================================
        // DATA MAHASISWA
        // =====================================================
        $mahasiswa = $this->M_Mahasiswa->getByNimNew($nim);

        // =====================================================
        // DOSEN PA
        // =====================================================
        $pa = $this->M_Pa->getByNim($nim);

        // =====================================================
        // DATA IDENTITAS
        // =====================================================
        $nama = !empty($mahasiswa['nama'])
            ? $mahasiswa['nama']
            : $data['user']['nama'];

        $nama_pa = !empty($pa['nama_dosen'])
            ? $pa['nama_dosen']
            : '';

        $prodi = !empty($mahasiswa['nama_prodi'])
            ? $mahasiswa['nama_prodi']
            : '';

        // =====================================================
        // TANGGAL SURAT
        // =====================================================
        $bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $tanggal = date('d') . ' ' .
            $bulan[(int)date('m')] . ' ' .
            date('Y');


        // =====================================================
        // HTML SURAT
        // =====================================================
        $html = '
    <!DOCTYPE html>

    <html>

    <head>

        <meta charset="UTF-8">

        <title>
            Surat Permohonan Pembukaan Periode Input KRS
        </title>

        <style>

            @page {
                size: A4;
                margin: 1.8cm 2.2cm 1.5cm 2.2cm;
            }

            body {
                font-family: "Times New Roman", serif;
                font-size: 11pt;
                line-height: 1.35;
                margin: 0;
                padding: 0;
            }

            p {
                margin-top: 0;
                margin-bottom: 9px;
            }

            /* =================================================
               JUDUL
               ================================================= */

            .judul {
                text-align: center;
                font-weight: bold;
                text-decoration: underline;
                font-size: 13pt;
                line-height: 1.2;
                margin-bottom: 18px;
            }


            /* =================================================
               TUJUAN SURAT
               ================================================= */

            .tujuan {
                margin-bottom: 14px;
                line-height: 1.25;
            }


            /* =================================================
               IDENTITAS
               ================================================= */

            .identitas {
                border-collapse: collapse;
                margin-left: 15px;
                margin-top: 2px;
                margin-bottom: 12px;
            }

            .identitas td {
                padding: 1px 3px;
                vertical-align: top;
                line-height: 1.25;
            }

            .identitas .label {
                width: 105px;
            }

            .identitas .titik {
                width: 12px;
            }


            /* =================================================
               TANDA TANGAN
               ================================================= */

            .ttd {
                width: 100%;
                border-collapse: collapse;
                margin-top: 25px;
            }

            .ttd td {
                width: 50%;
                text-align: center;
                vertical-align: top;
                line-height: 1.25;
            }

            .ttd .spasi {
                height: 55px;
            }


            /* =================================================
               TEMBUSAN
               ================================================= */

            .tembusan {
                margin-top: 20px;
                font-size: 10.5pt;
                line-height: 1.25;
            }

            .tembusan ol {
                margin-top: 3px;
                margin-bottom: 0;
                padding-left: 22px;
            }

            .tembusan li {
                margin-bottom: 2px;
            }

        </style>

    </head>


    <body>


        <!-- =================================================
             JUDUL SURAT
             ================================================= -->

        <div class="judul">

            SURAT PERMOHONAN PEMBUKAAN
            <br>
            PERIODE INPUT KRS

        </div>


        <!-- =================================================
             TUJUAN SURAT
             ================================================= -->

        <div class="tujuan">

            Kepada Yth.
            <br>

            <b>
                Kepala Unit Teknologi Informasi dan Pangkalan Data
            </b>
            <br>

            <b>
                STAIN Sultan Abdurrahman Kepulauan Riau
            </b>
            <br>

            di-
            <br>

            Tempat

        </div>


        <!-- =================================================
             PEMBUKA
             ================================================= -->

        <p>
            Dengan hormat,
        </p>

        <p>
            Saya yang bertanda tangan di bawah ini:
        </p>


        <!-- =================================================
             IDENTITAS MAHASISWA
             ================================================= -->

        <table class="identitas">

            <tr>
                <td class="label">
                    Nama
                </td>

                <td class="titik">
                    :
                </td>

                <td>
                    ' . htmlspecialchars($nama) . '
                </td>
            </tr>

            <tr>
                <td class="label">
                    NIM
                </td>

                <td class="titik">
                    :
                </td>

                <td>
                    ' . htmlspecialchars($nim) . '
                </td>
            </tr>

            <tr>
                <td class="label">
                    Program Studi
                </td>

                <td class="titik">
                    :
                </td>

                <td>
                    ' . htmlspecialchars($prodi) . '
                </td>
            </tr>

        </table>


        <!-- =================================================
             ISI SURAT
             ================================================= -->

        <p>
            Dengan ini mengajukan permohonan pembukaan kembali
            periode input Kartu Rencana Studi (KRS) pada Sistem
            Informasi Akademik (SIAKAD) STAIN Sultan Abdurrahman
            Kepulauan Riau untuk periode perkuliahan
            <b>' . htmlspecialchars($periode) . '</b>.
        </p>


        <p>
            Adapun alasan pengajuan pembukaan kembali periode input
            KRS adalah sebagai berikut:
        </p>


        <!-- =================================================
             TEMPAT MENULIS ALASAN
             ================================================= -->

        <p style="margin-top: 5px; margin-bottom: 5px;">

            ........................................................................................................

            <br>

            ........................................................................................................

            <br>

            ........................................................................................................

        </p>


        <p>
            Demikian surat permohonan ini saya buat dengan
            sebenar-benarnya. Atas perhatian dan kebijaksanaan
            Bapak/Ibu, saya ucapkan terima kasih.
        </p>


        <!-- =================================================
             TANDA TANGAN
             ================================================= -->

        <table class="ttd">

            <tr>

                <td>

                    Mengetahui,
                    <br>

                    Dosen Pembimbing Akademik

                    <div class="spasi"></div>

                    <u>
                        ' . htmlspecialchars($nama_pa) . '
                    </u>

                </td>


                <td>

                    Bintan, ' . $tanggal . '

                    <br>

                    Pemohon,

                    <div class="spasi"></div>

                    <u>
                        ' . htmlspecialchars($nama) . '
                    </u>

                    <br>

                    NIM. ' . htmlspecialchars($nim) . '

                </td>

            </tr>

        </table>


        <!-- =================================================
             TEMBUSAN
             ================================================= -->

        <div class="tembusan">

            <b>
                Tembusan:
            </b>

            <ol>

                <li>
                    Wakil Ketua I STAIN Sultan Abdurrahman
                    Kepulauan Riau;
                </li>

                <li>
                    Kepala Program Studi
                    ' . htmlspecialchars($prodi) . ';
                </li>

                <li>
                    Kepala Subbag Akademik dan Kemahasiswaan.
                </li>

            </ol>

        </div>


    </body>

    </html>
    ';


        // =====================================================
        // DOWNLOAD
        // =====================================================

        $filename =
            'Template_Surat_Permohonan_Penginputan_KRS_' .
            $nim .
            '.doc';

        header(
            'Content-Type: application/msword'
        );

        header(
            'Content-Disposition: attachment; filename="' .
                $filename .
                '"'
        );

        header(
            'Content-Length: ' .
                strlen($html)
        );

        echo $html;

        exit;
    }
}
