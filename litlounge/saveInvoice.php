<?php
session_start();
require "connection.php";

if (isset($_SESSION["u"])) {
    $o_id = $_POST["o"];
    $p_id = $_POST["i"];
    $mail = $_POST["m"];
    $amount = $_POST["a"];
    $qty = $_POST["q"];

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $p_id . "'");
    if ($product_rs) {
        $product_data = $product_rs->fetch_assoc();

        $current_qty = $product_data["qty"];
        $new_qty = $current_qty - $qty;

        $update_product = Database::iud("UPDATE `product` SET `qty`='" . $new_qty . "' WHERE `id`='" . $p_id . "'");

        if ($update_product) {
            $d = new DateTime();
            $tz = new DateTimeZone("Asia/Colombo");
            $d->setTimezone($tz);
            $date = $d->format("Y-m-d H:i:s");

            $insert_invoice = Database::iud("INSERT INTO `invoice` (`order_id`,`date`,`total`,`qty`,`status`,`product_id`,`user_email`) VALUES ('" . $o_id . "','" . $date . "','" . $amount . "','" . $qty . "','0','" . $p_id . "','" . $mail . "')");

            if ($insert_invoice) {
                echo "1";
            } else {
                echo "Failed to insert invoice";
            }
        }  
    } else {
        echo "Product not found";
    }
} else {
    echo "User not logged in";
}
?>
