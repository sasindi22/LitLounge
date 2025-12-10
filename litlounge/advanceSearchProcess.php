<?php
require "connection.php";

$txt = $_POST["t"];
$category = $_POST["c"];
$genre = $_POST["g"];
$age = $_POST["a"];
$author = $_POST["author"];
$price_from = $_POST["pf"];
$price_to = $_POST["pt"];
$sort = $_POST["s"];
$page = $_POST["page"] ?? 1;

$query = "SELECT * FROM `product` WHERE 1=1";

if (!empty($txt)) {
    $query .= " AND `title` LIKE '%" . $txt . "%'";
}

if ($category != 0) {
    $query .= " AND `category_id`='" . $category . "'";
}

if ($genre != 0) {
    $query .= " AND `genre_id`='" . $genre . "'";
}

if ($age != 0) {
    $query .= " AND `age_category_id`='" . $age . "'";
}

if ($author != 0) {
    $query .= " AND `author_id`='" . $author . "'";
}

if (!empty($price_from) && empty($price_to)) {
    $query .= " AND `price` >= '" . $price_from . "'";
} else if (empty($price_from) && !empty($price_to)) {
    $query .= " AND `price` <= '" . $price_to . "'";
} else if (!empty($price_from) && !empty($price_to)) {
    $query .= " AND `price` BETWEEN '" . $price_from . "' AND '" . $price_to . "'";
}

switch ($sort) {
    case 1:
        $query .= " ORDER BY `price` DESC";
        break;
    case 2:
        $query .= " ORDER BY `price` ASC";
        break;
    case 3:
        $query .= " ORDER BY `qty` DESC";
        break;
    case 4:
        $query .= " ORDER BY `qty` ASC";
        break;
}

$product_rs = Database::search($query);
$product_num = $product_rs->num_rows;

$results_per_page = 9;
$number_of_pages = ceil($product_num / $results_per_page);
$viewed_results_count = ($page - 1) * $results_per_page;

$query .= " LIMIT " . $results_per_page . " OFFSET " . $viewed_results_count;
$results_rs = Database::search($query);
$results_num = $results_rs->num_rows;

while ($results_data = $results_rs->fetch_assoc()) {
    $author_rs = Database::search("SELECT `name` FROM `author` WHERE `id`='" . $results_data["author_id"] . "'");
    $author_data = $author_rs->fetch_assoc();

    $genre_rs = Database::search("SELECT `name` FROM `genre` WHERE `id`='" . $results_data["genre_id"] . "'");
    $genre_data = $genre_rs->fetch_assoc();

    $age_category_rs = Database::search("SELECT `name` FROM `age_category` WHERE `id`='" . $results_data["age_category_id"] . "'");
    $age_category_data = $age_category_rs->fetch_assoc();
?>
    <div class="col-12 col-lg-6 mb-2">
        <div class="card mt-2 mb-2" style="width: 320px; height: 500px;">
            <?php
            $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $results_data["id"] . "'");
            $image_data = $image_rs->fetch_assoc();
            ?>
            <div class="card-img-wrapper mt-2 mb-2">
                <img src="<?php echo $image_data["code"]; ?>" class="card-img" alt="Product Image" />
                <div class="card-body">
                    <p class="card-title"><?php echo $results_data["title"]; ?></p>
                    <p class="card-sub-title">Author: <?php echo $author_data["name"]; ?></p>
                    <p class="card-sub-title"><?php echo $results_data["description"]; ?></p>
                    <p class="card-sub-title">Genre: <?php echo $genre_data["name"]; ?></p>
                    <p class="card-sub-title">Age Category: <?php echo $age_category_data["name"]; ?></p>

                    <?php if ($results_data["qty"] > 0) { ?>
                        <div class="text-center">
                            <span class="card-sub-title fw-bolder">Rs. <?php echo $results_data["price"]; ?>.00</span><br />
                            <span class="card-sub-title fw-bolder">Stock: <?php echo $results_data["qty"]; ?></span><br /><br />
                        </div>
                        <button class="col-12 btn btn-danger" onclick="addToCart(<?php echo $results_data['id']; ?>);">Add to Cart</button>
                    <?php } else { ?>
                        <span class="card-text text-danger fw-bold">Out of Stock</span><br />
                        <span class="card-text text-danger fw-bold">No Items Available</span><br /><br />
                        <button class="col-12 btn btn-success disabled">Buy Now</button>
                        <button class="col-12 btn btn-danger disabled">Add to Cart</button>
                    <?php } ?>

                    <?php
                    if (isset($_SESSION["u"])) {
                        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id` = '" . $results_data["id"] . "' AND `user_email` = '" . $_SESSION["u"]["email"] . "'");
                        $watchlist_num = $watchlist_rs->num_rows;
                        if ($watchlist_num == 1) {
                    ?>
                            <button class="btn btn-primary mt-2" style="height:35px; background-color: #F4D35E; border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $results_data["id"]; ?>);'>
                                <i class="bi bi-heart-fill text-danger fs-5" id='heart<?php echo $results_data["id"]; ?>'></i>
                            </button>
                        <?php } else { ?>
                            <button class="btn btn-primary mt-2" style="height:35px; background-color: #F4D35E; border-color: #F4D35E;" onclick='addToWatchlist(<?php echo $results_data["id"]; ?>);'>
                                <i class="bi bi-heart-fill text-dark fs-5" id='heart<?php echo $results_data["id"]; ?>'></i>
                            </button>
                        <?php } ?>
                    <?php } else { ?>
                        <button class="btn btn-primary mt-2" style="height:35px; background-color: #F4D35E; border-color: #F4D35E;" onclick="window.location = 'index.php';">
                            <i class="bi bi-heart-fill text-dark fs-5"></i>
                        </button>
                    <?php } ?>

                    <a href='<?php echo "singleProductView.php?id=" . $results_data["id"]; ?>' class="btn btn-primary mt-2" style="height:35px; background-color: #0D3B66; border-color: #0D3B66;">Buy Now</a>
                </div>
            </div>
        </div>
    </div>
<?php
}
?>

<div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($page <= 1) {
                                            echo ("#");
                                        } else { ?> onclick="advancedSearch(<?php echo ($page - 1) ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php
            for ($p = 1; $p <= $number_of_pages; $p++) {
                if ($p == $page) {
            ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="advancedSearch(<?php echo $p; ?>)"><?php echo $p; ?></a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="page-item">
                        <a class="page-link" onclick="advancedSearch(<?php echo $p; ?>)"><?php echo $p; ?></a>
                    </li>
            <?php
                }
            }
            ?>
            <li class="page-item">
                <a class="page-link" <?php if ($page >= $number_of_pages) {
                                            echo ("#");
                                        } else { ?> onclick="advancedSearch(<?php echo ($page + 1) ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>