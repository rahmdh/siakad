<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Dosen_pa extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Pa');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Dosen');
        $this->load->model('M_Krs');
        $this->load->model('M_Khs');
        $this->load->model('M_Akm');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Batas');
        $this->load->model('M_Data');
    }

    public function index()
    {
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Daftar mahasiswa bimbingan";
        $data['action'] = "pa/index";

        $data['user'] = akses();
        $data['pa'] = $this->M_Pa->getByDosen($data['user']['username'], $data['user']['semester']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pa/dosen/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function ajax()
    {
        $data['user'] = akses();
        $userid = $this->input->post('userid');
        $result = $this->M_Krs->get($userid, $data['user']['semester']);

        $total_sks = $this->M_Krs->total_sks($userid, $data['user']['semester']);
        if (empty($total_sks)) :
            $total_sks['total_sks'] = 0;
        endif;

        $krs_status = $this->db->query('select * from krs_status where nim = "' . $userid . '" and periode = "' . $data['user']['semester'] . '"')->row_array();

        $mahasiswa = $this->M_Mahasiswa->getByNim($userid);

        if ($krs_status) :
            $krs_tolak = $this->db->query('select * from krs_tolak where nim = "' . $userid . '" and periode = "' . $data['user']['semester'] . '" order by id desc limit 1')->row_array();
        endif;

        $cek_status = $this->db->query('select * from krs_status where nim = "' . $userid . '" and periode = "' . $data['user']['semester'] . '"')->row_array();
        if (empty($cek_status['status'])) :
            $status = '<div class="badge badge-warning text-wrap">Belum diajukan ke dosen PA</div>';
        elseif ($cek_status['status'] == 1) :
            $status = '<div class="badge badge-warning text-wrap">Belum diajukan ke dosen PA</div>';
        elseif ($cek_status['status'] == 2) :
            $status = '<div class="badge badge-primary text-wrap">Sudah diajukan dan menunggu proses pengecekan oleh dosen PA</div>';
        elseif ($cek_status['status'] == 3) :
            $status = '<div class="badge badge-danger text-wrap">KRS ditolak</div>';
        elseif ($cek_status['status'] == 4) :
            $status = '<div class="badge badge-success text-wrap">KRS sudah disetujui</div>';
        elseif ($cek_status['status'] == 5) :
            $status = '<div class="badge badge-danger text-wrap">KRS dibatalkan.</div>';
        endif;

        $akm = $this->M_Akm->getAktif($mahasiswa['nim'], $data['user']['semester'], $mahasiswa['mulai_semester']);
        $getakm = $this->M_Akm->get_akm_persemester($mahasiswa['nim'], $data['user']['semester'])->row_array();

        // print_r($getakm);
        // die();

        if ($mahasiswa['mulai_semester'] >= $data['user']['semester'] or empty($akm)) :
            $data['batas'] = 24;
            $data['ipslalu'] = 0;
        else :
            $m_ips = $this->M_Data->ips($mahasiswa['nim'], $akm[0]['semester']);

            if ($m_ips) :
                $data['ipslalu'] = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
            else :
                $data['ipslalu'] = 0;
                $data['total_mutu'] = 0;
            endif;

            $batas = $this->M_Batas->batasSks($data['ipslalu']);
            $data['batas'] = $batas['batas_sks'];
        endif;

        $semester_ke = $this->M_Mahasiswa->getSemester($mahasiswa['nim'], $data['user']['semester']);

        $response = '
        <table class="table table-bordered datadiri">
            <tbody>
        ';

        $response .= '
        <tr class="bg-light p-1 text-center">
            <td colspan="4" style="height: 60px;"><b>Status KRS<br>' . $status . '</b></td>
        </tr>
        ';

        if (isset($krs_tolak) and $krs_status['status'] != 4) :
            $response .= '
            <hr>
            <tr class="bg-light text-center">
                <td colspan="4" style="height: unset;padding:10px 50px !important;" class="p-3 bg-light">
                    <b>Pesan dari dosen PA</b>
                    <blockquote class="blockquote m-0 border p-2 bg-primary-gradient text-light">
                        <p class="mb-0">' . $krs_tolak['alasan'] . '</p>
                        <footer class="blockquote-footer text-light">' . date_indo($krs_tolak['date_created']) . '</footer>
                    </blockquote>
                </td>
            </tr>
            ';
        endif;

        $response .= '
                <tr>
                <th style="width:20%;"><b>Nama Mahasiswa</b></th>
                <td style="width:30%;">' . $mahasiswa['nama'] . ' - ' . $mahasiswa['nim'] . '</td>
                <td><b>Periode</b></td>
                <td>' . $data['user']['semester'] . '</td>
            </tr>
            <tr>
                <th><b>Program Studi</b></th>
                <td>' . $mahasiswa['nama_prodi'] . '</td>
                <th><b>IPS Lalu</b></th>
                <td>' .  $data['ipslalu'] . '</td>
            </tr>
            <tr>
                <th><b>Semester</b></th>
                <td>' . $semester_ke . '</td>
                <td><b>Batas SKS</b></td>
                <td>' . $data['batas'] . '</td>
            </tr>
        </tbody>
        </table>

        <hr>
        ';

        $response .= '
        <div class="table-responsive">
        <table class="table table-centered table-nowrap mb-0 rounded table-borderless">
        ';

        $response .= "<thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Dosen Pengampu</th>
                <th>SKS</th>
                <th style='width: 25%;'>Jadwal</th>
            </tr>
        </thead>
        <tbody>";

        $no = 1;
        $b = '';
        foreach ($result as $row) :
            if ($row['kode_prodi'] != $mahasiswa['kode_prodi']) :
                $b = "class='bg-primary text-light'";
            endif;

            $response .= "
            <tr $b>
                <td>" . $no . "</td>
                <td>" . $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')' . "</td>
                <td>" . $row['nama_dosen'] . ' (' . $row['nidn'] . ')' . "</td>
                <td>" . $row['total_sks'] . "</td>
                <td>" . $row['nama_ruang'] . '<br>' . hari($row['hari']) . ', ' . substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3) . "</td>
            </tr>
            ";
            $no++;
        endforeach;


        $response .= "
        <tr class='bg-light p-1 text-center'>
            <td colspan='5'><b>Total SKS yang diajukan adalah " . $total_sks['total_sks'] . " SKS</b></td>
        </tr>
        ";


        if (isset($getakm) and $getakm['status_akm'] == 'M') :
            $response .= "
            <tr class='bg-light pb-1 text-center'>
                <td colspan='5' style='font-size:12px;'>Jadwal berwarna biru merupakan jadwal MBKM Pertukaran Pelajar Internal</td>
            </tr>

            <tr class='bg-danger text-light p-1 text-center'>
                <td colspan='5'><b>SAAT INI STATUS MAHASISWA TERDAFTAR SEBAGAI MAHASISWA KAMPUS MERDEKA</b></td>
            </tr>
            ";
        endif;

        $response .= "
        </tbody>
        </table>
        </div>";

        if ($krs_status and $krs_status['status'] == 2) :
            $response .= '
        <hr>
        <div class="row">
            <div class="col-md-6">
                <button onClick="setujui()" class="btn btn-block btn-primary">
                    <i class="fas fa-check"></i> Setujui Ajuan KRS
                </button>

                <script>
                    function setujui() {
                        Swal.fire({
                            title: "Apakah anda yakin?",
                            text: "Status KRS akan berubah menjadi disetujui!",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "Ya, Setujui KRS!"
                        }).then((result) => {
                            if (result.value == true) {
                                Swal.fire({
                                    title: "Apakah anda yakin?",
                                    text: "Status KRS akan berubah menjadi disetujui!",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonColor: "#3085d6",
                                    cancelButtonColor: "#d33",
                                    confirmButtonText: "Ya, saya yakin!"
                                }).then((result) => {
                                    if (result.value == true) {
                                        window.location = "' . base_url("dosen_pa/setujui/") . $krs_status['id'] . '"
                                    }
                                })
                            }
                        })
                    }
                </script>
            </div>

            <div class="col-md-6">
                <button onClick="tolak()" class="btn btn-block btn-danger">
                    <i class="fas fa-times"></i> Tolak Ajuan KRS
                </button>

                <script>
                    function tolak() {
                        Swal.fire({
                            title: "Alasan Penolakan KRS",
                            html: `<form action="' . base_url('dosen_pa/tolak') . '" method="POST">
                            <input type="hidden" name="nim" value="' . $mahasiswa['nim'] . '">
                            <input type="hidden" name="periode" value="' . $data['user']['semester'] . '">
                            <textarea name="alasan" class="form-control" placeholder="Tuliskan alasan penolakan anda disini"></textarea>
                            <button type="submit" class="btn btn-primary mt-3">Simpan Data</button>
                            `,
                            showConfirmButton: false,
                            showCancelButton: true
                        })
                    }
                </script>
            </div>
        ';
        elseif ($krs_status and $krs_status['status'] == 4) :
            $response .= '
        <hr>
        <div class="row">
            <div class="col-md-12">
                <button onClick="batalkan()" class="btn btn-block btn-primary">
                    <i class="fas fa-times"></i> Batalkan Ajuan KRS
                </button>

                <script>
                    function batalkan() {
                        Swal.fire({
                            title: "Alasan Penolakan KRS",
                            html: `<form action="' . base_url('dosen_pa/batalkan') . '" method="POST">
                            <input type="hidden" name="nim" value="' . $mahasiswa['nim'] . '">
                            <input type="hidden" name="periode" value="' . $data['user']['semester'] . '">
                            <textarea name="alasan" class="form-control" placeholder="Tuliskan alasan penolakan anda disini"></textarea>
                            <button type="submit" class="btn btn-primary mt-3">Simpan Data</button>
                            `,
                            showConfirmButton: false,
                            showCancelButton: true
                        })
                    }
                </script>
            </div>

        </div>
        ';
        endif;

        echo $response;
    }

    public function tolak()
    {
        $nim = htmlspecialchars($this->input->post('nim', true));
        $periode = htmlspecialchars($this->input->post('periode', true));

        $cek = $this->db->query('select * from krs_status where nim = "' . $nim . '" and periode = "' . $periode . '"')->num_rows();

        if ($cek == 0) :
            error('KRS tidak ditemukan');
            redirect('dosen_pa');
        endif;

        $data = [
            'nim' => htmlspecialchars($this->input->post('nim', true)),
            'periode' => htmlspecialchars($this->input->post('periode', true)),
            'alasan' => htmlspecialchars($this->input->post('alasan', true)),
            'date_created' => date('Y-m-d')
        ];
        $this->db->insert('krs_tolak', $data);

        $this->db->set('status', 3);
        $this->db->where('nim', $nim);
        $this->db->where('periode', $periode);
        $this->db->update('krs_status');

        success('KRS berhasil ditolak');
        redirect('dosen_pa');
    }

    public function batalkan()
    {
        $nim = htmlspecialchars($this->input->post('nim', true));
        $periode = htmlspecialchars($this->input->post('periode', true));

        $cek = $this->db->query('select * from krs_status where nim = "' . $nim . '" and periode = "' . $periode . '"')->num_rows();

        if ($cek == 0) :
            error('KRS tidak ditemukan');
            redirect('dosen_pa');
        endif;

        $data = [
            'nim' => htmlspecialchars($this->input->post('nim', true)),
            'periode' => htmlspecialchars($this->input->post('periode', true)),
            'alasan' => htmlspecialchars($this->input->post('alasan', true)),
            'date_created' => date('Y-m-d')
        ];
        $this->db->insert('krs_tolak', $data);

        $this->db->set('status', 5);
        $this->db->where('nim', $nim);
        $this->db->where('periode', $periode);
        $this->db->update('krs_status');

        $akm = $this->M_Akm->getLast($data['nim'], $this->session->userdata('periode'));
        if (isset($akm) and ($akm == 'A' or $akm == 'N')) :
            if (empty($akm)) :
                $data_akm = [
                    'nim' => $data['nim'],
                    'status_akm' => 'N',
                    'semester' => $this->session->userdata('periode'),
                ];
                $this->db->insert('akm', $data_akm);
            else :
                $this->db->set('status_akm', 'N');
                $this->db->where('nim', $data['nim']);
                $this->db->where('semester', $this->session->userdata('periode'));
                $this->db->update('akm');
            endif;
        endif;

        success('KRS berhasil dibatalkan');
        redirect('dosen_pa');
    }

    public function setujui($id)
    {
        $krs_status = $this->db->query('select * from krs_status where id = "' . $id . '"')->row_array();

        if (empty($krs_status)) :
            error('KRS tidak ditemukan');
            redirect('dosen_pa');
        endif;

        $this->db->set('status', 4);
        $this->db->where('id', $id);
        $this->db->update('krs_status');

        $akm = $this->M_Akm->getLast($krs_status['nim'], $this->session->userdata('periode'));
        if (isset($akm) and ($akm == 'A' or $akm == 'N')) :
            if (empty($akm)) :
                $data_akm = [
                    'nim' => $krs_status['nim'],
                    'status_akm' => 'A',
                    'semester' => $this->session->userdata('periode'),
                ];
                $this->db->insert('akm', $data_akm);
            else :
                $this->db->set('status_akm', 'A');
                $this->db->where('nim', $krs_status['nim']);
                $this->db->where('semester', $this->session->userdata('periode'));
                $this->db->update('akm');
            endif;
        endif;

        success('KRS berhasil disetujui');
        redirect('dosen_pa');
    }

    public function view($id)
    {
        $data['title'] = "Penasehat Akademik";
        $data['form'] = "Profil Mahasiswa";
        $nim = $this->input->get('nim', TRUE);

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($id, $data['user']['semester'], $nim);

        $data['khssemester'] = $this->M_Khs->getsemester($data['data']['nim']);
        $data['akm'] = $this->M_Akm->get($data['data']['nim']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_profil/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function akm($id, $nim)
    {
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Aktifitas Kuliah Mahasiswa (AKM)";

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($id);
        $data['akm'] = $this->M_Akm->get($nim);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/module/akm/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function khs($id, $nim)
    {
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Kartu Hasil Studi (KHS)";

        $data['user'] = akses();
        $data['mahasiswa'] = $this->M_Mahasiswa->getLengkap($id);
        $data['khssemester'] = $this->M_Khs->getsemester($nim);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/module/mhs_khs/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function krs($id, $nim)
    {
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Kartu Hasil Studi (KHS)";

        $data['user'] = akses();
        $data['mahasiswa'] = $this->M_Mahasiswa->getLengkap($id);
        $data['khssemester'] = $this->M_Khs->getsemester($nim);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/module/mhs_krs/list', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
