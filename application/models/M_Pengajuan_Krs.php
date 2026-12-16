<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Pengajuan_Krs extends CI_Model
{
    private $table = 'krs_perpanjangan';

    public function __construct()
    {
        parent::__construct();

        $this->load->model('M_Tagihan');
        $this->load->model('M_Mahasiswa');
    }

    // ==================== MAHASISWA ====================

    /**
     * Ambil seluruh pengajuan berdasarkan NIM.
     */
    public function getByNim($nim)
    {
        return $this->db
            ->where('nim', $nim)
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    /**
     * Ambil pengajuan berdasarkan NIM + periode.
     */
    public function getByNimPeriode($nim, $periode)
    {
        return $this->db
            ->where('nim', $nim)
            ->where('periode', $periode)
            ->get($this->table)
            ->row_array();
    }

    /**
     * Ambil pengajuan berdasarkan ID.
     */
    public function getById($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row_array();
    }

    /**
     * Insert pengajuan.
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update pengajuan.
     */
    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }

    // ==================== CEK PERPANJANGAN AKTIF ====================

    /**
     * Cek apakah mahasiswa mempunyai pembukaan KRS
     * individual yang sedang aktif.
     */
    public function getAktif($nim, $periode)
    {
        $now = date('Y-m-d H:i:s');

        return $this->db
            ->where('nim', $nim)
            ->where('periode', $periode)
            ->where('status', 'disetujui')
            ->where('tgl_mulai <=', $now)
            ->where('tgl_akhir >=', $now)
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->row_array();
    }

    // ==================== CEK AKSES KRS ====================

    /**
     * Menentukan apakah mahasiswa boleh mengakses
     * form/input KRS.
     *
     * Aturan:
     * 1. Periode KRS global masih aktif, atau
     * 2. Perpanjangan individual masih aktif.
     *
     * Jika salah satu terpenuhi -> BOLEH.
     */
    public function cekAksesKrs($nim, $periode)
    {
        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');

        // 1. Cek periode global.
        $periode_data = $this->db
            ->where('semester', $periode)
            ->get('periode')
            ->row_array();

        if ($periode_data) {
            $start_global = $periode_data['tgl_mulai_krs'];
            $end_global = $periode_data['tgl_akhir_krs'];

            if (
                !empty($start_global) &&
                $start_global != '0000-00-00' &&
                !empty($end_global) &&
                $end_global != '0000-00-00' &&
                $today >= $start_global &&
                $today <= $end_global
            ) {
                return [
                    'boleh' => true,
                    'jenis' => 'global',
                    'mulai' => $start_global,
                    'akhir' => $end_global,
                    'pesan' => null
                ];
            }
        }

        // 2. Cek perpanjangan individual.
        $perpanjangan = $this->getAktif($nim, $periode);

        if ($perpanjangan) {
            return [
                'boleh' => true,
                'jenis' => 'individual',
                'mulai' => $perpanjangan['tgl_mulai'],
                'akhir' => $perpanjangan['tgl_akhir'],
                'pesan' => null
            ];
        }

        // 3. Periode global belum dimulai.
        if ($periode_data) {
            $start_global = $periode_data['tgl_mulai_krs'];
            $end_global = $periode_data['tgl_akhir_krs'];

            if (
                !empty($start_global) &&
                $start_global != '0000-00-00' &&
                $today < $start_global
            ) {
                return [
                    'boleh' => false,
                    'jenis' => 'none',
                    'mulai' => $start_global,
                    'akhir' => $end_global,
                    'pesan' =>
                    'Jadwal penginputan KRS belum dimulai.<br>' .
                        'Silahkan pantau web SIAKAD untuk info terbaru atau hubungi akademik.'
                ];
            }
        }

        // 4. Tidak ada akses.
        return [
            'boleh' => false,
            'jenis' => 'none',
            'mulai' => isset($periode_data['tgl_mulai_krs'])
                ? $periode_data['tgl_mulai_krs']
                : null,
            'akhir' => isset($periode_data['tgl_akhir_krs'])
                ? $periode_data['tgl_akhir_krs']
                : null,
            'pesan' =>
            'Masa waktu pengisian KRS anda telah habis.<br>' .
                'Apabila anda belum melakukan penginputan KRS, silahkan gunakan menu ' .
                '<b>Pengajuan Pembukaan Periode KRS</b>.'
        ];
    }

    // ==================== CEK KELAYAKAN PENGAJUAN ====================

    /**
     * Menentukan apakah mahasiswa boleh membuat
     * pengajuan pembukaan KRS.
     *
     * Aturan:
     * 1. Periode KRS harus sudah ditutup.
     * 2. UKT harus sudah dibayar.
     * 3. Jika belum ada pengajuan -> BOLEH.
     * 4. Jika status diajukan -> TIDAK BOLEH.
     * 5. Jika status disetujui dan masih aktif -> TIDAK BOLEH.
     * 6. Jika status disetujui tetapi sudah habis -> BOLEH.
     * 7. Jika status ditolak -> BOLEH.
     */
    public function cekKelayakanPengajuan($nim, $periode)
    {
        $today = date('Y-m-d');
        $now = date('Y-m-d H:i:s');

        // 1. Cek data periode.
        $periode_data = $this->db
            ->where('semester', $periode)
            ->get('periode')
            ->row_array();

        if (!$periode_data) {
            return [
                'boleh' => false,
                'kode' => 'PERIODE_TIDAK_DITEMUKAN',
                'pesan' => 'Data periode akademik tidak ditemukan.'
            ];
        }

        $start_global = $periode_data['tgl_mulai_krs'];
        $end_global = $periode_data['tgl_akhir_krs'];

        // 2. Periode KRS belum diatur.
        if (
            empty($start_global) ||
            $start_global == '0000-00-00' ||
            empty($end_global) ||
            $end_global == '0000-00-00'
        ) {
            return [
                'boleh' => false,
                'kode' => 'PERIODE_BELUM_DIATUR',
                'pesan' => 'Masa waktu pengisian KRS belum diatur oleh admin.'
            ];
        }

        // 3. Periode KRS masih berjalan.
        if ($today <= $end_global) {
            return [
                'boleh' => false,
                'kode' => 'PERIODE_MASIH_BERJALAN',
                'pesan' =>
                'Periode pengisian KRS masih dibuka sampai ' .
                    date('d-m-Y', strtotime($end_global)) .
                    '.<br>Pengajuan pembukaan KRS hanya dapat dilakukan setelah periode KRS ditutup.'
            ];
        }

        // 4. Cek pembayaran UKT.
        $mahasiswa = $this->M_Mahasiswa->getByNimNew($nim);

        if (!$mahasiswa) {
            return [
                'boleh' => false,
                'kode' => 'MAHASISWA_TIDAK_DITEMUKAN',
                'pesan' => 'Data mahasiswa tidak ditemukan.'
            ];
        }

        /*
         * Mengikuti aturan yang digunakan oleh Mhs_krs:
         * jenis_pembiayaan != 3
         * DAN
         * jenis_beasiswa != 1
         *
         * Baru wajib melakukan pengecekan pembayaran.
         */
        if (
            $mahasiswa['jenis_pembiayaan'] != 3 &&
            $mahasiswa['jenis_beasiswa'] != 1
        ) {
            $cek_bayar = $this->M_Tagihan->getByNim($nim, $periode);

            if (
                $cek_bayar == null ||
                $cek_bayar['status_bayar'] == 'unpaid' ||
                $cek_bayar['status_bayar'] == 'reversal'
            ) {
                return [
                    'boleh' => false,
                    'kode' => 'BELUM_BAYAR_UKT',
                    'pesan' =>
                    'Status pembayaran UKT anda saat ini <b>belum terbayarkan</b>.<br>' .
                        'Pengajuan pembukaan KRS hanya dapat dilakukan setelah pembayaran UKT terverifikasi.'
                ];
            }
        }

        // 5. Cek pengajuan sebelumnya.
        $pengajuan = $this->getByNimPeriode($nim, $periode);

        // 6. Belum pernah mengajukan.
        if (!$pengajuan) {
            return [
                'boleh' => true,
                'kode' => 'BOLEH',
                'pesan' => null
            ];
        }

        // 7. Status diajukan.
        if ($pengajuan['status'] == 'diajukan') {
            return [
                'boleh' => false,
                'kode' => 'MENUNGGU_VERIFIKASI',
                'pesan' =>
                'Pengajuan pembukaan KRS anda sedang menunggu verifikasi admin.'
            ];
        }

        // 8. Status ditolak.
        if ($pengajuan['status'] == 'ditolak') {
            return [
                'boleh' => true,
                'kode' => 'BOLEH_AJUKAN_ULANG',
                'pesan' =>
                'Pengajuan sebelumnya ditolak. Anda dapat mengajukan kembali.'
            ];
        }

        // 9. Status disetujui.
        if ($pengajuan['status'] == 'disetujui') {
            $tgl_mulai = $pengajuan['tgl_mulai'];
            $tgl_akhir = $pengajuan['tgl_akhir'];

            // Perpanjangan masih aktif.
            if (
                !empty($tgl_mulai) &&
                !empty($tgl_akhir) &&
                $now >= $tgl_mulai &&
                $now <= $tgl_akhir
            ) {
                return [
                    'boleh' => false,
                    'kode' => 'PERPANJANGAN_MASIH_AKTIF',
                    'pesan' =>
                    'Pembukaan KRS khusus anda masih aktif sampai <b>' .
                        date('d-m-Y H:i', strtotime($tgl_akhir)) .
                        '</b>.<br>' .
                        'Pengajuan tambahan hanya dapat dilakukan setelah waktu tersebut berakhir.'
                ];
            }

            // Perpanjangan sudah habis.
            if (
                !empty($tgl_akhir) &&
                $now > $tgl_akhir
            ) {
                return [
                    'boleh' => true,
                    'kode' => 'BOLEH_AJUKAN_LAGI',
                    'pesan' =>
                    'Waktu pembukaan KRS sebelumnya telah berakhir. Anda dapat mengajukan kembali.'
                ];
            }
        }

        // 10. Status tidak dikenal.
        return [
            'boleh' => false,
            'kode' => 'STATUS_TIDAK_VALID',
            'pesan' =>
            'Status pengajuan anda tidak dapat diproses. Silahkan hubungi akademik.'
        ];
    }

    // ==================== ADMIN ====================

    public function getAll()
    {
        return $this->db
            ->select('
                kp.*,
                m.nama AS nama_mahasiswa
            ')
            ->from($this->table . ' kp')
            ->join(
                'mahasiswa_histori mh',
                'mh.nim = kp.nim',
                'inner'
            )
            ->join(
                'mahasiswa m',
                'm.mahasiswa_id = mh.mahasiswa_id',
                'inner'
            )
            ->order_by('kp.id', 'DESC')
            ->get()
            ->result_array();
    }

    public function getAllMenunggu()
    {
        return $this->db
            ->select('
                kp.*,
                m.nama AS nama_mahasiswa
            ')
            ->from($this->table . ' kp')
            ->join(
                'mahasiswa_histori mh',
                'mh.nim = kp.nim',
                'inner'
            )
            ->join(
                'mahasiswa m',
                'm.mahasiswa_id = mh.mahasiswa_id',
                'inner'
            )
            ->where('kp.status', 'diajukan')
            ->order_by('kp.id', 'DESC')
            ->get()
            ->result_array();
    }

    public function countMenunggu()
    {
        return $this->db
            ->where('status', 'diajukan')
            ->count_all_results($this->table);
    }

    // ==================== DATATABLES ====================

    private function _get_datatables_query()
    {
        $this->db
            ->select('
                kp.id,
                kp.nim,
                kp.periode,
                kp.alasan,
                kp.file_surat,
                kp.status,
                kp.catatan_admin,
                kp.durasi_hari,
                kp.tgl_mulai,
                kp.tgl_akhir,
                kp.diverifikasi_oleh,
                kp.date_diajukan,
                kp.date_verifikasi,
                mh.kode_prodi,
                mh.mulai_semester,
                m.nama AS nama_mahasiswa,
                p.nama_prodi AS nama_prodi
            ')
            ->from($this->table . ' kp')
            ->join(
                'mahasiswa_histori mh',
                'mh.nim = kp.nim',
                'inner'
            )
            ->join(
                'mahasiswa m',
                'm.mahasiswa_id = mh.mahasiswa_id',
                'inner'
            )
            ->join(
                'prodi p',
                'p.kode_prodi = mh.kode_prodi',
                'left'
            );

        // Filter.
        $kode_prodi = $this->input->post('kode_prodi');
        $periode = $this->input->post('periode');
        $status = $this->input->post('status');

        if (!empty($kode_prodi) && $kode_prodi != 'all') {
            $this->db->where('mh.kode_prodi', $kode_prodi);
        }

        if (!empty($periode) && $periode != 'all') {
            $this->db->where('kp.periode', $periode);
        }

        if (!empty($status) && $status != 'all') {
            $this->db->where('kp.status', $status);
        }

        // Search.
        $search = $this->input->post('search');

        if (isset($search['value']) && $search['value'] != '') {
            $keyword = trim($search['value']);

            $this->db->group_start();

            $this->db
                ->like('kp.nim', $keyword)
                ->or_like('m.nama', $keyword)
                ->or_like('p.nama_prodi', $keyword)
                ->or_like('kp.periode', $keyword);

            $this->db->group_end();
        }

        // Order.
        $order = $this->input->post('order');

        if (!empty($order)) {
            $column_index = (int) $order[0]['column'];
            $column_dir = strtolower($order[0]['dir']);

            if (!in_array($column_dir, ['asc', 'desc'])) {
                $column_dir = 'desc';
            }

            /*
             * Sesuai kolom DataTables:
             * 0 = No
             * 1 = Mahasiswa
             * 2 = Program Studi
             * 3 = Periode
             * 4 = Pengajuan
             * 5 = Status
             * 6 = Aksi
             */
            $columns = [
                0 => 'kp.id',
                1 => 'm.nama',
                2 => 'p.nama_prodi',
                3 => 'kp.periode',
                4 => 'kp.date_diajukan',
                5 => 'kp.status'
            ];

            if (isset($columns[$column_index])) {
                $this->db->order_by(
                    $columns[$column_index],
                    $column_dir
                );
            } else {
                $this->db->order_by('kp.id', 'DESC');
            }
        } else {
            $this->db->order_by('kp.id', 'DESC');
        }
    }

    public function getDataTables()
    {
        $this->_get_datatables_query();

        $length = (int) $this->input->post('length');
        $start = (int) $this->input->post('start');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db
            ->get()
            ->result_array();
    }

    public function countFiltered()
    {
        $this->_get_datatables_query();

        return $this->db->count_all_results();
    }

    public function countAll()
    {
        return $this->db->count_all($this->table);
    }
}
