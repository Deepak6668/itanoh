<?php
$src = 'C:/Users/ABC/.cursor/projects/f-xampp8-2-12-htdocs-itanoh/assets/itanoh-shoes.jpg';
$dest = 'f:/xampp8.2.12/htdocs/itanoh/product_pic/1796714352_b409d6993653248d0ecd.png';
$im = imagecreatefromjpeg($src);
if (!$im) {
    fwrite(STDERR, "Could not read source image\n");
    exit(1);
}
imagepng($im, $dest, 6);
imagedestroy($im);
$db = mysqli_connect('127.0.0.1', 'root', '', 'tanoe_itanohdb');
mysqli_query($db, "UPDATE product SET pro_img='product_pic/1796714352_b409d6993653248d0ecd.png' WHERE id=1");
echo file_exists($dest) ? ('RESTORED ' . filesize($dest) . "\n") : "RESTORE FAILED\n";
$r = mysqli_query($db, 'SELECT id, pro_img FROM product WHERE id=1');
$row = mysqli_fetch_assoc($r);
echo $row['id'] . ' ' . $row['pro_img'] . "\n";
