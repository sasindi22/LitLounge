<?php

require "connection.php";

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders | Admins | litlounge</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body class="background">

    <div class="container-fluid">
        <div class="row">

            <div class="col-12  text-center">
                <label class="title1">Orders</label>
            </div>

            <div class="col-12 mt-3 mb-3">
                <div class="row">
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <input type="text" class="form-control fs-5" id="searchtxt" placeholder="Search by Invoice ID :" onkeyup="searchInvoiceId();" />
                    </div>

                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <input type="date" class="form-control fs-5" id="from" placeholder="From :" />
                    </div>
                    <div class="col-12 col-lg-3 mt-3 mb-3">
                        <input type="date" class="form-control fs-5" id="to" placeholder="To :" />
                    </div>
                    <div class="col-12 col-lg-3 mt-3 mb-3 d-grid">
                        <button class="btn btn-primary fs-5 fw-bold" style=" height:40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;">Find</button>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">

                    <div class="col-1 text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                        <label class="form-label fs-5 fw-bold text-white"> ID</label>
                    </div>
                    <div class="col-3 text-center border-primary">
                        <label class="form-label fs-5 fw-bold text-black">Product</label>
                    </div>
                    <div class="col-3 text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                        <label class="form-label fs-5 fw-bold text-white">Buyer</label>
                    </div>
                    <div class="col-2  text-center">
                        <label class="form-label fs-5 fw-bold text-black">Amount</label>
                    </div>
                    <div class="col-1 text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                        <label class="form-label fs-5 fw-bold text-white">Quantity</label>
                    </div>
                    <div class="col-2"></div>

                </div>
            </div>

            <div class="col-12 mt-2" id="viewArea">
                <?php

                $query = "SELECT * FROM `invoice`";
                $pageno;

                if (isset($_GET["page"])) {
                    $pageno = $_GET["page"];
                } else {
                    $pageno = 1;
                }

                $invoice_rs = Database::search($query);
                $invoice_num = $invoice_rs->num_rows;

                $results_per_page = 20;
                $number_of_pages = ceil($invoice_num / $results_per_page);

                $page_results = ($pageno - 1) * $results_per_page;
                $selected_rs =  Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                $selected_num = $selected_rs->num_rows;

                for ($x = 0; $x < $selected_num; $x++) {
                    $selected_data = $selected_rs->fetch_assoc();

                ?>
                    <div class="row">

                        <div class="col-1 text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                            <label class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $selected_data["id"]; ?></label>
                        </div>
                        <?php
                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $selected_data["product_id"] . "'");
                        $product_data = $product_rs->fetch_assoc();
                        ?>
                        <div class="col-3  text-center">
                            <label class="form-label fs-5 fw-bold text-black mt-1 mb-1"><?php echo $product_data["title"]; ?></label>
                        </div>
                        <?php
                        $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $selected_data["user_email"] . "'");
                        $user_data = $user_rs->fetch_assoc();
                        ?>
                        <div class="col-3 text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                            <label class="form-label fs-5 fw-bold text-white mt-1 mb-1">
                                <?php echo $user_data["fname"] . " " . $user_data["lname"]; ?>
                            </label>
                        </div>
                        <div class="col-2 text-center">
                            <label class="form-label fs-5 fw-bold text-black mt-1 mb-1">Rs. <?php echo $selected_data["total"]; ?> .00</label>
                        </div>
                        <div class="col-1  text-center" style="background-color: #0D3B66; border-color: #0D3B66;">
                            <label class="form-label fs-5 fw-bold text-white mt-1 mb-1"><?php echo $selected_data["qty"]; ?></label>
                        </div>
                        <div class="col-2 d-grid">
                            <?php
                            if ($selected_data["status"] == 0) {
                            ?>
                                <button class="btn btn-success fw-bold mt-1 mb-1" onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');" id="btn<?php echo $selected_data["id"]; ?>">Confirm Order</button>
                            <?php
                            } else if ($selected_data["status"] == 1) {
                            ?>
                                <button class="btn btn-warning fw-bold mt-1 mb-1" onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');" id="btn<?php echo $selected_data["id"]; ?>">Packing</button>
                            <?php
                            } else if ($selected_data["status"] == 2) {
                            ?>
                                <button class="btn btn-info fw-bold mt-1 mb-1" onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');" id="btn<?php echo $selected_data["id"]; ?>">Dispatch</button>
                            <?php
                            } else if ($selected_data["status"] == 3) {
                            ?>
                                <button class="btn btn-primary fw-bold mt-1 mb-1" onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');" id="btn<?php echo $selected_data["id"]; ?>">Shipping</button>
                            <?php
                            } else if ($selected_data["status"] == 4) {
                            ?>
                                <button class="btn btn-danger fw-bold mt-1 mb-1 disabled" onclick="changeInvoiceStatus('<?php echo $selected_data['id']; ?>');" id="btn<?php echo $selected_data["id"]; ?>">Delivered</button>
                            <?php
                            }
                            ?>

                        </div>

                    </div>
                <?php

                }

                ?>
                <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3 mt-3">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination pagination-lg justify-content-center">
                            <li class="page-item">
                                <a class="page-link" href="
                                                <?php if ($pageno <= 1) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno - 1);
                                                } ?>
                                                " aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <?php

                            for ($x = 1; $x <= $number_of_pages; $x++) {
                                if ($x == $pageno) {
                            ?>
                                    <li class="page-item active">
                                        <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                    </li>
                                <?php
                                } else {
                                ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                    </li>
                            <?php
                                }
                            }

                            ?>

                            <li class="page-item">
                                <a class="page-link" href="
                                                <?php if ($pageno >= $number_of_pages) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno + 1);
                                                } ?>
                                                " aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>