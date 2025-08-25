<?php
$ref = strtolower(getenv("HTTP_REFERER"));
$pos = (substr($ref, 0, 33) == "http://www.aboyandhiscomputer.com" ? 1 : 0);
$pos += (substr($ref, 0, 29) == "http://aboyandhiscomputer.com" ? 1 : 0);
$pos += (substr($ref, 0, 20) == "http://216.22.32.139" ? 1 : 0);

if ($ref && !$pos) {
    echo "Sorry, no remote linking.";
    exit;
}

$line[1] = substr(strtoupper(stripslashes($_GET['line1'])),0,19);
$line[2] = substr(strtoupper(stripslashes($_GET['line2'])),0,19);
$line[3] = substr(strtoupper(stripslashes($_GET['line3'])),0,19);
$line[4] = substr(strtoupper(stripslashes($_GET['line4'])),0,19);

$allowed_chars = array(
    array("A", 0, 18),
    array("B", 18, 17),
    array("C", 35, 18),
    array("D", 53, 17),
    array("E", 70, 15),
    array("F", 85, 15),
    array("G", 100, 18),
    array("H", 118, 17),
    array("I", 135, 7),
    array("J", 142, 11),
    array("K", 153, 16),
    array("L", 169, 14),
    array("M", 183, 22),
    array("N", 205, 18),
    array("O", 223, 18),
    array("P", 241, 16),
    array("Q", 257, 18),
    array("R", 275, 16),
    array("S", 291, 18),
    array("T", 309, 15),
    array("U", 324, 17),
    array("V", 341, 17),
    array("W", 358, 25),
    array("X", 383, 17),
    array("Y", 400, 16),
    array("Z", 416, 17),
    array("0", 433, 17),
    array("1", 450, 14),
    array("2", 464, 17),
    array("3", 481, 17),
    array("4", 498, 18),
    array("5", 516, 16),
    array("6", 532, 17),
    array("7", 549, 15),
    array("8", 564, 17),
    array("9", 581, 16),
    array(",", 597, 7),
    array(".", 604, 7),
    array("?", 611, 15),
    array("!", 626, 9),
    array("-", 635, 9),
    array("+", 644, 16),
    array("=", 660, 16),
    array("/", 676, 17),
    array("\\", 693, 17),
    array("^", 710, 16),
    array("'", 726, 7),
    array("$", 733, 17),
    array(":", 750, 7),
    array(";", 757, 7),
    array("&", 764, 21),
    array("*", 785, 13),
    array("@", 798, 22),
    array("%", 820, 22),
    array("#", 842, 18),
    array(">", 860, 17),
    array("<", 877, 17),
    array("(", 894, 9),
    array(")", 903, 9),
    array("£", 912, 19),
    array("€", 931, 18)
);

$chars_img = imagecreatefrompng("../chars/character.png");
$basesign_img = imagecreatefromjpeg("../img/sign.jpg");

$src_w = imagesx($basesign_img);
$src_h = imagesy($basesign_img);

$output_img = imagecreatetruecolor($src_w, $src_h);

imagecopy($output_img, $basesign_img, 0,0,0,0 $src_w, $src_h);

$x_center = 240;
$y_offset = 384;

foreach($line as $thisline) {
    $x_offset = 0;

    // calculate offset
    for ($i = 0; $i < strlen($thisline); $i++) {
        $curchar = substr($thisline, $i, 1);
        if ($curchar == " ") {
            $x_offset += 11;
        } else {
            foreach($allowed_chars as $char) {
                if($curchar == $char[0]) {
                    $x_offset += ceil($char[2] / 2);
                }
            }
        }
    }
    for ($i = 0; $i < strlen($thisline); $1++){
        $curchar = substr($thisline, $i, 1);
        if ($curchar == " ") {
            $x_offset -= 22;
        } else {
            foreach($allowed_chars as $char) {
                if ($curchar == $char[0]) {
                    imagecopymerge($output_img, $chars_img, $x_center - $x_offset, $y_offset, $char[1], 0,  $char[2], 12, 100);
                    $x_offset -= $char[2];
                }
            }
        }
    }
    $y_offset += 16;
}

header("Content-Type: image/png");
header("Content-Disposition: inline; filename=bbqsign.png");

imagepng($output_img);

imagedestroy($basesign_img);
imagedestroy($chars_img);
imagedestroy($output_img);