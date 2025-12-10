<?php

require "connection.php";

$email = $_POST["e"];
$np = $_POST["n"];
$rnp = $_POST["r"];
$vcode = $_POST["v"];

if (empty($email)) {
    echo ("  Missing Email Address !!!");
} elseif (empty($np)) {
    echo ("  Please insert a New Password !!!");
} elseif (strlen($np) < 5 || strlen($np) > 20) {
    echo ("  Invalid Password !!!");
} elseif (empty($rnp)) {
    echo ("  Please Re-type your New Password !!!");
} elseif ($np != $rnp) {
    echo ("  Password does not matched !!!");
} elseif (empty($vcode)) {
    echo ("  Please enter your Verification Code !!!");
} else {

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `verification_code`='" . $vcode . "'");
    $n = $rs->num_rows;

    if ($n == 1) {
        Database::iud("UPDATE `user` SET `password`='" . $np . "' WHERE `email`='" . $email . "'");

        echo ("  Success.");
    } else {

        echo ("  Invalid Email or Verification Code");
    }
}
