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
    }

    /**
     * Riwayat pengajuan.
     */
    public function index()
    {
        $data['title'] = 'Pengajuan Pembukaan Periode KRS';
        $data['table'] = 'Riwayat Pengajuan Pembukaan Periode KRS';
        $data['user'] = akses();

        if ($data['user']['role'] != 'mahasiswa') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }

        $nim = $data['user']['username'];
        $periode = $data['user']['semester'];

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($nim);
        $data['pa'] = $this->M_Pa->getByNim($nim);
        $data['pengajuan'] = $this->M_Pengajuan_Krs->getByNim($nim);
        $data['akses_krs'] = $this->M_Pengajuan_Krs->cekAksesKrs($nim, $periode);
        $data['kelayakan'] = $this->M_Pengajuan_Krs->cekKelayakanPengajuan($nim, $periode);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_pengajuan_krs/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    /**
     * Form tambah pengajuan.
     */
    public function tambah()
    {
        $data['title'] = 'Pengajuan Pembukaan Periode KRS';
        $data['table'] = 'Pengajuan Pembukaan Periode KRS';
        $data['user'] = akses();

        if ($data['user']['role'] != 'mahasiswa') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }

        $nim = $data['user']['username'];
        $periode = $data['user']['semester'];

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($nim);
        $data['pa'] = $this->M_Pa->getByNim($nim);
        $data['kelayakan'] = $this->M_Pengajuan_Krs->cekKelayakanPengajuan($nim, $periode);

        if (!$data['kelayakan']['boleh']) {
            error($data['kelayakan']['pesan']);
            redirect('mhs_pengajuan_krs');
        }

        $data['pengajuan'] = $this->M_Pengajuan_Krs->getByNimPeriode($nim, $periode);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_pengajuan_krs/form', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    /**
     * Simpan pengajuan.
     */
    public function simpan()
    {
        $data['user'] = akses();

        if ($data['user']['role'] != 'mahasiswa') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }

        $nim = $data['user']['username'];
        $periode = $data['user']['semester'];

        // Cek kelayakan ulang di server.
        $kelayakan = $this->M_Pengajuan_Krs->cekKelayakanPengajuan($nim, $periode);

        if (!$kelayakan['boleh']) {
            error($kelayakan['pesan']);
            redirect('mhs_pengajuan_krs');
        }

        // Validasi alasan.
        $alasan = trim($this->input->post('alasan', true));

        if (empty($alasan)) {
            error('Alasan pengajuan wajib diisi.');
            redirect('mhs_pengajuan_krs/tambah');
        }

        // Validasi file.
        if (empty($_FILES['file_surat']['name'])) {
            error('Surat pengajuan yang telah ditandatangani wajib diupload.');
            redirect('mhs_pengajuan_krs/tambah');
        }

        // Folder upload.
        $upload_path = FCPATH . 'uploads/pengajuan_krs/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        // Konfigurasi upload.
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'pdf|jpg|jpeg|png';
        $config['max_size'] = 500;
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        // Upload file.
        if (!$this->upload->do_upload('file_surat')) {
            error(
                'File surat gagal diupload.<br>' .
                    $this->upload->display_errors('', '')
            );

            redirect('mhs_pengajuan_krs/tambah');
        }

        $upload = $this->upload->data();

        // Cek data existing.
        $existing = $this->M_Pengajuan_Krs->getByNimPeriode($nim, $periode);

        $data_pengajuan = [
            'nim' => $nim,
            'periode' => $periode,
            'alasan' => $alasan,
            'file_surat' => $upload['file_name'],
            'status' => 'diajukan',
            'catatan_admin' => null,
            'durasi_hari' => null,
            'tgl_mulai' => null,
            'tgl_akhir' => null,
            'diverifikasi_oleh' => null,
            'date_diajukan' => date('Y-m-d H:i:s'),
            'date_verifikasi' => null
        ];

        if ($existing) {
            // Hapus file lama.
            if (
                !empty($existing['file_surat']) &&
                file_exists($upload_path . $existing['file_surat'])
            ) {
                @unlink($upload_path . $existing['file_surat']);
            }

            // Update data.
            $simpan = $this->M_Pengajuan_Krs->update(
                $existing['id'],
                $data_pengajuan
            );
        } else {
            // Insert data baru.
            $simpan = $this->M_Pengajuan_Krs->insert($data_pengajuan);
        }

        // Cek hasil simpan.
        if (!$simpan) {
            if (file_exists($upload_path . $upload['file_name'])) {
                @unlink($upload_path . $upload['file_name']);
            }

            error('Pengajuan gagal disimpan. Silahkan coba kembali.');
            redirect('mhs_pengajuan_krs');
        }

        success(
            'Pengajuan pembukaan periode KRS berhasil dikirim.<br>' .
                'Silahkan menunggu proses verifikasi dari akademik.'
        );

        redirect('mhs_pengajuan_krs');
    }

    /**
     * Download template surat.
     */
    public function template()
    {
        $data['user'] = akses();

        if ($data['user']['role'] != 'mahasiswa') {
            show_error('Anda tidak memiliki akses.', 403);
        }

        $nim = $data['user']['username'];
        $periode = $data['user']['semester'];

        $mahasiswa = $this->M_Mahasiswa->getByNimNew($nim);
        $pa = $this->M_Pa->getByNim($nim);

        $nama = !empty($mahasiswa['nama'])
            ? $mahasiswa['nama']
            : $data['user']['nama'];

        $nama_pa = !empty($pa['nama_dosen'])
            ? $pa['nama_dosen']
            : '';

        $prodi = !empty($mahasiswa['nama_prodi'])
            ? $mahasiswa['nama_prodi']
            : '';

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $tanggal = date('d') . ' ' . $bulan[(int) date('m')] . ' ' . date('Y');

        $html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Pembukaan Periode Input KRS</title>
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

        .judul {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            font-size: 13pt;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .tujuan {
            margin-bottom: 14px;
            line-height: 1.25;
        }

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
    <div class="judul">
        SURAT PERMOHONAN PEMBUKAAN<br>
        PERIODE INPUT KRS
    </div>

    <div class="tujuan">
        Kepada Yth.<br>
        <b>Kepala Unit Teknologi Informasi dan Pangkalan Data</b><br>
        <b>STAIN Sultan Abdurrahman Kepulauan Riau</b><br>
        di-<br>
        Tempat
    </div>

    <p>Dengan hormat,</p>

    <p>Saya yang bertanda tangan di bawah ini:</p>

    <table class="identitas">
        <tr>
            <td class="label">Nama</td>
            <td class="titik">:</td>
            <td>' . htmlspecialchars($nama) . '</td>
        </tr>
        <tr>
            <td class="label">NIM</td>
            <td class="titik">:</td>
            <td>' . htmlspecialchars($nim) . '</td>
        </tr>
        <tr>
            <td class="label">Program Studi</td>
            <td class="titik">:</td>
            <td>' . htmlspecialchars($prodi) . '</td>
        </tr>
    </table>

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

    <p style="margin-top: 5px; margin-bottom: 5px;">
        ........................................................................................................<br>
        ........................................................................................................<br>
        ........................................................................................................
    </p>

    <p>
        Demikian surat permohonan ini saya buat dengan
        sebenar-benarnya. Atas perhatian dan kebijaksanaan
        Bapak/Ibu, saya ucapkan terima kasih.
    </p>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Dosen Pembimbing Akademik
                <div class="spasi"></div>
                <br>
                <br>
                <br>
                <u>' . htmlspecialchars($nama_pa) . '</u>
            </td>
            <td>
                Bintan, ' . $tanggal . '<br>
                Pemohon,
                <div class="spasi"></div>
                <br>
                <br>
                <br>
                <u>' . htmlspecialchars($nama) . '</u><br>
                NIM. ' . htmlspecialchars($nim) . '
            </td>
        </tr>
    </table>

    <div class="tembusan">
        <b>Tembusan:</b>
        <ol>
            <li>Wakil Ketua I STAIN Sultan Abdurrahman Kepulauan Riau;</li>
            <li>Kepala Program Studi ' . htmlspecialchars($prodi) . ';</li>
            <li>Kepala Subbag Akademik dan Kemahasiswaan.</li>
        </ol>
    </div>
</body>
</html>
';

        $filename = 'Template_Surat_Permohonan_Penginputan_KRS_' . $nim . '.doc';

        header('Content-Type: application/msword');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($html));

        echo $html;
        exit;
    }
}
