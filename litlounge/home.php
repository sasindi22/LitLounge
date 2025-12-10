<?php

require "connection.php";

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Home | litlounge</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <link rel="icon" href="resources/logo.png">

</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <?php include "header.php"; ?>

            <hr />

            <div class="col-12 justify-content-center">
                <div class="row mb-3">

                    <div class="col-12 col-lg-8 ">

                        <div class="input-group mb-4 mt-4 justify-content-center">
                            <input type="text" class="form-control" style="max-width:500px; height: 40px; border-color: #0D3B66;" aria-label="Text input with dropdown button" id="basicSearchText" />

                            <select class="form-select" style="max-width: 250px; height: 40px; border-color: #0D3B66;" id="basicSearchSelect">
                                <option value="0">Categories</option>

                                <?php

                                $category_rs = Database::search("SELECT * FROM `category`");
                                $category_num = $category_rs->num_rows;

                                for ($x = 0; $x < $category_num; $x++) {
                                    $category_data = $category_rs->fetch_assoc();
                                ?>

                                    <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["name"]; ?></option>

                                <?php
                                }

                                ?>

                            </select>

                        </div>

                    </div>

                    <div class="col-12 col-lg-2 d-grid">
                        <button class="btn btn-primary mt-3 mb-3" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;"
                            onclick="basicSearch(0);">Search</button>
                    </div>

                    <div class="col-12 col-lg-2 mt-2 mt-lg-4 text-center ">
                        <a href="advanceSearch.php" class="link-secondary text-decoration-none fw-bold">Advanced</a>
                    </div>

                </div>
            </div>

            <hr />

            <div class="col-12" id="basicSearchResult">
                <div class="row">

                    <div class="col-12 d-none d-lg-block mb-3">
                        <div class="row mt-2 mb-2">
                            <div style="display: flex; justify-content: center; align-items: center;">
                                <video autoplay loop muted src="resources/litlounge.mp4" style="width: 1000px;"></video>
                            </div>
                        </div>
                    </div>

                    <?php

                    $c_rs = Database::search("SELECT * FROM `category`");
                    $c_num = $c_rs->num_rows;

                    for ($y = 0; $y < $category_num; $y++) {
                        $cdata = $c_rs->fetch_assoc();

                    ?>

                        <div class="col-12 mt-3 mb-3">
                            <a href="#" class="title1 text-decoration-none fs-10"><?php echo $cdata["name"]; ?></a> &nbsp;&nbsp;
                            <a href="#" class="title1 text-decoration-none fs-6">See All &nbsp; &rarr;</a>
                        </div>

                        <div class="col-12">
                            <div class="row border border-primary">
                                <div class="col-12">
                                    <div class="row justify-content-center">
                                        <?php
                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `category_id`='" . $cdata["id"] . "' 
                                    AND `status_id`='1' ORDER BY `datetime_added` DESC LIMIT 4 OFFSET 0");
                                        $product_num = $product_rs->num_rows;
                                        for ($z = 0; $z < $product_num; $z++) {
                                            $product_data = $product_rs->fetch_assoc();

                                            $author_rs = Database::search("SELECT `name` FROM `author` WHERE `id`='" . $product_data["author_id"] . "'");
                                            $author_data = $author_rs->fetch_assoc();

                                            $genre_rs = Database::search("SELECT `name` FROM `genre` WHERE `id`='" . $product_data["genre_id"] . "'");
                                            $genre_data = $genre_rs->fetch_assoc();

                                            $age_category_rs = Database::search("SELECT `name` FROM `age_category` WHERE `id`='" . $product_data["age_category_id"] . "'");
                                            $age_category_data = $age_category_rs->fetch_assoc();
                                        ?>
                                            <div class="card mt-2 mb-2" style="width: 320px; height: 500px;">
                                                <?php
                                                $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                $image_data = $image_rs->fetch_assoc();
                                                ?>
                                                <div class="card-img-wrapper mt-2 mb-2">
                                                    <img src="<?php echo $image_data["code"]; ?>" class="card-img" alt="Product Image" />
                                                    <div class="card-body">
                                                        <p class="card-title"><?php echo $product_data["title"]; ?></p>
                                                        <p class="card-sub-title">Author: <?php echo $author_data["name"]; ?></p>
                                                        <p class="card-sub-title"><?php echo $product_data["description"]; ?></p>
                                                        <p class="card-sub-title">Genre: <?php echo $genre_data["name"]; ?></p>
                                                        <p class="card-sub-title">Age Category: <?php echo $age_category_data["name"]; ?></p>
                                                        <?php if ($product_data["qty"] > 0) { ?>
                                                            <div class="text-center">
                                                                <span class="card-sub-title fw-bolder">Rs. <?php echo $product_data["price"]; ?>.00</span><br />
                                                                <span class="card-sub-title fw-bolder">Stock : </span>
                                                                <span class="card-sub-title fw-bolder"><?php echo $product_data["qty"]; ?></span><br /><br />
                                                            </div>
                                                            <button class="col-12 btn btn-danger" onclick="addToCart(<?php echo $product_data['id']; ?>);">Add to Cart</button>
                                                        <?php } else { ?>
                                                            <span class="card-text text-danger fw-bold">Out of Stock</span><br />
                                                            <span class="card-text text-danger fw-bold">No Items Available</span><br /><br />
                                                            <button class="col-12 btn btn-success disabled">Buy Now</button>
                                                            <button class="col-12 btn btn-danger disabled">Add to Cart</button>
                                                        <?php } ?>

                                                        <?php
                                                        if (isset($_SESSION["u"])) {
                                                            $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE 
                                                            `product_id` = '" . $product_data["id"] . "' AND `user_email` = '" . $_SESSION["u"]["email"] . "'");
                                                            $watchlist_num = $watchlist_rs->num_rows;
                                                            if ($watchlist_num == 1) {
                                                        ?>
                                                                <button class="btn btn-primary mt-2" style=" height:35px; background-color: #F4D35E;  border-color: #F4D35E;"
                                                                    onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                                    <i class="bi bi-heart-fill text-danger fs-5" id='heart<?php echo $product_data["id"]; ?>'></i>
                                                                </button>
                                                            <?php } else { ?>
                                                                <button class="btn btn-primary mt-2" style=" height:35px; background-color: #F4D35E; border-color: #F4D35E;"
                                                                    onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                                    <i class="bi bi-heart-fill text-dark fs-5" id='heart<?php echo $product_data["id"]; ?>'></i>
                                                                </button>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <button class="btn btn-primary mt-2" style="height:35px; background-color: #F4D35E; border-color: #F4D35E;"
                                                                onclick="window.location = 'index.php';">
                                                                <i class="bi bi-heart-fill text-dark fs-5"></i>
                                                            </button>
                                                        <?php } ?>

                                                        <a href='<?php echo "singleProductView.php?id=" . $product_data["id"]; ?>' class="btn btn-primary mt-2"
                                                            style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>



                                    </div>
                                </div>
                            </div>
                        </div>


                    <?php
                    }

                    ?>

                </div>
            </div>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>

</body>

</html>