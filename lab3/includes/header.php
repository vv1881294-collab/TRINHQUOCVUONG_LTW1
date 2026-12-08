<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lập trình web 1 - PHP&amp;MySQL - Lab 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .lorem-box {
            background-color: #e9ecef;
            padding: 18px 20px;
            margin-bottom: 16px;
            border-radius: 4px;
        }
        .lorem-box h2 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .lorem-box p {
            font-size: 0.85rem;
            color: #495057;
            margin-bottom: 0;
        }
        .site-footer {
            background-color: #212529;
            color: #f8f9fa;
            font-size: 0.85rem;
        }
        .site-footer a {
            color: #adb5bd;
            text-decoration: none;
        }
        .site-footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
            <div class="container">
                <a class="navbar-brand fw-semibold fs-6" href="index.php">Lab 3 - LTW1</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navDemo">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navDemo">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 small">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index2.php">Danh sách SV</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="form-get.php">Form GET</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="student-search.php">Tìm kiếm SV</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search" action="student-search.php" method="get">
                        <input class="form-control form-control-sm me-2" type="search" name="fullname" placeholder="Tên sinh viên...">
                        <button class="btn btn-outline-success btn-sm" type="submit">Tìm</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>
