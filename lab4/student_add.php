<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = new Student(
        $_POST["studentCode"],
        $_POST["fullName"],
        $_POST["phone"],
        $_POST["gender"]
    );

    if ($studentDAO->insert($student)) {
        header("Location: student_index.php");
        exit;
    } else {
        $message = "Thêm sinh viên thất bại!";
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4">Thêm sinh viên</h2>

        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullName" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Nam" checked>
                    <label class="form-check-label">Nam</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Nữ">
                    <label class="form-check-label">Nữ</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>