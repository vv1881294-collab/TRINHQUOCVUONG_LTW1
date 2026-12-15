<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

if (!isset($_POST["id"]) || !is_numeric($_POST["id"]) || (int)$_POST["id"] <= 0) {
    $errorMessage = "ID sinh viên không hợp lệ!";
} else {
    $id = (int)$_POST["id"];
    $existingStudent = $studentDAO->getById($id);

    if ($existingStudent == null) {
        $errorMessage = "Sinh viên không tồn tại hoặc đã bị xóa!";
    } else {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errorMessage = "Xóa sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4">Xóa sinh viên</h2>
        <div class="alert alert-danger">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>