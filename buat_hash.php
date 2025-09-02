<?php
// Gunakan password yang Anda inginkan di sini
$password_untuk_admin = 'cihuy';

// Membuat hash yang aman
$hash = password_hash($password_untuk_admin, PASSWORD_DEFAULT);

echo "Password Anda: " . $password_untuk_admin . "<br>";
echo "Hash baru untuk dimasukkan ke database:<br>";
echo "<textarea rows=\"3\" cols=\"70\" readonly>" . $hash . "</textarea>";

?>
