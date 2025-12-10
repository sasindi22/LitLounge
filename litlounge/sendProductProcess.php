<?php
session_start();
require "connection.php";

if (isset($_SESSION["u"]["email"])) {
    $email = $_SESSION["u"]["email"];
} else {
    echo "User not logged in.";
    exit();
}

if (isset($_GET["id"])) {
    $pid = $_GET["id"];
} else {
    echo "Product ID not provided.";
    exit();
}

$product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $pid . "' AND `user_email`='" . $email . "'");
$product_num = $product_rs->num_rows;

if ($product_num == 1) {
    $product_data = $product_rs->fetch_assoc();
    $_SESSION["p"] = $product_data;
    echo "success";
} else {
    echo "Something went wrong.";
}
