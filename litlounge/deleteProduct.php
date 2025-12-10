<?php
session_start();
require "connection.php";

if (isset($_POST["id"])) {
    $productId = $_POST["id"];

    if (isset($_SESSION["u"]["email"])) {
        $userEmail = $_SESSION["u"]["email"];
        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $productId . "' AND `user_email`='" . $userEmail . "'");

        if ($product_rs->num_rows == 1) {
            Database::iud("DELETE FROM `product` WHERE `id`='" . $productId . "'");
            echo "success";
        } else {
            echo "Failed to delete the product. Product not found or you do not have permission.";
        }
    } else {
        echo "User not logged in.";
    }
} else {
    echo "Product ID not provided.";
}
