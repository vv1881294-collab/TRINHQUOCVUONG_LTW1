<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

$laptops = [
    ['id' => 'LT01', 'proname' => 'Dell Inspiron 15 3520', 'quantity' => 12, 'price' => 14500000],
    ['id' => 'LT02', 'proname' => 'Asus Vivobook 15 X1504', 'quantity' => 8, 'price' => 13200000],
    ['id' => 'LT03', 'proname' => 'HP Pavilion 15 eg2082TU', 'quantity' => 10, 'price' => 16800000],
    ['id' => 'LT04', 'proname' => 'Lenovo IdeaPad Slim 3', 'quantity' => 15, 'price' => 12900000],
    ['id' => 'LT05', 'proname' => 'Acer Aspire 5 A515', 'quantity' => 9, 'price' => 13900000],
    ['id' => 'LT06', 'proname' => 'MacBook Air M1 2020 8GB/256GB', 'quantity' => 6, 'price' => 18500000],
    ['id' => 'LT07', 'proname' => 'MSI Modern 14 C13M', 'quantity' => 11, 'price' => 14200000],
    ['id' => 'LT08', 'proname' => 'Dell Vostro 3530 i5', 'quantity' => 7, 'price' => 15900000],
    ['id' => 'LT09', 'proname' => 'Asus TUF Gaming F15', 'quantity' => 5, 'price' => 19900000],
    ['id' => 'LT10', 'proname' => 'Lenovo ThinkPad E14 Gen 5', 'quantity' => 4, 'price' => 21500000],
];

$accessories = [
    ['id' => 'PK01', 'proname' => 'Chuột không dây Logitech M331', 'quantity' => 30, 'price' => 320000],
    ['id' => 'PK02', 'proname' => 'Bàn phím cơ DareU EK87', 'quantity' => 20, 'price' => 550000],
    ['id' => 'PK03', 'proname' => 'Tai nghe chụp tai Sony WH-CH520', 'quantity' => 15, 'price' => 1150000],
    ['id' => 'PK04', 'proname' => 'Đế tản nhiệt Laptop Cooler Master', 'quantity' => 18, 'price' => 420000],
    ['id' => 'PK05', 'proname' => 'Cáp chuyển đổi USB-C sang HDMI Ugreen', 'quantity' => 25, 'price' => 280000],
    ['id' => 'PK06', 'proname' => 'Balo Laptop 15.6 inch Targus', 'quantity' => 14, 'price' => 650000],
    ['id' => 'PK07', 'proname' => 'Ổ cứng di động WD Elements 1TB', 'quantity' => 10, 'price' => 1490000],
    ['id' => 'PK08', 'proname' => 'USB Kingston DataTraveler 64GB', 'quantity' => 40, 'price' => 180000],
    ['id' => 'PK09', 'proname' => 'Lót chuột cỡ lớn Gaming RGB', 'quantity' => 22, 'price' => 150000],
    ['id' => 'PK10', 'proname' => 'Webcam Logitech C270 HD', 'quantity' => 12, 'price' => 590000],
];
?>

    <main class="container my-4">
        <section class="lorem-box mb-4">
            <h2 class="mb-3">Danh sách sản phẩm - Nhóm Laptop</h2>
            <?php showProductTable($laptops); ?>
        </section>

        <section class="lorem-box mb-4">
            <h2 class="mb-3">Danh sách sản phẩm - Nhóm Phụ kiện máy tính</h2>
            <?php showProductTable($accessories, 'VNĐ', 2); ?>
        </section>
    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>