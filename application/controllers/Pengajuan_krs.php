<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajuan_krs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        is_logged_in();

        $this->load->model('M_Pengajuan_Krs');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Pa');
        $this->load->model('M_Prodi');
        $this->load->model('M_Periode');
    }

    /**
     * List seluruh pengajuan.
     */
    public function index()
    {
        $data['title'] = 'Pengajuan Pembukaan Periode KRS';
        $data['table'] = 'Pengajuan Pembukaan Periode KRS';
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }

        // Data filter.
        $data['prodi'] = $this->M_Prodi->get();
        $data['periode_list'] = $this->M_Periode->get();

        $data['kode_prodi'] = $this->input->get('kode_prodi') ?: 'all';
        $data['periode'] = $this->input->get('periode') ?: 'all';
        $data['status'] = $this->input->get('status') ?: 'all';

        // Jumlah pengajuan yang menunggu.
        $data['jumlah_menunggu'] = count(
            $this->M_Pengajuan_Krs->getAllMenunggu()
        );

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pengajuan_krs/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    /**
     * Data untuk DataTables.
     */
    public function get_data()
    {
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') {
            show_error('Anda tidak memiliki akses.', 403);
        }

        $list = $this->M_Pengajuan_Krs->getDataTables();
        $data = [];

        foreach ($list as $row) {
            // Status.
            $status = $row['status'];

            if ($status == 'diajukan') {
                $status_html =
                    '<span class="badge badge-warning">' .
                    '<i class="fas fa-paper-plane mr-1"></i>' .
                    'Menunggu Verifikasi' .
                    '</span>';
            } elseif ($status == 'disetujui') {
                $status_html =
                    '<span class="badge badge-success">' .
                    '<i class="fas fa-check-circle mr-1"></i>' .
                    'Disetujui' .
                    '</span>';
            } elseif ($status == 'ditolak') {
                $status_html =
                    '<span class="badge badge-danger">' .
                    '<i class="fas fa-times-circle mr-1"></i>' .
                    'Ditolak' .
                    '</span>';
            } else {
                $status_html =
                    '<span class="badge badge-secondary">' .
                    html_escape($status) .
                    '</span>';
            }

            // Data mahasiswa.
            $mahasiswa_html =
                '<div style="min-width: 160px;">' .
                '<strong>' . html_escape($row['nama_mahasiswa']) . '</strong>' .
                '<br>' .
                '<span class="text-muted small">' .
                'NIM: ' . html_escape($row['nim']) .
                '</span>' .
                '</div>';

            // Tanggal pengajuan.
            $pengajuan_html = '-';

            if (!empty($row['date_diajukan'])) {
                $pengajuan_html =
                    '<div style="min-width: 120px;">' .
                    '<strong>' .
                    date('d-m-Y', strtotime($row['date_diajukan'])) .
                    '</strong>' .
                    '<br>' .
                    '<span class="text-muted small">' .
                    date('H:i', strtotime($row['date_diajukan'])) .
                    '</span>' .
                    '</div>';
            }

            // Periode dan durasi.
            $periode_html =
                '<div style="min-width: 100px;">' .
                '<strong>' . html_escape($row['periode']) . '</strong>';

            if (!empty($row['durasi_hari'])) {
                $periode_html .=
                    '<br>' .
                    '<span class="text-muted small">' .
                    'Durasi: ' . (int) $row['durasi_hari'] . ' hari' .
                    '</span>';
            }

            $periode_html .= '</div>';

            // Aksi.
            $view =
                '<a href="' .
                base_url('pengajuan_krs/detail/' . $row['id']) .
                '" class="btn btn-sm btn-info" title="Detail">' .
                '<i class="fa fa-eye"></i>' .
                '</a>';

            // Push data.
            $data[] = [
                'id' => $row['id'],
                'mahasiswa' => $mahasiswa_html,
                'nama_mahasiswa' => $row['nama_mahasiswa'],
                'nim' => $row['nim'],
                'nama_prodi' => $row['nama_prodi'],
                'periode' => $periode_html,
                'periode_raw' => $row['periode'],
                'date_diajukan' => $pengajuan_html,
                'date_diajukan_raw' => $row['date_diajukan'],
                'status' => $status_html,
                'status_raw' => $row['status'],
                'view' => $view
            ];
        }

        echo json_encode([
            'draw' => (int) $this->input->post('draw'),
            'recordsTotal' => $this->M_Pengajuan_Krs->countAll(),
            'recordsFiltered' => $this->M_Pengajuan_Krs->countFiltered(),
            'data' => $data
        ]);
    }

    /**
     * Detail pengajuan.
     */
    public function detail($id)
    {
        $data['title'] = 'Detail Pengajuan Pembukaan KRS';
        $data['table'] = 'Detail Pengajuan Pembukaan KRS';
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }

        $data['pengajuan'] = $this->M_Pengajuan_Krs->getById($id);

        if (!$data['pengajuan']) {
            error('Data pengajuan tidak ditemukan.');
            redirect('pengajuan_krs');
        }

        $nim = $data['pengajuan']['nim'];

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($nim);
        $data['pa'] = $this->M_Pa->getByNim($nim);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pengajuan_krs/detail', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    /**
     * Setujui pengajuan.
     */
    public function setujui($id)
    {
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') {
            show_error('Anda tidak memiliki akses.', 403);
        }

        $pengajuan = $this->M_Pengajuan_Krs->getById($id);

        if (!$pengajuan) {
            error('Data pengajuan tidak ditemukan.');
            redirect('pengajuan_krs');
        }

        if ($pengajuan['status'] != 'diajukan') {
            error('Pengajuan ini sudah diproses sebelumnya.');
            redirect('pengajuan_krs/detail/' . $id);
        }

        $durasi = (int) $this->input->post('durasi_hari');

        if ($durasi < 1 || $durasi > 30) {
            error('Durasi pembukaan KRS harus antara 1 sampai 30 hari.');
            redirect('pengajuan_krs/detail/' . $id);
        }

        // Tentukan tanggal mulai.
        $tgl_mulai = $this->input->post('tgl_mulai', true);

        if (empty($tgl_mulai)) {
            $tgl_mulai = date('Y-m-d H:i:s');
        } else {
            $timestamp = strtotime($tgl_mulai);

            if ($timestamp === false) {
                error('Format tanggal mulai tidak valid.');
                redirect('pengajuan_krs/detail/' . $id);
            }

            $tgl_mulai = date('Y-m-d H:i:s', $timestamp);
        }

        // Durasi dihitung 24 jam per hari.
        $tgl_akhir = date(
            'Y-m-d H:i:s',
            strtotime($tgl_mulai . ' +' . $durasi . ' days -1 second')
        );

        $data_update = [
            'status' => 'disetujui',
            'durasi_hari' => $durasi,
            'tgl_mulai' => $tgl_mulai,
            'tgl_akhir' => $tgl_akhir,
            'diverifikasi_oleh' => $data['user']['username'],
            'date_verifikasi' => date('Y-m-d H:i:s'),
            'catatan_admin' => $this->input->post('catatan_admin', true)
        ];

        $this->M_Pengajuan_Krs->update($id, $data_update);

        success(
            'Pengajuan berhasil disetujui.<br>' .
                'Mahasiswa tersebut sekarang memiliki akses KRS khusus sesuai periode yang ditentukan.'
        );

        redirect('pengajuan_krs/detail/' . $id);
    }

    /**
     * Tolak pengajuan.
     */
    public function tolak($id)
    {
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') {
            show_error('Anda tidak memiliki akses.', 403);
        }

        $pengajuan = $this->M_Pengajuan_Krs->getById($id);

        if (!$pengajuan) {
            error('Data pengajuan tidak ditemukan.');
            redirect('pengajuan_krs');
        }

        if ($pengajuan['status'] != 'diajukan') {
            error('Pengajuan ini sudah diproses sebelumnya.');
            redirect('pengajuan_krs/detail/' . $id);
        }

        $catatan = trim(
            $this->input->post('catatan_admin', true)
        );

        if (empty($catatan)) {
            error('Alasan penolakan wajib diisi.');
            redirect('pengajuan_krs/detail/' . $id);
        }

        $data_update = [
            'status' => 'ditolak',
            'catatan_admin' => $catatan,
            'diverifikasi_oleh' => $data['user']['username'],
            'date_verifikasi' => date('Y-m-d H:i:s')
        ];

        $this->M_Pengajuan_Krs->update($id, $data_update);

        success('Pengajuan berhasil ditolak.');

        redirect('pengajuan_krs');
    }
}
