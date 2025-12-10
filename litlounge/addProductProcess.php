<?php

session_start();
require "connection.php";

$email = $_SESSION["u"]["email"];

$category = $_POST["ca"];
$genre = $_POST["g"];
$age = $_POST["a"];
$title = $_POST["t"];
$aut = $_POST["aut"];
$aut_in = $_POST["aut_in"];
$qty = $_POST["qty"];
$cost = $_POST["cost"];
$dwc = $_POST["dwc"];
$doc = $_POST["doc"];
$desc = $_POST["desc"];

if ($category == "0") {
    echo ("Please select a Category");
} else if ($genre == "0") {
    echo ("Please select a Genre");
} else if ($age == "0") {
    echo ("Please select a Age Category");
} else if (empty($title)) {
    echo ("Please Enter a Title");
} else if (strlen($title <= 100)) {
    echo ("Title should have lower than 100 characters");
} else if ($aut == "0" && empty($aut_in)) {
    echo ("Please select an Author or add a new Author");
} else if (empty($qty)) {
    echo ("Please Enter the Quantity.");
} else if ($qty == "0" | $qty == "e" | $qty < 0) {
    echo ("Invalid input for Quantity");
} else if (empty($cost)) {
    echo ("Please Enter the Price.");
} else if (!is_numeric($cost)) {
    echo ("Invalid input for Cost");
} else if (empty($dwc)) {
    echo ("Please Enter the delivery fee for Colombo.");
} else if (!is_numeric($dwc)) {
    echo ("Invalid input for delivery cost inside Colombo");
} else if (empty($doc)) {
    echo ("Please Enter the delivery fee for out of Colombo.");
} else if (!is_numeric($doc)) {
    echo ("Invalid input for delivery cost out of Colombo");
} else if (empty($desc)) {
    echo ("Please Enter a Description.");
} else {


    $author_rs = Database::search("SELECT * FROM `author` WHERE `id`='" . $aut . "'");
    $author_id;
    if ($author_rs->num_rows == 1) {
        $author_data = $author_rs->fetch_assoc();
        $author_id = $author_data["id"];
    } else {
        Database::iud("INSERT INTO `author`(`author_id`) VALUES ('" . $aut . "')");
        $author_id = Database::$connection->insert_id;
    }

    $age_rs = Database::search("SELECT * FROM `age_category` WHERE `id`='" . $age . "'");
    $age_id;
    if ($age_rs->num_rows == 1) {
        $age_data = $age_rs->fetch_assoc();
        $age_id = $age_data["id"];
    } else {
        Database::iud("INSERT INTO `age_category`(`age_category_id`) VALUES ('" . $age . "')");
        $age_id = Database::$connection->insert_id;
    }

    $genre_rs = Database::search("SELECT * FROM `genre` WHERE `id`='" . $genre . "'");
    $genre_id;
    if ($genre_rs->num_rows == 1) {
        $genre_data = $genre_rs->fetch_assoc();
        $genre_id = $genre_data["id"];
    } else {
        Database::iud("INSERT INTO `genre`(`genre_id`) VALUES ('" . $genre . "')");
        $bgenre_id = Database::$connection->insert_id;
    }


    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $data = $d->format("Y-m-d H:i:s");

    $status = 1;

    Database::iud("INSERT INTO `product` 
        (`category_id`,`genre_id`,`age_category_id`,`author_id`,`price`,`qty`,`description`,`title`,`status_id`,`user_email`,`datetime_added`,`delivery_fee_colombo`,`delivery_fee_other`) VALUES
        ('" . $category . "','" . $genre_id . "','" . $age_id . "','" . $author_id . "','" . $cost . "','" . $qty . "','" . $desc . "','" . $title . "','" . $status . "','" . $email . "','" . $data . "','" . $dwc . "','" . $doc . "')");

    $product_id = Database::$connection->insert_id;

    $length = sizeof($_FILES);

    if ($length <= 3 && $length > 0) {

        $allowed_img_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");

        for ($x = 0; $x < $length; $x++) {
            if (isset($_FILES["image" . $x])) {

                $img_file = $_FILES["image" . $x];
                $file_extention = $img_file["type"];

                if (in_array($file_extention, $allowed_img_extentions)) {

                    $new_img_extention;

                    if ($file_extention == "image/jpg") {
                        $new_img_extention = ".jpg";
                    } else if ($file_extention == "image/jpeg") {
                        $new_img_extention = ".jpeg";
                    } else if ($file_extention == "image/png") {
                        $new_img_extention = ".png";
                    } else if ($file_extention == "image/svg+xml") {
                        $new_img_extention = ".svg";
                    }

                    $file_name = "resources//books//" . $title . "_" . $x . "_" . uniqid() . $new_img_extention;
                    move_uploaded_file($img_file["tmp_name"], $file_name);

                    Database::iud("INSERT INTO `images`(`code`,`product_id`) VALUES ('" . $file_name . "','" . $product_id . "')");
                } else {
                    echo ("Invalid Image type");
                }
            }
        }

        echo ("Product image saved successfully");
    } else {
        echo ("Invalid image count");
    }
}
