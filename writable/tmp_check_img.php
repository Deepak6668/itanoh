<?php
$path = 'f:/xampp8.2.12/htdocs/itanoh/product_pic/1796714352_b409d6993653248d0ecd.png';
echo file_exists($path) ? "EXISTS\n" : "MISSING\n";
$db = mysqli_connect('127.0.0.1', 'root', '', 'tanoe_itanohdb');
$r = mysqli_query($db, 'SELECT id, pro_img FROM product WHERE id=1');
$row = mysqli_fetch_assoc($r);
echo $row['id'] . ' ' . $row['pro_img'] . "\n";
