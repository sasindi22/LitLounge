<?php

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Books | litlounge</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <link rel="icon" href="resources/logo.png">

</head>

<body>

    <div class="container-fluid">
        <div class="row gy-3">

            <?php include "header.php";

            if (isset($_SESSION["u"])) {

            ?>

                <div class="col-12">
                    <div class="row">

                        <div class="col-12 text-center">
                            <h2 class="h2 fw-bold" style="color: #0D3B66;">Add New Book</h2><br />
                        </div>

                        <div class="col-12">
                            <div class="row">

                                <div class="col-12 col-lg-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Select Book Category</label>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select text-center" id="category" onchange="load_brand();">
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
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Select Book Genre</label>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select text-center" id="genre" onchange="load_model();">
                                                <option value="0">Select Genre</option>

                                                <?php

                                                $genre_rs = Database::search("SELECT * FROM `genre`");
                                                $genre_num = $genre_rs->num_rows;

                                                for ($y = 0; $y < $genre_num; $y++) {

                                                    $genre_data = $genre_rs->fetch_assoc();

                                                ?>

                                                    <option value="<?php echo $genre_data["id"]; ?>"><?php echo $genre_data["name"]; ?></option>

                                                <?php

                                                }

                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Select Age Category</label>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select text-center" id="age">
                                                <option value="0">Select Age Category</option>

                                                <?php

                                                $age_category_rs = Database::search("SELECT * FROM `age_category`");
                                                $age_category_num = $age_category_rs->num_rows;

                                                for ($y = 0; $y < $age_category_num; $y++) {

                                                    $age_category_data = $age_category_rs->fetch_assoc();

                                                ?>

                                                    <option value="<?php echo $age_category_data["id"]; ?>"><?php echo $age_category_data["name"]; ?></option>

                                                <?php

                                                }

                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="border border-dark" style="border-width: 3px;" />
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Add Book Title</label>
                                        </div>
                                        <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                                            <input type="text" class="form-control" id="title" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="border border-dark" style="border-width: 3px;" />
                                </div>


                                <div class="col-12 col-lg-4 border-end border-dark">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Select Book Author</label>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select" id="aut">
                                                <option value="0">Select Author</option>


                                                <?php

                                                $author_rs = Database::search("SELECT * FROM `author`");
                                                $author_num = $author_rs->num_rows;

                                                for ($a = 0; $a < $author_num; $a++) {

                                                    $author_data = $author_rs->fetch_assoc();

                                                ?>

                                                    <option value="<?php echo $author_data["id"]; ?>"><?php echo $author_data["name"]; ?></option>

                                                <?php

                                                }

                                                ?>

                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="input-group mt-2 mb-2">
                                                <input type="text" class="form-control" placeholder="Add New Author" id="aut_in" />
                                                <button class="btn btn-outline-primary" type="button" id="button-addon2">+ Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Add Book Quantity</label>
                                        </div>
                                        <div class="col-12">
                                            <input type="number" class="form-control" value="0" min="0" id="qty" />
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-dark" style="border-width: 3px;" />
                        </div>

                        <div class="col-12">
                            <div class="row">

                                <div class="col-6 border-end border-dark">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Cost Per Item</label>
                                        </div>
                                        <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                                            <div class="input-group mb-2 mt-2">
                                                <span class="input-group-text">Rs.</span>
                                                <input type="text" class="form-control" id="cost" />
                                                <span class="input-group-text">.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold" style="font-size: 20px;">Approved Payment Methods</label>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="offset-1 offset-lg-2 col-2 pm pm1"></div>
                                                <div class="col-2 pm pm2"></div>
                                                <div class="col-2 pm pm3"></div>
                                                <div class="col-2 pm pm4"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-dark" style="border-width: 3px;" />
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="font-size: 20px;">Delivery Cost</label>
                                </div>
                                <div class="col-12 col-lg-6 border-end border-dark">
                                    <div class="row">
                                        <div class="col-12 offset-lg-1 col-lg-3">
                                            <label class="form-label">Delivery Cost Within Colombo</label>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="input-group mb-2 mt-2">
                                                <span class="input-group-text">Rs.</span>
                                                <input type="text" class="form-control" id="dwc" />
                                                <span class="input-group-text">.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-12 offset-lg-1 col-lg-3">
                                            <label class="form-label">Delivery Cost Out of Colombo</label>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="input-group mb-2 mt-2">
                                                <span class="input-group-text">Rs.</span>
                                                <input type="text" class="form-control" id="doc" />
                                                <span class="input-group-text">.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-dark" style="border-width: 3px;" />
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="font-size: 20px;">Book Summary</label>
                                </div>
                                <div class="col-12">
                                    <textarea cols="30" rows="15" class="form-control" id="desc"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-dark" style="border-width: 3px;" />
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="font-size: 20px;">Add Book Image</label>
                                </div>
                                <div class="offset-lg-3 col-12 col-lg-8 text-center">
                                    <div class="row gap-3">
                                        <div class="col-3 border border-primary rounded-3 mt-2 mb-2">
                                            <img src="resources/empty.svg" class="img-fluid" style="height: 250px; width: auto;" id="i0" />
                                        </div>
                                        <div class="col-3 border border-primary rounded-3 mt-2 mb-2">
                                            <img src="resources/empty.svg" class="img-fluid" style="height: 250px; width: auto;" id="i1" />
                                        </div>
                                        <div class="col-3 border border-primary rounded-3 mt-2 mb-2">
                                            <img src="resources/empty.svg" class="img-fluid" style="height: 250px; width: auto;" id="i2" />
                                        </div>
                                    </div>
                                </div>
                                <div class="offset-lg-3 col-12 col-lg-6 d-grid mt-3">
                                    <input type="file" class="d-none" id="imageUploader" multiple />
                                    <label class="col-12 btn btn-primary" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;"
                                        for="imageUploader" onclick="changeProductImage();">Upload Images</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-dark" style="border-width: 3px;" />
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-bold" style="font-size: 20px;">Notice...</label><br />
                                    <label class="form-label">We are takign 5% of the product price From every product as a servise charge.</label>
                                </div>

                                <div class="offset-lg-4 col-12 col-lg-4 d-grid mt-3 mb-3">
                                    <button class="btn btn-success" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;"
                                        onclick="addProduct();">Add Product</button>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

        </div>
    </div>

<?php

            } else {

                header("location:home.php");
            }

?>

<?php include "footer.php"; ?>

</div>
</div>

<script src="bootstrap.bundle.js"></script>
<script src="script.js"></script>

</body>

</html>