<?php
// buat-hash.php - jalankan sekali, lalu salin hash-nya
$hash = password_hash("petugas123", PASSWORD_DEFAULT);

echo "<pre>INSERT INTO pengguna (username, nama, sandi, peran)
VALUES ('admin', 'Idris', '" . $hash . "', 'admin');</pre>";

?>