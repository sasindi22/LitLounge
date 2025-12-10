<?php
require "connection.php";

if (isset($_GET["id"])) {

    $pid = $_GET["id"];

    $product_rs = Database::search("SELECT 
    p.category_id, p.price, p.qty, p.description, p.title,
     p.status_id, p.user_email, p.datetime_added, p.delivery_fee_colombo, p.delivery_fee_other,
    g.name AS genre_name,
    a.name AS age_category_name,
    au.name AS author_name
FROM `product` AS p
LEFT JOIN `genre` AS g ON p.genre_id = g.id
LEFT JOIN `age_category` AS a ON p.age_category_id = a.id
LEFT JOIN `author` AS au ON p.author_id = au.id
WHERE p.id = '" . $pid . "'");

    $product_num = $product_rs->num_rows;

    if ($product_num == 1) {
        $product_data = $product_rs->fetch_assoc();
?>

        <!DOCTYPE html>

        <html>

        <head>

            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?php echo $product_data["title"]; ?></title>
            <link rel="stylesheet" href="bootstrap.css" />
            <link rel="stylesheet" href="style.css" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

            <link rel="icon" href="resources/logo.png">

        </head>

        <body>

            <div class="container-fluid">
                <div class="row">

                    <?php include "header.php"; ?>

                    <div class="col-12 mt-0 bg-white singleProduct">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12 col-lg-2 order-2 order-lg-1">
                                        <ul>

                                            <?php

                                            $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id` ='" . $pid . "'");
                                            $image_num = $image_rs->num_rows;
                                            $img = array();

                                            if ($image_num != 0) {

                                                for ($x = 0; $x < $image_num; $x++) {

                                                    $image_data = $image_rs->fetch_assoc();
                                                    $img[$x] = $image_data["code"];

                                            ?>

                                                    <li class="d-flex flex-column justify-content-center align-items-center border-danger border-1 border-secondary">
                                                        <img src="<?php echo $img["$x"]; ?>" class="img-thumbnail mt-1 mb-1" style="height: 150px; width: auto;"
                                                            id="productImg<?php echo $x; ?>" onclick="loadMainImg(<?php echo $x; ?>);" />
                                                    </li>

                                                <?php

                                                }
                                            } else {

                                                ?>

                                                <li class="d-flex flex-column justify-content-center align-items-center border-danger border-1 border-secondary mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>
                                                <li class="d-flex flex-column justify-content-center align-items-center border-danger border-1 border-secondary mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>
                                                <li class="d-flex flex-column justify-content-center align-items-center border-danger border-1 border-secondary mb-1">
                                                    <img src="resources/empty.svg" class="img-thumbnail mt-1 mb-1" />
                                                </li>

                                            <?php

                                            }

                                            ?>

                                        </ul>
                                    </div>

                                    <div class="col-lg-4 order-2 order-lg-1 d-flex d-lg-block">
                                        <div class="row">
                                            <div class="col-12 align-items-center border border-1 border-secondary mt-1 mb-1">
                                                <div class="main-img" id="main-img"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-6 order-3">
                                        <div class="row">
                                            <div class="col-12">

                                                <div class="row border-bottom border-dark">
                                                    <nav aria-label="breadcrumb">
                                                        <ol class="breadcrumb">
                                                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                                                            <li class="breadcrumb-item active" aria-current="page">Single Product View</li>
                                                        </ol>
                                                    </nav>
                                                </div>

                                                <div class="row border-bottom border-dark">
                                                    <div class="col-12 my-0">
                                                        <span class="title1"><?php echo $product_data["title"]; ?></span>


                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-dark">
                                                    <div class="col-12 my-2">
                                                        <span class="badge">
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>
                                                            <i class="bi bi-star-fill text-warning fs-5"></i>

                                                            &nbsp;&nbsp;

                                                            <label class="title2">4.5 Stars | 39 Reviews & Ratings</label>

                                                        </span>
                                                    </div>
                                                </div>

                                                <?php

                                                $price = $product_data["price"];
                                                $adding_price = ($price / 100) * 5;
                                                $new_price = $price + $adding_price;
                                                $difference = $new_price - $price;
                                                $percentage = ($difference / $price) * 100;

                                                ?>

                                                <div class="row border-bottom border-dark">
                                                    <div class="col-12 my-2">
                                                        <span class="title2">Rs.<?php echo $price; ?>.00</span>
                                                        &nbsp;&nbsp; | &nbsp; &nbsp;
                                                        <span class="title2 text-danger text-decoration-line-through">Rs.<?php echo $new_price ?>.00</span>
                                                        &nbsp;&nbsp; | &nbsp; &nbsp;
                                                        <span class="title2 text-black-50">Rs.<?php echo $difference; ?>.00 (<?php echo $percentage; ?>%)</span>
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-dark">
                                                    <div class="col-12 my-2">
                                                        <span class="title2 fs-5"><b>Warrenty : </b>6 Months Warrenty</span><br />
                                                        <span class="title2 fs-5"><b>Return Policy : </b>1 Months Return Policy</span><br />
                                                        <span class="title2 fs-5"><b>In Stock : </b><?php echo $product_data["qty"]; ?> Items Available</span><br />
                                                    </div>
                                                </div>

                                                <div class="row border-bottom border-dark">
                                                    <div class="col-12 my-2">
                                                        <div class="row g-2 g-lg-0 offset-lg-1 gap-lg-5">
                                                            <div class="col-12 col-lg-5 border border-1 border-dark text-center">

                                                                <?php

                                                                $user = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                                                $user_data = $user->fetch_assoc();

                                                                ?>

                                                                <span class="title2 fs-4"><?php echo $user_data["fname"] . " " . $user_data["lname"]; ?></span>
                                                            </div>
                                                            <div class="col-12 col-lg-5 border border-1 border-dark text-center">
                                                                <span class="title2 fs-4"><b>Sold :</b>10 Items</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="my-2 offset-lg-2 col-12 col-lg-8 border border-1 border-danger rounded">
                                                                <div class="row">
                                                                    <div class="col-3 col-lg-2 border-end border-2 border-danger">
                                                                        <img src="resources/pricetag.png" />
                                                                    </div>
                                                                    <div class="col-9 col-lg-10">
                                                                        <span class="title2 text-danger fs-5">
                                                                            Stand a chance to get 5% discount by using VISA or MASTER
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12 my-2">
                                                                <div class="row g-2">

                                                                    <div class="border border-1 border-secondary rounded overflow-hidden  mt-1 position-relative product-qty" style="width:300px; height:50px;">
                                                                        <div class="col-12">
                                                                            <span>Quantity : </span>
                                                                            <input type="text" class="border-0 fs-5 fw-bold text-start" style="outline: none;" pattern="[0-9]" value="1" id="qty_input"
                                                                                onkeyup='checkValue(<?php echo $product_data["qty"]; ?>);' />

                                                                            <div class="position-absolute border-0 qty-buttons">
                                                                                <div class="justify-content-center d-flex flex-column align-items-center border border-1 border-secondary qty-inc"
                                                                                    onclick='qty_inc(<?php echo $product_data["qty"]; ?>)'>
                                                                                    <i class="bi bi-caret-up-fill text-primary fs-5"></i>
                                                                                </div>
                                                                                <div class="justify-content-center d-flex flex-column align-items-center border border-1 border-secondary qty-dec"
                                                                                    onclick='qty_dec(<?php echo $product_data["qty"]; ?>)'>
                                                                                    <i class="bi bi-caret-down-fill text-primary fs-5"></i>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>



                                                                    <div class="row">
                                                                        <div class="col-12 mt-5">
                                                                            <div class="row">
                                                                                <div class="col-4 d-grid">
                                                                                    <button class="btn btn-success" style=" height:45px; background-color: #0D3B66; border-color: #0D3B66;" type="submit" id="payhere-payment"
                                                                                        onclick="payNow(<?php echo $pid; ?>);">Buy Now</button>
                                                                                </div>
                                                                                <div class="col-4 d-grid">
                                                                                    <button class="btn btn-danger" onclick="addToCart(<?php echo $pid; ?>);">Add To Cart</button>
                                                                                </div>
                                                                                <div class="col-4 d-grid">

                                                                                    <?php

                                                                                    if (isset($_SESSION["u"])) {

                                                                                        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id` = '" . $pid . "' AND `user_email` = '" . $_SESSION["u"]["email"] . "'");
                                                                                        $watchlist_num = $watchlist_rs->num_rows;

                                                                                        if ($watchlist_num == 1) {

                                                                                    ?>

                                                                                            <button class="btn btn-outline-light" style=" height:45px; background-color: #F4D35E;  border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $pid; ?>);'>
                                                                                                <i class="bi bi-heart-fill text-danger fs-4" id='heart<?php echo $pid; ?>'></i>
                                                                                            </button>

                                                                                        <?php

                                                                                        } else {

                                                                                        ?>

                                                                                            <button class="btn btn-outline-light" style=" height:45px; background-color: #F4D35E;  border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $pid; ?>);'>
                                                                                                <i class="bi bi-heart-fill text-dark fs-4" id='heart<?php echo $pid; ?>'></i>
                                                                                            </button>

                                                                                        <?php

                                                                                        }
                                                                                    } else {

                                                                                        ?>

                                                                                        <button class="btn btn-outline-light" style=" height:45px; background-color: #F4D35E;  border-color: #F4D35E;" onclick="window.location = 'index.php';">
                                                                                            <i class="bi bi-heart-fill text-dark fs-4"></i>
                                                                                        </button>

                                                                                    <?php

                                                                                    }

                                                                                    ?>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <hr class="col-lg-6 col-md-12 navy mt-3 mb-3">
                            <div class="bg-white">
                                <div class="row me-0 mt-4 mb-3 border-bottom border-1 border-dark border-end">
                                    <div class="col-lg-6 col-md-12">
                                        <span class="title1">Book Details</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 col-lg-6">
                                <div class="row">
                                    <div class="col-3">
                                        <label class="form-label fs-4 fw-bold">Name: </label>
                                    </div>
                                    <div class="col-9">
                                        <label class="form-label fs-4"><?php echo $product_data["title"]; ?></label>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label fs-4 fw-bold">Author: </label>
                                    </div>
                                    <div class="col-9">
                                        <label class="form-label fs-4"><?php echo $product_data["author_name"]; ?></label>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label fs-4 fw-bold">Genre : </label>
                                    </div>
                                    <div class="col-9">
                                        <label class="form-label fs-4"><?php echo $product_data["genre_name"]; ?></label>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fs-4 fw-bold">Book Summary : </label>
                                        <label class="form-label fs-4"><?php echo $product_data["description"]; ?></label>
                                    </div>

                                </div>
                            </div>


                            <div>
                                <div class="row me-0 mt-4 mb-3 border-bottom border-1 border-dark border-end">
                                    <div class="">
                                        <span class="title1">Feedbacks</span>
                                    </div>
                                </div>
                                <div class="row border border-1 border-dark rounded me-0 overflow-scroll" style="height: 300px;">

                                    <?php

                                    $feedback_rs = Database::search("SELECT * FROM `feedback` WHERE `product_id`='" . $pid . "'");
                                    $feedback_num = $feedback_rs->num_rows;

                                    if ($feedback_num == 0) {

                                    ?>

                                        <div class="col-12 mt-1 mb-1 mx-1">
                                            <div class="row border border-1 border-dark rounded me-0">
                                                <div class="col-12 text-center">
                                                    <span class="text-center"><i class="bi bi-binoculars" style="font-size: 140px;"></i></span>
                                                </div>
                                                <div class="col-12 mb-3 ms-0 text-center">
                                                    <span class="text-black-50 fs-1">No feedbacks yet..</span>
                                                </div>
                                            </div>
                                        </div>

                                        <?php

                                    } else {

                                        for ($i = 0; $i < $feedback_num; $i++) {

                                            $feedback_data = $feedback_rs->fetch_assoc();

                                            $buyer_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $feedback_data["user_email"] . "'");
                                            $buyer_data = $buyer_rs->fetch_assoc();

                                        ?>

                                            <div class="col-12 mt-1 mb-1 mx-1">
                                                <div class="row border border-1 border-dark rounded me-0">
                                                    <div class="col-10 mt-2 mb-2 ms-0 p-2">
                                                        <span class="fw-bold fs-5"><?php echo $buyer_data["fname"] . " " . $buyer_data["lname"]; ?></span>
                                                    </div>
                                                    <div class="col-2 mt-2 mb-2 me-0 p-2">

                                                        <?php
                                                        if ($feedback_data["type"] == 1) {
                                                        ?>
                                                            <span class="badge bg-success fs-5">Positive</span>
                                                        <?php
                                                        } elseif ($feedback_data["type"] == 2) {
                                                        ?>
                                                            <span class="badge bg-success fs-5">Neutral</span>
                                                        <?php
                                                        } elseif ($feedback_data["type"] == 3) {
                                                        ?>
                                                            <span class="badge bg-success fs-5">Negative</span>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                    <div class="col-12">
                                                        <hr />
                                                    </div>
                                                    <div class="col-12">
                                                        <p class="text-center fw-bold text-black-50"><?php echo $feedback_data["feedback"]; ?></p>
                                                    </div>
                                                    <div class="offset-6 col-6 text-end">
                                                        <label class="form-label fs-6"><?php echo $feedback_data["date"]; ?></label>
                                                    </div>
                                                </div>
                                            </div>

                                    <?php


                                        }
                                    }

                                    ?>

                                </div>
                            </div>

                        </div>
                    </div>

                    <?php include "footer.php"; ?>

                </div>
            </div>

            <script src="bootstrap.bundle.js"></script>
            <script src="script.js"></script>
            <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>

        </body>

        </html>

<?php

    } else {

        echo ("Sorry for the Inconvenience !!!");
    }
} else {

    echo ("Something Went Wrong !!!");
}


?>