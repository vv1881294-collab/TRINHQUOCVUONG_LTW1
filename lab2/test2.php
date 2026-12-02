<?php
$menus = [
    "Trang chủ" => "#home",
    "Sản phẩm" => "#products",
    "Thương hiệu" => "#brands",
    "Báo giá" => "#contact"
];

$products = [
    ["name" => "Laptop Dell Inspiron", "price" => 15990000],
    ["name" => "Laptop HP Pavilion", "price" => 14500000],
    ["name" => "Laptop Asus Vivobook", "price" => 13990000],
    ["name" => "Laptop Lenovo IdeaPad", "price" => 12990000],
    ["name" => "iPhone 16", "price" => 21990000],
    ["name" => "Samsung Galaxy S25", "price" => 19990000],
    ["name" => "Tai nghe Bluetooth", "price" => 890000],
    ["name" => "Chuột Logitech", "price" => 450000]
];

$brands = [
    "Apple",
    "Samsung",
    "Dell",
    "HP",
    "Asus",
    "Lenovo"
];

$categories = [
    "Laptop",
    "Điện thoại",
    "Máy tính bảng",
    "Phụ kiện",
    "Thiết bị âm thanh"
];

$methods = [
    "Email",
    "Điện thoại",
    "Zalo"
];
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Thế Giới Di Động</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #e4e8ec;
        }

        
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            margin-left: 15px;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #a52626;
        }

        
        .banner {
            background: linear-gradient(135deg, #33e4b7, #487ef3);
            color: white;
            padding: 70px 0;
        }

        .banner h1 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .banner p {
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .banner-img {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 15px;
        }

        
        .section-title h2 {
            font-size: 32px;
            font-weight: bold;
            color: #e72727;
        }

        .section-title p {
            color: #f17e7e;
        }

        
        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(221, 115, 189, 0.15);
        }

        .product-img {
            height: 200px;
            object-fit: cover;
        }
.product-card .card-title {
            font-size: 18px;
            font-weight: bold;
            min-height: 45px;
        }

        .product-price {
            color: #dc35aa;
            font-size: 18px;
            font-weight: bold;
        }

        
        .brand-section {
            background-color: #7de6e6;
        }

        .brand-item {
            background: white;
            padding: 25px 10px;
            text-align: center;
            border-radius: 10px;
            transition: 0.3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .brand-item h5 {
            margin: 0;
            font-weight: bold;
            color: #ca2323;
        }

        .brand-item:hover {
            background-color: #aaeb85;
            transform: translateY(-7px);
        }

        .brand-item:hover h5 {
            color: white;
        }

        .form-card {
            border: none;
            border-radius: 12px;
        }

        .form-control,
        .form-select {
            padding: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #49d4b6;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.3);
        }

        
        .footer {
            background-color: #86f3f7;
            color: white;
        }

        .footer h4,
        .footer h5 {
            color: #b32d1b;
        }

        .footer p {
            color: #e62323;
            margin-bottom: 8px;
        }

        @media (max-width: 576px) {
            .banner {
                padding: 40px 0;
                text-align: center;
            }

            .banner h1 {
                font-size: 28px;
            }

            .banner p {
                font-size: 15px;
            }

            .banner-img {
                margin-top: 25px;
            }

            .section-title h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="#home">
            <span class="text-warning">★</span> Thế Giới Di Động
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <?php foreach ($menus as $name => $link): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= $link ?>">
                            <?= $name ?>
                        </a>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>
    </div>
</nav>

<section class="banner" id="home">
<div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <h1>Chào mừng đến với Thế giới di động</h1>

                <p>
                    Khám phá thế giới công nghệ hiện đại.
                    Chúng tôi cung cấp laptop, điện thoại và
                    phụ kiện chính hãng với giá cực ưu đãi!
                </p>

                <a href="#products" class="btn btn-warning btn-lg">
                    Khám phá sản phẩm
                </a>

            </div>

            <div class="col-md-6 text-center">

                <img src="images/banner.jpg"
                     class="banner-img"
                     alt="Banner cửa hàng">

            </div>

        </div>

    </div>

</section>

<section class="container py-5" id="products">

    <div class="section-title text-center mb-4">

        <h2>Sản phẩm nổi bật</h2>

        <p>
            Hiện có
            <strong><?= count($products) ?></strong>
             sản phẩm nổi bật nhất tại cửa hàng
        </p>

    </div>

    <div class="row g-4">

        <?php foreach ($products as $product): ?>

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card product-card h-100">

                    <img src="images/default-product.jpg"
                         class="card-img-top product-img"
                         alt="<?= $product['name'] ?>">

                    <div class="card-body text-center">

                        <h5 class="card-title">
                            <?= $product['name'] ?>
                        </h5>

                        <p class="product-price">
                            <?= number_format($product['price'], 0, ',', '.') ?>
                            VNĐ
                        </p>

                        <div class="d-flex justify-content-center gap-2">

                            <a href="#contact"
                               class="btn btn-outline-primary btn-sm">
                                Xem chi tiết
                            </a>

                            <a href="#contact"
                               class="btn btn-danger btn-sm">
                                Mua ngay
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<section class="brand-section py-5" id="brands">

    <div class="container">

        <div class="section-title text-center mb-5">

            <h2>Thương hiệu nổi bật</h2>

            <p>Đối tác công nghệ hàng đầu</p>

        </div>

        <div class="row g-4">

            <?php foreach ($brands as $brand): ?>

                <div class="col-6 col-md-4 col-lg-2">

                    <div class="brand-item">

                        <h5><?= $brand ?></h5>

                    </div>
</div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="container py-5" id="contact">

    <div class="section-title text-center mb-4">

        <h2>Đăng ký để được báo giá ngay hôm nay</h2>

        <p>
            Điền thông tin bên dưới để nhận tư vấn từ chúng tôi.
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow form-card">

                <div class="card-body p-4">

                    <form>

                        <div class="mb-3">

                            <label class="form-label">Họ và tên</label>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Nhập họ và tên">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Email</label>

                            <input type="email"
                                   class="form-control"
                                   placeholder="example@gmail.com">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Số điện thoại</label>

                            <input type="tel"
                                   class="form-control"
                                   placeholder="Nhập số điện thoại">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Danh mục sản phẩm quan tâm
                            </label>

                            <select class="form-select">

                                <option value="">
                                    -- Chọn danh mục --
                                </option>

                                <?php foreach ($categories as $category): ?>

                                    <option value="<?= $category ?>">
                                        <?= $category ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Hình thức nhận báo giá
                            </label>

                            <?php foreach ($methods as $method): ?>

                                <div class="form-check">

                                    <input class="form-check-input"
                                           type="radio"
                                           name="method"
                                           value="<?= $method ?>">

                                    <label class="form-check-label">
<?= $method ?>
                                    </label>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nội dung yêu cầu
                            </label>

                            <textarea class="form-control"
                                      rows="4"
                                      placeholder="Nhập nội dung yêu cầu..."></textarea>

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Gửi yêu cầu
                            </button>

                            <button type="reset" class="btn btn-secondary">
                                Làm mới
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

<footer class="footer py-4">

    <div class="container">

        <div class="row">

            <div class="col-md-4 mb-3">

                <h4>Thế Giới Di Động</h4>

                <p>
                    Cửa hàng chuyên cung cấp các sản phẩm
                    công nghệ chính hãng, chất lượng cao.
                </p>

            </div>

            <div class="col-md-4 mb-3">

                <h5>Thông tin liên hệ</h5>

                <p>Địa chỉ: TP. Hồ Chí Minh</p>

                <p>Điện thoại:1234567890</p>

                <p>Email: thegioididong@gmail.com</p>

            </div>

            <div class="col-md-4 mb-3">

                <h5>Giờ hoạt động</h5>

                <p>Thứ 2 - Thứ 7</p>

                <p>7:30 - 20:00</p>

            </div>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>