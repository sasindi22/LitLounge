<?php

session_start();
require "connection.php";

$user = $_SESSION["u"];

$search = $_POST["s"];
$time = $_POST["t"];
$qty = $_POST["q"];

$query = "SELECT * FROM `product` WHERE `user_email`='" . $user["email"] . "'";

if (!empty($search)) {
    $query .= " AND `title` LIKE '%" . $search . "%'";
}

if ($time != "0") {
    if ($time == "1") {
        $query .= " ORDER BY `datetime_added` DESC";
    } elseif ($time == "2") {
        $query .= " ORDER BY `datetime_added` ASC";
    }
}

if ($time != "0" && $qty != "0") {
    if ($qty == "1") {
        $query .= ", `qty` DESC";
    } elseif ($qty == "2") {
        $query .= ", `qty` ASC";
    }
} elseif ($time == "0" && $qty != "0") {
    if ($qty == "1") {
        $query .= " ORDER BY `qty` DESC";
    } elseif ($qty == "2") {
        $query .= " ORDER BY `qty` ASC";
    }
}

?>

<div class="offset-1 col-10 text-center">
    <div class="row justify-content-center">

        <?php

        if (!empty($_POST["page"])) {
            $pageno = $_POST["page"];
        } else {
            $pageno = 1;
        }

        $product_rs = Database::search($query);
        $product_num = $product_rs->num_rows;

        $results_per_page = 6;
        $number_of_pages = ceil($product_num / $results_per_page);

        $page_results = ($pageno - 1) * $results_per_page;
        $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results);

        $selected_num = $selected_rs->num_rows;

        for ($x = 0; $x < $selected_num; $x++) {
            $selected_data = $selected_rs->fetch_assoc();
        ?>

            <div class="card mb-3 mt-3 col-12 col-lg-6">
                <div class="row">
                    <div class="col-md-4 mt-3 mb-3">
                        <?php
                        $product_img_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $selected_data["id"] . "'");
                        $product_img_data = $product_img_rs->fetch_assoc();
                        ?>
                        <img src="<?php echo $product_img_data["code"]; ?>" class="img-fluid rounded-start" style="height: 250px; width: auto;" />
                    </div>
                    <div class="col-md-8">
                        <div class="card mt-3 col-lg-12 text-center">
                            <h5 class="card-title fw-bold mt-3 mb-2"><?php echo $selected_data["title"]; ?></h5>
                            <span class="card-sub-title fw-bold mt-2">Rs. <?php echo $selected_data["price"]; ?> .00</span><br />
                            <span class="card-sub-title fw-bold mb-2"><?php echo $selected_data["qty"]; ?> Items left</span>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input g mt-2" style="margin: 0; color:#0D3B66;" type="checkbox" role="switch" id="fd<?php echo $selected_data["id"]; ?>" <?php if ($selected_data["status_id"] == 2) { ?>checked<?php } ?> onclick="changeStatus(<?php echo $selected_data['id']; ?>);" />
                                <label class="card-sub-title fw-bold fs-7" style="color: #0D3B66;" for="fd<?php echo $selected_data["id"]; ?>">
                                    <?php if ($selected_data["status_id"] == 2) { ?>
                                        Make Your Product Available
                                    <?php } else { ?>
                                        Make Your Product Unavailable
                                    <?php } ?>
                                </label>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="row justify-content-center">
                                        <div class="col-12 col-lg-11 d-grid">
                                            <button class="btn btn-success fw-bold mb-2" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;" onclick="sendId(<?php echo $selected_data['id']; ?>);">Update</button>
                                        </div>
                                        <div class="col-12 col-lg-11 d-grid">
                                            <button class="btn btn-success fw-bold mb-3" style="height: 40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;" onclick="deleteProduct(<?php echo $selected_data['id']; ?>);">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php
        }
        ?>

    </div>
</div>

<div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                                            echo "#";
                                        } else { ?> onclick="sort1('<?php echo ($pageno - 1); ?>');" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php
            for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) {
            ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="sort1('<?php echo $x; ?>');"><?php echo $x; ?></a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="page-item">
                        <a class="page-link" onclick="sort1('<?php echo $x; ?>');"><?php echo $x; ?></a>
                    </li>
            <?php
                }
            }
            ?>
            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                            echo "#";
                                        } else { ?> onclick="sort1('<?php echo ($pageno + 1); ?>');" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>