<?php
require('../model/database.php');
require('../model/category.php');
require('../model/category_db.php');
require('../model/product.php');
require('../model/product_db.php');

if (isset($_POST['action'])) {
    $action = $_POST['action'];
} else if (isset($_GET['action'])) {
    $action = $_GET['action'];
} else {
    $action = 'list_products';
}

if ($action == 'list_products') {
    // 1. Lấy category_id an toàn bằng filter_input
    $category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
    if ($category_id == NULL || $category_id == FALSE) {
        $category_id = 1;
    }

    // 2. Lấy danh sách danh mục và danh mục hiện tại
    $categories = CategoryDB::getCategories();
    $current_category = CategoryDB::getCategory($category_id);

    // 3. Phòng hờ nếu category_id không tồn tại trong database thì trỏ về danh mục đầu tiên
    if ($current_category == null && !empty($categories)) {
        $category_id = $categories[0]->getID();
        $current_category = CategoryDB::getCategory($category_id);
    }

    $products = ProductDB::getProductsByCategory($category_id);

    // 4. Hiển thị trang danh sách sản phẩm
    include('product_list.php');
} else if ($action == 'view_product') {
    $categories = CategoryDB::getCategories();

    $product_id = $_GET['product_id'];
    $product = ProductDB::getProduct($product_id);

    include('product_view.php');
}
?>