<?php
require_once "Menu.php";
$menu = new Menu();
$data = $menu->tampilMenu();
?>

<h2>Daftar Menu Restaurant</h2>
<link rel="stylesheet" href="style.css">

<table border="2" cellpadding="10", cellspacing="0">
    <tr>
        <th>NO</th>
        <th>Nama Menu</th>
        <th>Jenis</th>
        <th>harga</th>
    </tr>

    <?php while($row = $data->fetch_assoc()) : ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama_menu'] ?></td>
        <td><?= $row['jenis'] ?> </td>
        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>

</table>