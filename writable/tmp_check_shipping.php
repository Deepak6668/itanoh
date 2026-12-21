<?php
$db = mysqli_connect('127.0.0.1', 'root', '', 'tanoe_itanohdb');
$r = mysqli_query($db, "SELECT id, amount, free_shipping FROM shipping WHERE country_id=0 AND category_id=0 AND product_id=0 ORDER BY id DESC LIMIT 1");
$row = mysqli_fetch_assoc($r);
echo 'REST ' . $row['amount'] . ' free=' . $row['free_shipping'] . "\n";
$r2 = mysqli_query($db, "SELECT COUNT(*) c FROM shipping WHERE category_id=11 AND product_id=0");
$row2 = mysqli_fetch_assoc($r2);
echo 'CAT11 ' . $row2['c'] . "\n";
$r3 = mysqli_query($db, 'SELECT pro_img FROM product WHERE id=1');
$row3 = mysqli_fetch_assoc($r3);
echo 'IMG ' . $row3['pro_img'] . "\n";
