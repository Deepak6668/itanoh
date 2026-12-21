<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$src = 'f:/xampp8.2.12/htdocs/itanoh/product_pic/1796714352_b409d6993653248d0ecd.png';
$extra = 'product_pic/tmp_delete_test_running_shoes.png';
$dest = 'f:/xampp8.2.12/htdocs/itanoh/' . $extra;
if (!file_exists($src)) {
    echo "SRC_MISSING\n";
    exit(1);
}
if (!copy($src, $dest)) {
    echo "COPY_FAIL\n";
    exit(1);
}
$db = mysqli_connect('127.0.0.1', 'root', '', 'tanoe_itanohdb');
if (!$db) {
    echo "DB_FAIL\n";
    exit(1);
}
$r = mysqli_query($db, 'SELECT pro_img FROM product WHERE id=1');
$row = mysqli_fetch_assoc($r);
$current = trim((string)$row['pro_img']);
if (strpos($current, $extra) === false) {
    $next = $current === '' ? $extra : ($current . ',' . $extra);
    mysqli_query($db, "UPDATE product SET pro_img='" . mysqli_real_escape_string($db, $next) . "' WHERE id=1");
} else {
    $next = $current;
}
echo $next . "\n";
echo file_exists($dest) ? "EXTRA_OK\n" : "EXTRA_MISSING\n";
