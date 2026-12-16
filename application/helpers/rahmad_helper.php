<?php

///////////////////////////////////// LOGIN //////////////////////////////////////
function is_logged_in()
{
    $ci = get_instance();
    if (!$ci->session->userdata('account_id')) {
        redirect('auth');
    } else {
        $role = $ci->session->userdata('role');
        $menu = $ci->uri->segment(1);
        $menu = strtolower($menu);

        $superadmin = array("app", "account", "dosen", "prodi", "mahasiswa", "kurikulum", "mk", "kelas", "ruang", "periode", "krs", "jadwal", "batas", "skala", "pa", "ukt", "hutang", "khs", "mhs_khs", "mhs_krs", "riwayat", "keluar", "dosen_jadwal", "data", "tagihan", "akm", "edom", "survei", "fakultas", "pengumuman", "dokumen", "skripsi", "mhs_skripsi", "mbkm", "mitra");
        $akademik = array("app", "account", "dosen", "prodi", "mahasiswa", "kurikulum", "mk", "kelas", "ruang", "periode", "krs", "jadwal", "batas", "skala", "pa", "ukt", "hutang", "khs", "mhs_khs", "mhs_krs", "keluar", "dosen_jadwal", "data", "pengumuman", "dokumen", "mitra");
        $keuangan = array("app", "mahasiswa", "ukt", "hutang", "riwayat", "tagihan", "pengumuman", "dokumen");
        $prodi = array("app", "mahasiswa", "pa", "jadwal", "keluar", "kurikulum", "mk", "mhs_khs", "mhs_krs", "pengumuman", "dokumen", "edom", "survei", "skripsi", "mitra", "mbkm", "data", "mhs_skripsi");
        $fakultas = array("app", "mahasiswa", "pa", "jadwal", "keluar", "kurikulum", "mk", "mhs_khs", "mhs_krs", "pengumuman", "dokumen", "dosen", "data", "edom", "survei", "skripsi", "mbkm", "mhs_skripsi", "mitra");
        $mahasiswa = array("app", "mhs_krs", "mhs_profil", "mhs_jadwal", "mhs_khs", "mhs_bayar", "mhs_dokumen", "mhs_skripsi", "mhs_survei", "mhs_mbkm");
        $dosen = array("app", "dosen_pa", "dosen_profil", "mhs_khs", "mhs_krs", "dosen_nilai", "dosen_jadwal", "dosen_edom", "mahasiswa", "skripsi", "dosen_mbkm");

        if ($role == 'superadmin') :
            if (!in_array($menu, $superadmin)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'akademik') :
            if (!in_array($menu, $akademik)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'keuangan') :
            if (!in_array($menu, $keuangan)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'prodi') :
            if (!in_array($menu, $prodi)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'fakultas') :
            if (!in_array($menu, $fakultas)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'mahasiswa') :
            if (!in_array($menu, $mahasiswa)) :
                redirect('auth/blocked');
            endif;
        elseif ($role == 'dosen') :
            if (!in_array($menu, $dosen)) :
                redirect('auth/blocked');
            endif;
        else :
            redirect('auth/blocked');
        endif;
    }
}

function akses()
{
    $ci = get_instance();

    $ci->load->model('M_Account');
    $id = $ci->session->userdata('account_id');
    $username = $ci->session->userdata('username');

    $data = $ci->M_Account->getById($id, $username);
    return $data;
}

/////////////////////////////////////////////////////////////////////////////////////////////

////////////////////////////////////////// STATUS ///////////////////////////////////////////
function status($value)
{
    $ci = get_instance();

    if ($value == 'on') :
        return "Aktif";
    elseif ($value == 'off') :
        return "Nonaktif";
    endif;
}

function status_mbkm($value)
{
    $ci = get_instance();

    if ($value == '1') :
        return '<i class="fas fa-check"></i>';
    elseif ($value == '0') :
        return '<i class="fas fa-times"></i>';
    endif;
}

function check_active($value)
{
    $ci = get_instance();

    if ($value == 'on') :
        return "checked";
    endif;
}

function check_mbkm($value)
{
    $ci = get_instance();

    if ($value == '1') :
        return "checked";
    endif;
}

function check_siswa($value, $b)
{
    $ci = get_instance();

    if ($value == $b) :
        return "checked";
    endif;
}

function jk($value)
{
    $ci = get_instance();

    if ($value == 'L') :
        return "Laki - laki";
    elseif ($value == 'P') :
        return "Perempuan";
    endif;
}

function akm($value)
{
    $ci = get_instance();

    if ($value == 'A') :
        return "Aktif";
    elseif ($value == 'C') :
        return "Cuti";
    elseif ($value == 'M') :
        return "Kampus Merderka (Pertukaran Pelajar)";
    elseif ($value == 'N') :
        return "Nonaktif";
    endif;
}

function kps($value)
{
    $ci = get_instance();

    if ($value == '1') :
        return "Iya";
    elseif ($value == '0') :
        return "Tidak";
    endif;
}

function agama($value)
{
    $ci = get_instance();

    if ($value == '1') :
        return "Islam";
    elseif ($value == '2') :
        return "Kristen";
    elseif ($value == '3') :
        return "Katholik";
    elseif ($value == '4') :
        return "Hindu";
    elseif ($value == '5') :
        return "Budha";
    elseif ($value == '6') :
        return "Konghuchu";
    elseif ($value == '99') :
        return "Lainnya";
    endif;
}

function mode($value)
{
    if ($value == 'O') :
        return "Online";
    elseif ($value == 'F') :
        return "Offline";
    elseif ($value == 'M') :
        return "Campuran";
    endif;
}

function hari($value)
{
    if ($value == '1') :
        return "Senin";
    elseif ($value == '2') :
        return "Selasa";
    elseif ($value == '3') :
        return "Rabu";
    elseif ($value == '4') :
        return "Kamis";
    elseif ($value == '5') :
        return "Jumat";
    elseif ($value == '6') :
        return "Sabtu";
    elseif ($value == '7') :
        return "Minggu";
    endif;
}

function wajib($value)
{
    $ci = get_instance();

    if ($value == '1') :
        return "Ya";
    elseif ($value == '0') :
        return "Tidak";
    endif;
}

function status_bayar($value)
{
    $ci = get_instance();

    if (empty($value)) :
        return "Belum melakukan pembayaran";
    elseif ($value == 'menunggu') :
        return "Menunggu konfirmasi";
    elseif ($value == 'ditolak') :
        return "Pembayaran ditolak";
    elseif ($value == 'diterima') :
        return "Pembayaran telah dikonfirmasi";
    endif;
}

function give_status($value)
{
    $ci = get_instance();

    $post = $ci->input->post($value, true);
    if ($post) :
        $status = 'on';
        return $status;
    else :
        $status = 'off';
        return $status;
    endif;
}

function give_mbkm($value)
{
    $ci = get_instance();

    $post = $ci->input->post($value, true);
    if ($post) :
        $mbkm = '1';
        return $mbkm;
    else :
        $mbkm = '0';
        return $mbkm;
    endif;
}

function give_aktifkan($value)
{
    $ci = get_instance();
    $post = $ci->input->post($value, true);
    if ($post) :
        $aktifkan = 'y';
        return $aktifkan;
    else :
        $aktifkan = 't';
        return $aktifkan;
    endif;
}

function check_aktifkan($value)
{
    $ci = get_instance();

    if ($value == 'y') :
        return "checked";
    endif;
}

////////////////////////////////////////////////////////////////////////////////////////////

function option($a, $b)
{
    if ($a == $b) :
        $value = "selected='true'";
        return $value;
    endif;
}

function limit_words($string, $word_limit)
{
    $words = explode(" ", $string);
    return implode(" ", array_splice($words, 0, $word_limit));
}

function get_curl($url)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($curl);
    curl_close($curl);

    return json_decode($result, true);
}

function compress_gambar($source_url, $size)
{
    $info = getimagesize($source_url);

    if ($info['mime'] == 'image/jpeg') $gambar = imagecreatefromjpeg($source_url);
    elseif ($info['mime'] == 'image/gif') $gambar = imagecreatefromgif($source_url);
    elseif ($info['mime'] == 'image/png') $gambar = imagecreatefrompng($source_url);

    $exif = exif_read_data($source_url);
    if ($exif && isset($exif['Orientation'])) {
        $orientation = $exif['Orientation'];
        if ($orientation != 1) {
            $deg = 0;
            switch ($orientation) {
                case 3:
                    $deg = 180;
                    break;
                case 6:
                    $deg = 270;
                    break;
                case 8:
                    $deg = 90;
                    break;
            }
            if ($deg) {
                ini_set('memory_limit', '-1');
                $gambar = imagerotate($gambar, $deg, 0);
            }
        }
    }
    if ($size >= 4000) :
        imagejpeg($gambar, $source_url, 20);
    elseif ($size >= 2000) :
        imagejpeg($gambar, $source_url, 40);
    else :
        imagejpeg($gambar, $source_url, 100);
    endif;
    return $source_url;
}

function thumbnail($file, $size)
{
    list($old_width, $old_height) = getimagesize($file);
    $info = getimagesize($file);

    // if ($size >= 1800) :
    $new_width = $old_width / 1.5;
    $new_height = $old_height / 1.5;
    // else :
    //     $new_width = $old_width / 1;
    //     $new_height = $old_height / 1;
    // endif;

    $new_image = imagecreatetruecolor($new_width, $new_height);
    ini_set('memory_limit', '-1');
    if ($info['mime'] == 'image/jpeg') $old_image = imagecreatefromjpeg($file);
    elseif ($info['mime'] == 'image/gif') $old_image = imagecreatefromgif($file);
    elseif ($info['mime'] == 'image/png') $old_image = imagecreatefrompng($file);

    imagecopyresampled($new_image, $old_image, 0, 0, 0, 0, $new_width, $new_height, $old_width, $old_height);

    $exif = exif_read_data($file);
    if ($exif && isset($exif['Orientation'])) {
        $orientation = $exif['Orientation'];
        if ($orientation != 1) {
            $deg = 0;
            switch ($orientation) {
                case 3:
                    $deg = 180;
                    break;
                case 6:
                    $deg = 270;
                    break;
                case 8:
                    $deg = 90;
                    break;
            }
            if ($deg) {
                ini_set('memory_limit', '-1');
                $new_image = imagerotate($new_image, $deg, 0);
            }
        }
    }

    imagejpeg($new_image, $file);
    imagedestroy($old_image);
    imagedestroy($new_image);

    return $file;
}

function xssread($str)
{
    echo htmlentities($str, ENT_QUOTES, 'UTF-8');
}

function watermark_image($oldimage_name, $image_show)
{
    $image_path = $image_show;

    list($owidth, $oheight) = getimagesize($oldimage_name);

    //$width = 500;
    $width = $owidth;
    $height = ($width / $owidth) * $oheight;

    $im = imagecreatetruecolor($width, $height);
    $bgcolor = imagecolorallocate($im, 255, 255, 255);
    imagefill($im, 0, 0, $bgcolor);

    $info = getimagesize($oldimage_name);
    if ($info['mime'] == 'image/jpeg') {
        $image = imagecreatefromjpeg($oldimage_name);
        $ext = '.jpg';
    } elseif ($info['mime'] == 'image/gif') {
        $image = imagecreatefromgif($oldimage_name);
        $ext = '.gif';
    } elseif ($info['mime'] == 'image/png') {
        $image = imagecreatefrompng($oldimage_name);
        $ext = '.png';
    }

    imagecopyresampled($im, $image, 0, 0, 0, 0, $width, $height, $owidth, $oheight);

    $watermark = imagecreatefrompng($image_path);
    list($w_width, $w_height) = getimagesize($image_path);
    $w_width1 = $width * 0.5;
    $w_height1 = ($w_width1 / $w_width) * $w_height;

    $width = $width / 2;
    $height = $height / 2;
    $w_width2 = $w_width1 / 2;
    $w_height2 = $w_height1 / 2;
    $pos_x = $width - $w_width2;
    $pos_y = $height - $w_height2;

    imagecopyresampled($im, $watermark, $pos_x, $pos_y, 0, 0, $w_width1, $w_height1, $w_width, $w_height);

    //
    $exif = exif_read_data($oldimage_name);
    if ($exif && isset($exif['Orientation'])) {
        $orientation = $exif['Orientation'];
        if ($orientation != 1) {
            $deg = 0;
            switch ($orientation) {
                case 3:
                    $deg = 180;
                    break;
                case 6:
                    $deg = 270;
                    break;
                case 8:
                    $deg = 90;
                    break;
            }
            if ($deg) {
                ini_set('memory_limit', '-1');
                $im = imagerotate($im, $deg, 0);
            }
        }
    }

    // imagejpeg($im, $oldimage_name, 100);
    //

    if (imagejpeg($im, $oldimage_name, 100)) {
        $data['status'] = true;
    } else {
        $data['status'] = false;
    }

    imagedestroy($im);
    $data['ext'] = $ext;
    return $data;
}

function visitors()
{
    $ci = get_instance();

    $ip    = $ci->input->ip_address(); // Mendapatkan IP user
    $date  = date("Y-m-d"); // Mendapatkan tanggal sekarang
    $waktu = time(); //
    $timeinsert = date("Y-m-d H:i:s");

    // Cek berdasarkan IP, apakah user sudah pernah mengakses hari ini
    $s = $ci->db->query("SELECT * FROM visitor WHERE ip='" . $ip . "' AND date='" . $date . "'")->num_rows();
    $ss = isset($s) ? ($s) : 0;

    // Kalau belum ada, simpan data user tersebut ke database
    if ($ss == 0) {
        $ci->db->query("INSERT INTO visitor(ip, date, hits, online, time) VALUES('" . $ip . "','" . $date . "','1','" . $waktu . "','" . $timeinsert . "')");
    }

    // Jika sudah ada, update
    else {
        $ci->db->query("UPDATE visitor SET hits=hits+1, online='" . $waktu . "' WHERE ip='" . $ip . "' AND date='" . $date . "'");
    }
}

function url_title1($string, $separator = '-', $lowercase = TRUE)
{
    $_transliteration = array(
        '/ä|æ|ǽ/' => 'ae',
        '/ö|œ/' => 'oe',
        '/ü/' => 'ue',
        '/Ä/' => 'Ae',
        '/Ü/' => 'Ue',
        '/Ö/' => 'Oe',
        '/À|Á|Â|Ã|Å|Ǻ|Ā|Ă|Ą|Ǎ/' => 'A',
        '/à|á|â|ã|å|ǻ|ā|ă|ą|ǎ|ª/' => 'a',
        '/Ç|Ć|Ĉ|Ċ|Č/' => 'C',
        '/ç|ć|ĉ|ċ|č/' => 'c',
        '/Ð|Ď|Đ/' => 'D',
        '/ð|ď|đ/' => 'd',
        '/È|É|Ê|Ë|Ē|Ĕ|Ė|Ę|Ě/' => 'E',
        '/è|é|ê|ë|ē|ĕ|ė|ę|ě/' => 'e',
        '/Ĝ|Ğ|Ġ|Ģ/' => 'G',
        '/ĝ|ğ|ġ|ģ/' => 'g',
        '/Ĥ|Ħ/' => 'H',
        '/ĥ|ħ/' => 'h',
        '/Ì|Í|Î|Ï|Ĩ|Ī|Ĭ|Ǐ|Į|İ/' => 'I',
        '/ì|í|î|ï|ĩ|ī|ĭ|ǐ|į|ı/' => 'i',
        '/Ĵ/' => 'J',
        '/ĵ/' => 'j',
        '/Ķ/' => 'K',
        '/ķ/' => 'k',
        '/Ĺ|Ļ|Ľ|Ŀ|Ł/' => 'L',
        '/ĺ|ļ|ľ|ŀ|ł/' => 'l',
        '/Ñ|Ń|Ņ|Ň/' => 'N',
        '/ñ|ń|ņ|ň|ŉ/' => 'n',
        '/Ò|Ó|Ô|Õ|Ō|Ŏ|Ǒ|Ő|Ơ|Ø|Ǿ/' => 'O',
        '/ò|ó|ô|õ|ō|ŏ|ǒ|ő|ơ|ø|ǿ|º/' => 'o',
        '/Ŕ|Ŗ|Ř/' => 'R',
        '/ŕ|ŗ|ř/' => 'r',
        '/Ś|Ŝ|Ş|Ș|Š/' => 'S',
        '/ś|ŝ|ş|ș|š|ſ/' => 's',
        '/Ţ|Ț|Ť|Ŧ/' => 'T',
        '/ţ|ț|ť|ŧ/' => 't',
        '/Ù|Ú|Û|Ũ|Ū|Ŭ|Ů|Ű|Ų|Ư|Ǔ|Ǖ|Ǘ|Ǚ|Ǜ/' => 'U',
        '/ù|ú|û|ũ|ū|ŭ|ů|ű|ų|ư|ǔ|ǖ|ǘ|ǚ|ǜ/' => 'u',
        '/Ý|Ÿ|Ŷ/' => 'Y',
        '/ý|ÿ|ŷ/' => 'y',
        '/Ŵ/' => 'W',
        '/ŵ/' => 'w',
        '/Ź|Ż|Ž/' => 'Z',
        '/ź|ż|ž/' => 'z',
        '/Æ|Ǽ/' => 'AE',
        '/ß/' => 'ss',
        '/Ĳ/' => 'IJ',
        '/ĳ/' => 'ij',
        '/Œ/' => 'OE',
        '/ƒ/' => 'f'
    );


    $quotedReplacement = preg_quote($separator, '/');

    $merge = array(
        '/[^\s\p{Zs}\p{Ll}\p{Lm}\p{Lo}\p{Lt}\p{Lu}\p{Nd}]/mu' => ' ',
        '/[\s\p{Zs}]+/mu' => $separator,
        sprintf('/^[%s]+|[%s]+$/', $quotedReplacement, $quotedReplacement) => '',
    );

    $map = $_transliteration + $merge;
    unset($_transliteration);
    if ($lowercase === TRUE)
        return trim(preg_replace(array_keys($map), array_values($map), $string));
    else
        return preg_replace(array_keys($map), array_values($map), $string);
}

function rupiah($angka)
{
    if (!empty($angka)) {
        $hasil_rupiah = "Rp " . number_format($angka, 0, '', '.');
    } else {
        $hasil_rupiah = '';
    }
    return $hasil_rupiah;
}

function activity_log($tipe, $aksi, $item, $keterangan)
{
    $CI = get_instance();
    $user = akses();

    $param['user'] = $user['username'];
    $param['tipe'] = $tipe;
    $param['aksi'] = $aksi;
    $param['item'] = $item;
    $param['keterangan'] = $keterangan;

    $CI->db->insert('log', $param);
}

// Fungsi untuk mengubah format tanggal dan waktu dari "MM/DD/YYYY HH:mm" ke "YYYY-MM-DD HH:mm:ss"
function ubahFormat($input)
{
    // Pisahkan input menjadi dua bagian (tanggal awal dan akhir) menggunakan pemisah " - "
    $parts = explode(" - ", $input);
    $startDate = $parts[0]; // Bagian pertama adalah tanggal dan waktu awal
    $endDate = $parts[1]; // Bagian kedua adalah tanggal dan waktu akhir

    // Ubah format tanggal dan waktu awal
    $startDateObj = date_create_from_format('d/m/Y H:i', $startDate);
    $startDateFormatted = date_format($startDateObj, 'Y-m-d H:i:s');

    // Ubah format tanggal dan waktu akhir
    $endDateObj = date_create_from_format('d/m/Y H:i', $endDate);
    $endDateFormatted = date_format($endDateObj, 'Y-m-d H:i:s');

    // Kembalikan hasil dalam bentuk array
    return array(
        'startDate' => $startDateFormatted,
        'endDate' => $endDateFormatted
    );
}

// Fungsi untuk mengubah format tanggal dan waktu dari "YYYY-MM-DD HH:mm:ss" ke "MM/DD/YYYY HH:mm"
function ubahFormatSebaliknya($input)
{
    list($tanggal, $waktu) = explode(" ", $input);

    // Ubah format tanggal ke "MM/DD/YYYY"
    $tanggalFormatted = date("d/m/Y", strtotime($tanggal));

    // Ubah format waktu ke "HH:mm"
    $waktuFormatted = date("H:i", strtotime($waktu));

    // Kembalikan hasil dalam bentuk string
    return $tanggalFormatted . " " . $waktuFormatted;
}

// function cek_profil()
// {
//     if (
//         empty($data['data']['nim']) or
//         empty($data['data']['nama']) or
//         empty($data['data']['tmpt_lahir']) or
//         empty($data['data']['tgl_lahir']) or
//         empty($data['data']['jenis_kelamin']) or
//         empty($data['data']['nik']) or
//         empty($data['data']['agama']) or
//         empty($data['data']['nisn']) or
//         empty($data['data']['jalur_pendaftaran']) or
//         empty($data['data']['kewarganegaraan']) or
//         empty($data['data']['jenis_pendaftaran']) or
//         empty($data['data']['tgl_masuk_kuliah']) or
//         empty($data['data']['mulai_semester']) or
//         empty($data['data']['kelurahan']) or
//         empty($data['data']['kecamatan']) or
//         empty($data['data']['kps']) or
//         empty($data['data']['ibu_nama']) or
//         empty($data['data']['kode_prodi']) or
//         empty($data['data']['jenis_pembiayaan']) or
//         empty($data['data']['jumlah_biaya_masuk']) or
//         empty($data['data']['sekolah_nama']) or
//         empty($data['data']['sekolah_alamat']) or
//         empty($data['data']['sekolah_kecamatan'])
//     ) {
//         $query = "error('Silahkan lengkapi data diri anda terlebih dahulu');
//         redirect('mhs_profil/edit')";
//         return $query;
//     }
// }

function check_empty_data($id, $semester, $username)
{
    $CI = get_instance();
    $CI->load->model('M_Mahasiswa');
    $data = $CI->M_Mahasiswa->getLengkap($id, $semester, $username);

    $required_fields = array(
        'nim', 'nama', 'tmpt_lahir', 'tgl_lahir', 'jenis_kelamin',
        'nik', 'agama', 'nisn', 'jalur_pendaftaran', 'kewarganegaraan',
        'jenis_pendaftaran', 'tgl_masuk_kuliah', 'mulai_semester',
        'kelurahan', 'kecamatan', 'kps', 'ibu_nama', 'kode_prodi',
        'jumlah_biaya_masuk', 'sekolah_nama',
        'sekolah_alamat', 'sekolah_kecamatan', 'sekolah_jenis'
    );

    foreach ($required_fields as $field) {
        if ($data[$field] === null) {
            return false; // Ada data yang kosong
        }
    }

    return true; // Semua data terisi
}

if (!function_exists('cek_survey')) {
    function cek_survey($nim)
    {
        // Dapatkan instance CodeIgniter
        $CI = &get_instance();
        // Muat model M_Survei
        $CI->load->model('M_Survei');

        // Panggil metode cekSisaPertanyaan pada model
        $cek_survei = $CI->M_Survei->cekSisaPertanyaan($nim)->num_rows();

        // Jika hasil lebih besar dari 0, lakukan error dan redirect
        if ($cek_survei > 0) {
            error('Maaf, sebelum anda mengakses fitur pada SIAKAD.<br>Saat ini anda <b>diwajibkan</b> untuk terlebih dahulu melengkapi keseluruhan survey<br>Terimakasih');
            redirect('mhs_survei');
        }
    }
}

function limit_string($string, $limit)
{
    if (strlen($string) > $limit) {
        return substr($string, 0, $limit) . '...';
    } else {
        return $string;
    }
}
