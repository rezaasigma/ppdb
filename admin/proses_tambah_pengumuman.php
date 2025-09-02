<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// --- FUNGSI PLACEHOLDER UNTUK KIRIM NOTIFIKASI ---
// Anda perlu mengintegrasikan API dari pihak ketiga (misal: Twilio, Zenziva, etc.) di sini.
function send_notification($phoneNumber, $message) {
    // Logika untuk mengirim notifikasi (misal: WhatsApp atau SMS)
    // CONTOH (JANGAN DIGUNAKAN DI PRODUKSI TANPA API YANG BENAR):
    /*
    $apiKey = 'MASUKKAN_API_KEY_ANDA';
    $sender = 'NOMOR_PENGIRIM_ANDA';
    $url = 'https://api.provider.com/send';

    $payload = [
        'apiKey' => $apiKey,
        'sender' => $sender,
        'number' => $phoneNumber,
        'message' => $message
    ];

    // Gunakan cURL atau Guzzle untuk mengirim request ke API provider
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Di sini Anda bisa menambahkan logging atau error handling berdasarkan response dari API
    // file_put_contents('notification_log.txt', "Response for $phoneNumber: $response\n", FILE_APPEND);
    */

    // Untuk tujuan pengembangan, kita hanya akan mencatatnya ke file log.
    $logMessage = "Pesan untuk $phoneNumber: $message\n";
    file_put_contents('notification_log.txt', $logMessage, FILE_APPEND);

    return true; // Asumsikan pengiriman berhasil
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi_pengumuman']);
    $id_admin = $_SESSION['admin_id']; // Pastikan 'admin_id' tersimpan di session saat login

    $query = "INSERT INTO pengumuman (judul, isi_pengumuman, id_admin) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, 'ssi', $judul, $isi, $id_admin);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Pengumuman berhasil ditambahkan.";

        // Cek apakah checkbox notifikasi dicentang
        if (isset($_POST['kirim_notifikasi']) && $_POST['kirim_notifikasi'] == '1') {
            // Ambil semua nomor HP pendaftar
            $query_pendaftar = "SELECT no_hp FROM pendaftar WHERE no_hp IS NOT NULL AND no_hp != ''";
            $result_pendaftar = mysqli_query($koneksi, $query_pendaftar);

            if ($result_pendaftar && mysqli_num_rows($result_pendaftar) > 0) {
                $notification_message = "Pengumuman Baru: " . $judul . "\n\n" . $isi;
                $sent_count = 0;
                while ($row = mysqli_fetch_assoc($result_pendaftar)) {
                    if (send_notification($row['no_hp'], $notification_message)) {
                        $sent_count++;
                    }
                }
                $_SESSION['message'] .= " Notifikasi dikirim ke " . $sent_count . " pendaftar.";
            } else {
                $_SESSION['message'] .= " Tidak ada nomor HP pendaftar yang valid untuk dikirimi notifikasi.";
            }
        }

    } else {
        $_SESSION['message'] = "Gagal menambahkan pengumuman.";
    }
    header('Location: manajemen_pengumuman.php');
    exit();
}
?>