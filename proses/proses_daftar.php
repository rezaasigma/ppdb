<?php
session_start();
require_once '../config/database.php';

// Fungsi helper untuk menangani upload file
function handle_upload($file_input_name, $nisn, $allowed_ext, $max_size_mb, $upload_subdir, $koneksi) {
    $file_name = null;
    $upload_dir = '../uploads/' . $upload_subdir . '/';

    // Pastikan direktori upload ada dan bisa ditulis
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // Buat direktori jika belum ada
    }
    if (!is_writable($upload_dir)) {
        $_SESSION['error_message'] = "Error: Direktori upload '" . $upload_subdir . "' tidak bisa ditulis. Periksa izin folder.";
        return false;
    }

    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == UPLOAD_ERR_OK) {
        $file = $_FILES[$file_input_name];
        $file_size = $file['size'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $max_size_bytes = $max_size_mb * 1024 * 1024;

        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['error_message'] = "Format file untuk " . $file_input_name . " tidak diizinkan. Hanya " . implode(', ', $allowed_ext) . ".";
            return false;
        }

        if ($file_size > $max_size_bytes) {
            $_SESSION['error_message'] = "Ukuran file untuk " . $file_input_name . " tidak boleh lebih dari " . $max_size_mb . "MB.";
            return false;
        }

        // Buat nama file unik
        $file_name = $nisn . '-' . $file_input_name . '-' . time() . '.' . $file_ext;
        $destination = $upload_dir . $file_name;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $_SESSION['error_message'] = "Gagal memindahkan file " . $file_input_name . ". Periksa izin folder.";
            return false;
        }
    } else if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] != UPLOAD_ERR_NO_FILE) {
        // Tangani error upload lainnya
        $_SESSION['error_message'] = "Terjadi kesalahan saat upload " . $file_input_name . ". Kode error: " . $_FILES[$file_input_name]['error'] . ".";
        return false;
    } else {
        $_SESSION['error_message'] = "File " . $file_input_name . " wajib diupload.";
        return false;
    }

    return $file_name;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data form
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $agama = mysqli_real_escape_string($koneksi, $_POST['agama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $asal_sekolah = mysqli_real_escape_string($koneksi, $_POST['asal_sekolah']);
    $nilai_rapor = (float)$_POST['nilai_rapor'];
    $kejurusan = mysqli_real_escape_string($koneksi, $_POST['kejurusan']);

    // Buat password dari tanggal lahir (format: ddmmyyyy)
    $password_plain = date('dmY', strtotime($tanggal_lahir));
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    // Cek duplikasi NISN terlebih dahulu
    $query_cek = "SELECT nisn FROM pendaftar WHERE nisn = ?";
    $stmt_cek = mysqli_prepare($koneksi, $query_cek);
    mysqli_stmt_bind_param($stmt_cek, 's', $nisn);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
        $_SESSION['error_message'] = "NISN sudah terdaftar.";
        header('Location: ../daftar.php');
        exit();
    }
    mysqli_stmt_close($stmt_cek);

    // --- PROSES UPLOAD SEMUA FILE ---
    $uploaded_files = [];
    $upload_success = true;

    // Pas Foto
    $pas_foto_nama = handle_upload('pas_foto', $nisn, ['jpg', 'jpeg', 'png'], 1, 'foto', $koneksi);
    if ($pas_foto_nama === false) $upload_success = false;
    else $uploaded_files['pas_foto'] = $pas_foto_nama;

    // Berkas Ijazah
    if ($upload_success) {
        $berkas_ijazah_nama = handle_upload('berkas_ijazah', $nisn, ['jpg', 'jpeg', 'png', 'pdf'], 2, 'berkas', $koneksi);
        if ($berkas_ijazah_nama === false) $upload_success = false;
        else $uploaded_files['berkas_ijazah'] = $berkas_ijazah_nama;
    }

    // Berkas Izin
    if ($upload_success) {
        $berkas_izin_nama = handle_upload('berkas_izin', $nisn, ['jpg', 'jpeg', 'png', 'pdf'], 2, 'berkas', $koneksi);
        if ($berkas_izin_nama === false) $upload_success = false;
        else $uploaded_files['berkas_izin'] = $berkas_izin_nama;
    }

    // Berkas KK
    if ($upload_success) {
        $berkas_kk_nama = handle_upload('berkas_kk', $nisn, ['jpg', 'jpeg', 'png', 'pdf'], 2, 'berkas', $koneksi);
        if ($berkas_kk_nama === false) $upload_success = false;
        else $uploaded_files['berkas_kk'] = $berkas_kk_nama;
    }

    // Berkas Nilai
    if ($upload_success) {
        $berkas_nilai_nama = handle_upload('berkas_nilai', $nisn, ['jpg', 'jpeg', 'png', 'pdf'], 2, 'berkas', $koneksi);
        if ($berkas_nilai_nama === false) $upload_success = false;
        else $uploaded_files['berkas_nilai'] = $berkas_nilai_nama;
    }

    // Jika ada upload yang gagal, hapus file yang sudah terupload dan redirect
    if (!$upload_success) {
        foreach ($uploaded_files as $subdir => $filename) {
            $full_path = '../uploads/' . ($subdir === 'pas_foto' ? 'foto/' : 'berkas/') . $filename;
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }
        header('Location: ../daftar.php');
        exit();
    }

    // Lanjutkan ke insert database
    $query_insert = "INSERT INTO pendaftar (
        nisn, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, no_hp, email, password,
        asal_sekolah, nilai_rapor, kejurusan, pas_foto, berkas_ijazah, berkas_izin, berkas_kk, berkas_nilai
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt_insert = mysqli_prepare($koneksi, $query_insert);
    mysqli_stmt_bind_param($stmt_insert, 'ssssssssssdsssssss', 
        $nisn, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $alamat, $no_hp, $email, $password_hashed,
        $asal_sekolah, $nilai_rapor, $kejurusan, 
        $uploaded_files['pas_foto'], 
        $uploaded_files['berkas_ijazah'], 
        $uploaded_files['berkas_izin'], 
        $uploaded_files['berkas_kk'], 
        $uploaded_files['berkas_nilai']
    );

    if (mysqli_stmt_execute($stmt_insert)) {
        $_SESSION['pendaftaran_sukses'] = true;
        $_SESSION['data_pendaftar'] = $_POST;
        header('Location: ../konfirmasi.php');
        exit();
    } else {
        // Jika insert gagal, hapus juga file yang sudah terupload
        foreach ($uploaded_files as $subdir => $filename) {
            $full_path = '../uploads/' . ($subdir === 'pas_foto' ? 'foto/' : 'berkas/') . $filename;
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }
        $_SESSION['error_message'] = "Pendaftaran gagal. Kesalahan database: " . mysqli_error($koneksi);
        header('Location: ../daftar.php');
        exit();
    }

} else {
    header('Location: ../index.php');
    exit();
}
?>