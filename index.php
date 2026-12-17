<?php
$books = array(
    array('ten' => 'Lap trinh PHP co ban', 'tacgia' => 'Nguyen Van A', 'gia' => 120000),
    array('ten' => 'Docker cho nguoi moi', 'tacgia' => 'Tran Thi B', 'gia' => 150000),
    array('ten' => 'Git va GitHub', 'tacgia' => 'Le Van C', 'gia' => 99000),
);
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Bookstore</title></head>
<body>
  <h1>Cua hang Sach - Bookstore</h1>
  <p>Xin chao Phuc </p>
  <p>Nguyen Hoang Phuc - DH52301551 - D23_TH03</p>
  <p>PHP version: <?php echo phpversion(); ?></p>
  <table border="1" cellpadding="6">
    <tr><th>Ten sach</th><th>Tac gia</th><th>Gia</th></tr>
    <?php foreach ($books as $b): ?>
      <tr>
        <td><?php echo $b['ten']; ?></td>
        <td><?php echo $b['tacgia']; ?></td>
        <td><?php echo number_format($b['gia']); ?> d</td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="test_db.php">Kiem tra ket noi MySQL</a></p>
</body>
</html>
