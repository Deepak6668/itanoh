<?php
$db = mysqli_connect('127.0.0.1', 'root', '', 'tanoe_itanohdb');
$r = mysqli_query($db, 'SELECT id, title, pro_img, status FROM product ORDER BY id');
while ($row = mysqli_fetch_assoc($r)) {
    echo $row['id'] . "\t" . $row['title'] . "\t" . $row['status'] . "\t" . $row['pro_img'] . "\n";
}
$r2 = mysqli_query($db, "SELECT id, country_id, category_id, product_id, amount, cost, free_shipping FROM shipping WHERE country_id=0 LIMIT 5");
echo "--- rest world ---\n";
while ($row = mysqli_fetch_assoc($r2)) {
    print_r($row);
}
