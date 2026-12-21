<?php
$candidates = [
    'C:/Users/ABC/.cursor/projects/f-xampp8-2-12-htdocs-itanoh/assets/itanoh-shoes.jpg',
    'f:/xampp8.2.12/htdocs/itanoh/product_pic/1796714320_1fd7109369ac2f6e7018.png',
];
foreach ($candidates as $p) {
    if (file_exists($p)) {
        $info = @getimagesize($p);
        echo $p . ' size=' . filesize($p) . ' ' . ($info ? $info[0].'x'.$info[1].' '.$info['mime'] : 'noinfo') . "\n";
    } else {
        echo $p . " MISSING\n";
    }
}
