<?php

require "connection.php";

$txt = $_POST["t"];
$select = $_POST["s"];

$query = "SELECT * FROM `product`";

if (!empty($txt) && $select == 0) {
    $query .= " WHERE `title` LIKE '%" . $txt . "%'";
} elseif (empty($txt) && $select != 0) {
    $query .= " WHERE `category_id`='" . $select . "'";
} elseif (!empty($txt) && $select != 0) {
    $query .= " WHERE `title` LIKE '%" . $txt . "%' AND `category_id`='" . $select . "'";
}

?>

<div class="row">
    <div class="col-12 col-lg-12">
        <div class="row justify-content-center">

            <?php

            $pageno = isset($_POST["page"]) && $_POST["page"] != "0" ? $_POST["page"] : 1;

            $product_rs = Database::search($query);
            $product_num = $product_rs->num_rows;

            $results_per_page = 8;
            $number_of_pages = ceil($product_num / $results_per_page);

            $page_results = ($pageno - 1) * $results_per_page;
            $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results);
            $selected_num = $selected_rs->num_rows;

            for ($x = 0; $x < $selected_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();
            ?>

                <div class="card mt-2 mb-2" style="width: 320px; height: 500px;">
                    <?php
                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $selected_data["id"] . "'");
                    $image_data = $image_rs->fetch_assoc();
                    ?>

                    <div class="card-img-wrapper mt-2 mb-2" style="position: relative;">
                        <img src="<?php echo $image_data["code"]; ?>" class="card-img" alt="Product Image" />
                        <div class="card-body">
                            <h1 class="card-title"><?php echo $selected_data["title"]; ?></h1>

                            <p class="card-info"><?php echo $selected_data["description"]; ?></p>

                            <?php if ($selected_data["qty"] > 0) { ?>
                                <div class="text-center">
                                    <span class="card-sub-title fw-bolder">Rs. <?php echo $selected_data["price"]; ?>.00</span><br />
                                    <span class="card-sub-title fw-bolder">Stock : </span>
                                    <span class="card-sub-title fw-bolder"><?php echo $selected_data["qty"]; ?></span><br /><br />
                                </div>
                                <button class="col-12 btn btn-danger" onclick="addToCart(<?php echo $selected_data['id']; ?>);">Add to Cart</button>
                            <?php } else { ?>
                                <span class="card-text text-danger fw-bold">Out of Stock</span><br />
                                <span class="card-text text-danger fw-bold">No Items Available</span><br /><br />
                                <button class="col-12 btn btn-success disabled">Buy Now</button>
                                <button class="col-12 btn btn-danger disabled">Add to Cart</button>
                            <?php } ?>

                            <?php
                            if (isset($_SESSION["u"])) {
                                $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id` = '" . $selected_data["id"] . "' AND `user_email` = '" . $_SESSION["u"]["email"] . "'");
                                $watchlist_num = $watchlist_rs->num_rows;
                                if ($watchlist_num == 1) {
                            ?>
                                    <button class="btn btn-primary mt-2" style=" height:35px; background-color: #F4D35E;  border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $selected_data["id"]; ?>);'>
                                        <i class="bi bi-heart-fill text-danger fs-5" id='heart<?php echo $selected_data["id"]; ?>'></i>
                                    </button>
                                <?php } else { ?>
                                    <button class="btn btn-primary mt-2" style=" height:35px; background-color: #F4D35E; border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $selected_data["id"]; ?>);'>
                                        <i class="bi bi-heart-fill text-dark fs-5" id='heart<?php echo $selected_data["id"]; ?>'></i>
                                    </button>
                                <?php } ?>
                            <?php } else { ?>
                                <button class="btn btn-primary mt-2" style="height:35px; background-color: #F4D35E; border-color: #F4D35E;" onclick="window.location = 'index.php';">
                                    <i class="bi bi-heart-fill text-dark fs-5"></i>
                                </button>
                            <?php } ?>

                            <a href='<?php echo "singleProductView.php?id=" . $selected_data["id"]; ?>' class="btn btn-primary mt-2" style=" height:35px; background-color: #0D3B66; border-color: #0D3B66;">Buy Now</a>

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
                                                echo ("#");
                                            } else { ?> onclick="basicSearch(<?php echo ($pageno - 1) ?>);" <?php } ?> aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php
                for ($x = 1; $x <= $number_of_pages; $x++) {
                    if ($x == $pageno) {
                ?>
                        <li class="page-item active">
                            <a class="page-link" onclick="basicSearch(<?php echo ($x) ?>);"><?php echo $x; ?></a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item">
                            <a class="page-link" onclick="basicSearch(<?php echo ($x) ?>);"><?php echo $x; ?></a>
                        </li>
                <?php
                    }
                }
                ?>
                <li class="page-item">
                    <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                                echo ("#");
                                            } else { ?> onclick="basicSearch(<?php echo ($pageno + 1) ?>);" <?php } ?> aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>