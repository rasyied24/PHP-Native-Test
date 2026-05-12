<?php
// Run this once to generate the no-photo.png placeholder.
// php generate_placeholder.php

$img = imagecreatetruecolor(80, 80);
$bg  = imagecolorallocate($img, 241, 242, 246);
$fg  = imagecolorallocate($img, 189, 195, 199);
imagefilledrectangle($img, 0, 0, 79, 79, $bg);
imageellipse($img, 40, 30, 28, 28, $fg);
imagefilledellipse($img, 40, 30, 26, 26, $fg);
imagefilledrectangle($img, 12, 52, 68, 78, $fg);
imagepng($img, __DIR__ . '/assets/img/no-photo.png');
imagedestroy($img);
echo "no-photo.png created.\n";
