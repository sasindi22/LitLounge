<?php

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart | litlounge</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            if (isset($_SESSION["u"])) {

                $email = $_SESSION["u"]["email"];

                $total = 0;
                $subtotal = 0;
                $shipping = 0;

            ?>

                <div class="col-12 pt-3" style="background-color: #E3E5E4;">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 border border-1 border-primary rounded mb-3">
                    <div class="row">

                        <div class="col-12 text-center">
                            <label class="title1">Cart</label>
                        </div>

                        <div class="col-12 col-lg-12">
                            <hr />
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="offset-lg-2 col-12 col-lg-6 mb-3">
                                    <input type="text" class="form-control" style="height: 40px;" placeholder="Search in Cart..." />
                                </div>
                                <div class="col-12 col-lg-2 d-grid mb-3">
                                    <button class="btn btn-primary" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;">Search</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr />
                        </div>

                        <?php

                        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $email . "'");
                        $cart_num = $cart_rs->num_rows;

                        if ($cart_num == 0) {

                        ?>

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12"></div>
                                    <div class="col-12 text-center mb-2">
                                        <label class="title1">
                                            You have no items in your Cart yet.
                                        </label>
                                    </div>
                                    <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3">
                                        <a href="home.php" class="btn btn-primary mt-2 fs-4" style="height:40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;">
                                            Start Shopping
                                        </a>
                                    </div>
                                </div>
                            </div>

                        <?php

                        } else {

                        ?>

                            <div class="col-12 col-lg-9">
                                <div class="row">
                                    <?php
                                    for ($x = 0; $x < $cart_num; $x++) {
                                        $cart_data = $cart_rs->fetch_assoc();

                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $cart_data["product_id"] . "'");
                                        $product_data = $product_rs->fetch_assoc();

                                        $total = $total + ($product_data["price"] * $cart_data["qty"]);

                                        $address_rs = Database::search("SELECT district.id AS did FROM `user_has_address` INNER JOIN `city` ON user_has_address.city_id=city.id INNER JOIN `district` ON city.district_id=district.id WHERE `user_email`='" . $email . "'");
                                        $address_data = $address_rs->fetch_assoc();

                                        $ship = 0;
                                        if ($address_data["did"] == 1) {
                                            $ship = $product_data["delivery_fee_colombo"];
                                            $shipping = $shipping + $ship;
                                        } else {
                                            $ship = $product_data["delivery_fee_other"];
                                            $shipping = $shipping + $ship;
                                        }

                                        $seller_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $product_data["user_email"] . "'");
                                        $seller_data = $seller_rs->fetch_assoc();
                                        $seller = $seller_data["fname"] . " " . $seller_data["lname"];

                                        $genre_rs = Database::search("SELECT * FROM `genre` WHERE `id` = '" . $product_data["genre_id"] . "'");
                                        $genre_data = $genre_rs->fetch_assoc();

                                        $age_rs = Database::search("SELECT * FROM `age_category` WHERE `id` = '" . $product_data["age_category_id"] . "'");
                                        $age_data = $age_rs->fetch_assoc();

                                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id` = '" . $product_data["id"] . "'");
                                        $image_data = $image_rs->fetch_assoc();
                                    ?>

                                        <div class=" mb-3 mx-0 col-12">
                                            <div class="row g-0">
                                                <div class="col-md-4 col-lg-6 d-flex align-items-center justify-content-center">
                                                    <img src="<?php echo $image_data["code"]; ?>" class="img-fluid img-thumbnail" style="height: 500px;">
                                                </div>
                                                <div class=" col-md-4 col-lg-6">
                                                    <div>
                                                        <h3 class="card-title"><?php echo $product_data["title"]; ?></h3>
                                                        <p class="card-info"><strong>Summary : </strong><?php echo $product_data["description"]; ?>
                                                        <p class="card-info"><strong>Seller :</strong> <?php echo $seller; ?></p>
                                                        <p class="card-info"><strong>Genre :</strong> <?php echo $genre_data["name"]; ?></p>
                                                        <?php if ($product_data["qty"] > 0) { ?>
                                                            <p class="card-info"><strong>Price :</strong> Rs. <?php echo $product_data["price"]; ?>.00</p>
                                                            <p class="card-info"><strong>Delivery Fee :</strong> Rs.<?php echo $ship; ?>.00</p>
                                                            <button class="btn btn-primary mt-2 col-lg-12 " style="height:35px; background-color: #0D3B66; border-color: #0D3B66;" id="payhere-payment" onclick="payNow(<?php echo $product_data['id']; ?>);">Buy Now</button>

                                                            <button class="btn btn-danger mt-2 col-lg-12" style="height:35px;"
                                                                onclick="deleteFromCart(<?php echo $cart_data['id']; ?>);">Remove</button>

                                                        <?php } else { ?>
                                                            <p class="card-text text-danger fw-bold">Out of Stock</p>
                                                            <p class="card-text text-danger fw-bold">No Items Available</p>
                                                            <button class="btn btn-success disabled">Buy Now</button>
                                                            <button class="btn btn-danger disabled">Remove</button>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="col-12 col-lg-3">

                                <div class="row">

                                    <div class="col-12">
                                        <label class="title1">Summary</label>
                                    </div>

                                    <div class="col-12">
                                        <hr />
                                    </div>

                                    <div class="col-6 mb-3">
                                        <span class="fs-3 title2">Items (<?php echo $cart_num; ?>)</span>
                                    </div>

                                    <div class="col-6 text-end mb-3">
                                        <span class="fs-3 title2">Rs. <?php echo $total; ?> .00</span>
                                    </div>

                                    <div class="col-6">
                                        <span class="fs-3 title2">Delivery Fee</span>
                                    </div>

                                    <div class="col-6 text-end">
                                        <span class="fs-3 title2">Rs. <?php echo $shipping; ?> .00</span>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <hr />
                                    </div>

                                    <div class="col-6 mt-2">
                                        <span class="title2">Total</span>
                                    </div>

                                    <div class="col-6 mt-2 text-end">
                                        <span class="title2">Rs. <?php echo ($shipping + $total); ?> .00</span>
                                    </div>

                                    <div class="col-12 mt-3 mb-3 d-grid">
                                        <button class="btn btn-primary fs-5 fw-bold" type="submit" id="payhere-payment" onclick="payNow(<?php echo $pid; ?>);">CHECKOUT</button>
                                    </div>
                                </div>
                            </div>
                    </div>

                <?php

                        }

                ?>

                </div>
        </div>

    <?php

            } else {

                header("location:index.php");
            }

            include "footer.php";

    ?>

    </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script>
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        })
    </script>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
</body>

</html>