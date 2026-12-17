<?php
$conn = @new mysqli('mysql', 'bookuser', '123456', 'bookstore');
if ($conn->connect_error) {
    echo '<h2>Ket noi MySQL that bai: ' . $conn->connect_error . '</h2>';
    exit;
}
$conn->set_charset('utf8');
echo '<h2>Ket noi MySQL 8 thanh cong!</h2>';
echo '<p>MySQL version: ' . $conn->server_info . ' | PHP: ' . phpversion() . '</p>';

$rs = $conn->query('SELECT * FROM sach ORDER BY id');
echo '<table border="1" cellpadding="6"><tr><th>ID</th><th>Ten sach</th><th>Gia</th></tr>';
while ($r = $rs->fetch_assoc()) {
    echo '<tr><td>' . $r['id'] . '</td><td>' . htmlspecialchars($r['ten']) . '</td><td>' . $r['gia'] . '</td></tr>';
}
echo '</table>';