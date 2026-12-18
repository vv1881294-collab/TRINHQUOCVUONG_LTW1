<?php
$studentClassPath = __DIR__ . "/../models/Student.php";
if (file_exists($studentClassPath)) {
    require_once $studentClassPath;
} elseif (!class_exists("Student")) {
    class Student {
        public $id;
        public $studentCode;
        public $fullName;
        public $phone;
        public $gender;
        public $created_at;

        public function __construct($studentCode = "", $fullName = "", $phone = "", $gender = "") {
            $this->studentCode = $studentCode;
            $this->fullName = $fullName;
            $this->phone = $phone;
            $this->gender = $gender;
        }
    }
}

$host = "localhost";
$port = 3306;
$database = "trinhquocvuong_mydb1";
$username = "root";
$password = "";

$keyword = isset($_GET["keyword"]) ? trim($_GET["keyword"]) : "";
$students = [];
$errorMsg = "";

$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== "") {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    } else {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $sv = new Student(
            $row["studentcode"] ?? "",
            $row["fullname"] ?? "",
            $row["phone"] ?? "",
            $row["gender"] ?? ""
        );
        if (isset($row["id"])) {
            $sv->id = $row["id"];
        }
        if (isset($row["created_at"])) {
            $sv->created_at = $row["created_at"];
        }
        $students[] = $sv;
    }
} catch (PDOException $e) {
    $errorMsg = "Lỗi truy vấn/kết nối: " . $e->getMessage();
} catch (Throwable $e) {
    $errorMsg = "Lỗi xử lý đối tượng Student: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên - Tìm kiếm PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
<div class="container py-4" style="max-width: 820px;">
    <h4 class="fw-bold text-uppercase mb-3">Danh sách sinh viên</h4>

    <form method="GET" action="" class="d-flex gap-2 mb-3">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Nhập họ tên cần tìm..."
            value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit" class="btn btn-primary px-3 text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($errorMsg !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
    <?php else: ?>
        <p class="text-muted small mb-2">Tìm thấy <?= count($students) ?> sinh viên</p>

        <div class="table-responsive">
            <table class="table table-hover align-middle border-top">
                <thead class="table-light">
                    <tr>
                        <th>STT</th>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Điện thoại</th>
                        <th>Giới tính</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $index => $sv): ?>
                            <?php
                                $code = $sv->studentCode ?? $sv->studentcode ?? "";
                                $name = $sv->fullName ?? $sv->fullname ?? "";
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars((string)$code, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$name, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($sv->phone ?? ""), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($sv->gender ?? ""), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Không tìm thấy sinh viên phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>