<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | litlounge</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/logo.svg" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>

<body class="background">
    <div class="container-fluid">
        <div class="row">
            <?php

            require "connection.php";
            include "header.php";

            if (isset($_SESSION["u"])) {
                $umail = $_SESSION["u"]["email"];
                $oid = isset($_GET["id"]) ? $_GET["id"] : null;

                if ($oid) {
            ?>
                    <div class="col-12">
                        <hr />
                    </div>
                    <div class="col-12 btn-toolbar justify-content-end">
                        <button class="btn btn-dark me-2" onclick="printInvoice();"><i class="bi bi-printer-fill"></i> Print</button>
                        <button class="btn btn-danger me-2" onclick="create_pdf();"><i class="bi bi-filetype-pdf"></i> Export as PDF</button>
                    </div>
                    <div class="col-12">
                        <hr />
                    </div>
                    <div class="col-12" id="page">
                        <div class="row">

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 title1 text-end">
                                        <h2>litlounge</h2>
                                    </div>
                                    <div class="col-12 title2 text-end">
                                        <span>Maradana, Colombo 10, Sri Lanka</span><br />
                                        <span>+94 112 785694</span><br />
                                        <span>litloungebooks@gmail.com</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="border border-1 border-primary" />
                            </div>
                            <div class="col-12 mb-4">
                                <div class="row">
                                    <div class="col-6 title2">
                                        <h5 class="title1 fs-3 fw-bolder">INVOICE TO :</h5>
                                        <?php
                                        $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $umail . "'");
                                        $address_data = $address_rs->fetch_assoc();
                                        ?>
                                        <h2 class="title2 fs-3"><?php echo $_SESSION["u"]["fname"]; ?></h2>
                                        <span class="title2 fs-5"><?php echo $address_data["line1"] . " " . $address_data["line2"]; ?></span><br />
                                        <span class="title2 fs-5"><?php echo $umail ?></span>
                                    </div>
                                    <?php
                                    $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `order_id`='" . $oid . "'");
                                    $invoice_data = $invoice_rs->fetch_assoc();
                                    ?>
                                    <div class="col-6 text-end mt-4">
                                        <h1 class="title1 fs-3 fw-bolder">INVOICE 0<?php echo $invoice_data["id"]; ?></h1>
                                        <span class="title1 fs-3 fw-bolder">Date & Time of Invoice : </span><br />
                                        <span class="title2 fs-5"><?php echo $invoice_data["date"]; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <table class="table">
                                    <thead>
                                        <tr class="border border-2 title1 fs-3" style="border-color: #0D3B66;">
                                            <th>#</th>
                                            <th>Order ID & Product</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Quantity</th>
                                            <th class="text-end">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style="height: 72px;">
                                            <td class="title1 text-white fs-5" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">0<?php echo $invoice_data["id"]; ?></td>
                                            <td>
                                                <span class="fw-bold title1 fs-5 text-decoration-underline p-2"><?php echo $oid; ?></span><br />
                                                <?php
                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
                                                $product_data = $product_rs->fetch_assoc();
                                                ?>
                                                <span class="fw-bold title1 fs-5 p-2"><?php echo $product_data["title"]; ?></span>
                                            </td>
                                            <td class="title1 fs-5 text-center pt-4 text-white" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">Rs.<?php echo $product_data["price"]; ?>.00</td>
                                            <td class="title1 fs-5 text-center pt-4"><?php echo $invoice_data["qty"]; ?></td>
                                            <td class="title1 fs-5 text-center pt-4  text-white" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">Rs.<?php echo $invoice_data["total"]; ?>.00</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <?php
                                        $city_rs = Database::search("SELECT * FROM `city` WHERE `id`='" . $address_data["city_id"] . "'");
                                        $city_data = $city_rs->fetch_assoc();
                                        $delivery = ($city_data["district_id"] == 1) ? $product_data["delivery_fee_colombo"] : $product_data["delivery_fee_other"];
                                        $t = $invoice_data["total"];
                                        $g = $t - $delivery;
                                        ?>
                                        <tr>
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fs-5 title1 text-end fw-bold">SUBTOTAL</td>
                                            <td class="fs-6 title1 text-end">Rs.<?php echo $g; ?>.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fs-5 title1 text-end fw-bold border-primary">Delivery Fee</td>
                                            <td class="fs-6 title1 text-end border-primary">Rs.<?php echo $delivery; ?>.00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fs-6 title1 text-end border-primary ">GRAND TOTAL</td>
                                            <td class="fs-6 title1 text-end border-primary ">Rs.<?php echo $t; ?>.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="col-4 text-start" style="margin-top: -100px;">
                                <span class="title1 fs-1 fw-bold text-danger">Thank You !</span>
                            </div>
                            <div class="col-12 border-start border-5 border-primary mt-3 mb-3 rounded" style="background-color: #e7f2ff;">
                                <div class="row">
                                    <div class="col-12 mt-3 mb-3">
                                        <label class="title2 fw-bold fs-4">NOTICE : </label><br />
                                        <label class="form-label title2 fs-5">Purchased items can return before 7 days of Delivery...</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="border border-1 border-primary" />
                            </div>
                            <div class="col-12 text-center mb-3">
                                <label class="form-label fs-5 text-black-50 fw-bold">
                                    Invoice was created on a computer and is valid without the Signature and Seal.
                                </label>
                            </div>
                        </div>
                    </div>
            <?php
                } else {
                    echo "Order ID not provided";
                }
            } else {
                echo "User not logged in";
            }

            include "footer.php";
            ?>
        </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>