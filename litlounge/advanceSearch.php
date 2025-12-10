<?php

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Advanced Search | litlounge</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <link rel="icon" href="resources/logo.png">

</head>

<body class="background">

    <div class="container-fluid">
        <div class="row">

            <div class="col-12 mb-2">
                <?php include "header.php"; ?>
            </div>

            <div class="col-12 mb-2">
                <div class="row">
                    <div class="offset-lg-4 col-12 col-lg-4">
                        <div class="row">
                            <div class="col-12 text-center">
                                <p class="title1 mt-3 ">Advanced Search</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="offset-lg-2 col-12 col-lg-8 bg-body rounded mb-2">
                <div class="row">

                    <div class="offset-lg-1 col-12 col-lg-10">
                        <div class="row">
                            <div class="col-12 col-lg-10 mt-2 mb-1">
                                <input type="text" class="form-control" placeholder="Type Keyword to Search Books..." id="t" />
                            </div>
                            <div class="col-12 col-lg-2 mt-2 mb-1 d-grid">
                                <button class="btn btn-primary" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;"
                                    onclick="advancedSearch(1)">Search</button>
                            </div>
                            <div class="col-12">
                                <hr class="border border-3 border-primary" />
                            </div>
                        </div>
                    </div>

                    <div class="offset-lg-1 col-12 col-lg-10">
                        <div class="row">

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12 col-lg-6 mb-2">
                                        <select class="form-select" id="category">
                                            <option value="0">Select Category</option>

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

                                    <div class="col-12 col-lg-6 mb-2">
                                        <select class="form-select" id="genre">
                                            <option value="0">Select Genre</option>

                                            <?php

                                            $genre_rs = Database::search("SELECT * FROM `genre`");
                                            $genre_num = $genre_rs->num_rows;

                                            for ($x = 0; $x < $genre_num; $x++) {

                                                $genre_data = $genre_rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $genre_data["id"]; ?>"><?php echo $genre_data["name"]; ?></option>

                                            <?php

                                            }

                                            ?>

                                        </select>
                                    </div>

                                    <div class="col-12 col-lg-6 mb-2">
                                        <select class="form-select" id="age">
                                            <option value="0">Select Age Category</option>

                                            <?php

                                            $age_rs = Database::search("SELECT * FROM `age_category`");
                                            $age_num = $age_rs->num_rows;

                                            for ($x = 0; $x < $age_num; $x++) {

                                                $age_data = $age_rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $age_data["id"]; ?>"><?php echo $age_data["name"]; ?></option>

                                            <?php

                                            }

                                            ?>

                                        </select>
                                    </div>


                                    <div class="col-12 col-lg-6 mb-2">
                                        <select class="form-select" id="author">
                                            <option value="0">Select Author</option>
                                            <?php
                                            $author_rs = Database::search("SELECT * FROM `author`");
                                            $author_num = $author_rs->num_rows;

                                            for ($x = 0; $x < $author_num; $x++) {
                                                $author_data = $author_rs->fetch_assoc();
                                            ?>
                                                <option value="<?php echo $author_data["id"]; ?>"><?php echo $author_data["name"]; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-12 col-lg-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Price From..." id="pf" />
                                    </div>
                                    <div class="col-12 col-lg-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Price To..." id="pt" />
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="offset-lg-2 col-12 col-lg-8 bg-body rounded mb-2">
                <div class="row">
                    <div class="offset-lg-8 offset-4 col-lg-4 col-8 mt-2 mb-2">
                        <select class="form-select border border-start-0 border-top-0 border-end-0 border-2 border-primary rounded-0 shadow-none" id="s">
                            <option value="0">SORT BY</option>
                            <option value="1">PRICE HIGH TO LOW</option>
                            <option value="2">PRICE LOW TO HIGH</option>
                            <option value="3">QUANTITY HIGH TO LOW</option>
                            <option value="4">QUANTITY LOW TO HIGH</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="offset-lg-2 col-12 col-lg-8 bg-body mb-5">
                <div class="row">

                    <div class="offset-lg-1 col-12 col-lg-10 text-center">
                        <div class="row" id="view_area">
                            <div class="offset-5 col-2 mt-5">
                                <span class="fw-bold text-black-50"><i class="bi bi-search" style="font-size: 100px;"></i></span>
                            </div>
                            <div class="offset-3 col-6 mt-3 mb-5">
                                <span class="h1 text-black-50 fw-bold">No Items Searched Yet...</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>

</body>

</html>