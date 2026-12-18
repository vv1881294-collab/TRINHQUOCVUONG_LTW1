<?php
session_start();
require_once __DIR__ . "/dao/StudentDAOPDO.php";

$keyword = isset($_GET["keyword"]) ? trim($_GET["keyword"]) : "";
$editId = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
$showAddForm = isset($_GET["action"]) && $_GET["action"] === "add";

$students = [];
$editingStudent = null;
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

function redirectIndex($type, $message, $keyword = "") {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    $query = $keyword !== "" ? "?keyword=" . urlencode($keyword) : "";
    header("Location: index.php" . $query);
    exit;
}

try {
    $studentDAO = new StudentDAOPDO();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";
        $currentKeyword = isset($_POST["current_keyword"]) ? trim($_POST["current_keyword"]) : "";

        if ($action === "create") {
            $studentCode = trim($_POST["studentcode"] ?? "");
            $fullName = trim($_POST["fullname"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $gender = trim($_POST["gender"] ?? "Nam");

            if ($studentCode === "" || $fullName === "") {
                redirectIndex("danger", "Vui lòng nhập đầy đủ Mã SV và Họ tên.", $currentKeyword);
            }

            $sv = new Student($studentCode, $fullName, $phone, $gender);
            if ($studentDAO->insert($sv)) {
                redirectIndex("success", "Thêm sinh viên thành công!", $currentKeyword);
            } else {
                redirectIndex("danger", "Không thể thêm sinh viên.", $currentKeyword);
            }
        } elseif ($action === "update") {
            $id = (int)($_POST["id"] ?? 0);
            $studentCode = trim($_POST["studentcode"] ?? "");
            $fullName = trim($_POST["fullname"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $gender = trim($_POST["gender"] ?? "Nam");

            if ($id <= 0 || $studentCode === "" || $fullName === "") {
                redirectIndex("danger", "Dữ liệu cập nhật không hợp lệ.", $currentKeyword);
            }

            $sv = new Student($studentCode, $fullName, $phone, $gender);
            $sv->id = $id;
            if ($studentDAO->update($sv)) {
                redirectIndex("success", "Cập nhật sinh viên thành công!", $currentKeyword);
            } else {
                redirectIndex("danger", "Không thể cập nhật sinh viên.", $currentKeyword);
            }
        } elseif ($action === "delete") {
            $id = (int)($_POST["id"] ?? 0);
            if ($id <= 0) {
                redirectIndex("danger", "ID sinh viên không hợp lệ.", $currentKeyword);
            }

            if ($studentDAO->delete($id)) {
                redirectIndex("success", "Xóa sinh viên thành công!", $currentKeyword);
            } else {
                redirectIndex("danger", "Không thể xóa sinh viên.", $currentKeyword);
            }
        }
    }

    if ($editId > 0) {
        $editingStudent = $studentDAO->getById($editId);
    }

    $students = ($keyword !== "")
        ? $studentDAO->search($keyword)
        : $studentDAO->getAll();
} catch (PDOException $e) {
    $flash = ["type" => "danger", "message" => "Lỗi CSDL (PDO): " . $e->getMessage()];
} catch (Throwable $e) {
    $flash = ["type" => "danger", "message" => "Lỗi hệ thống: " . $e->getMessage()];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
<div class="container py-4" style="max-width: 860px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-uppercase m-0">Danh sách sinh viên</h4>
        <a
            href="index.php?action=add<?= $keyword !== '' ? '&keyword=' . urlencode($keyword) : '' ?>"
            class="btn btn-success"
        >+ Thêm sinh viên</a>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash["type"], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash["message"], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($showAddForm || $editingStudent): ?>
        <?php
            $isEdit = (bool)$editingStudent;
            $editCode = $editingStudent ? ($editingStudent->studentCode ?? $editingStudent->studentcode ?? "") : "";
            $editName = $editingStudent ? ($editingStudent->fullName ?? $editingStudent->fullname ?? "") : "";
            $editPhone = $editingStudent ? ($editingStudent->phone ?? "") : "";
            $editGender = $editingStudent ? ($editingStudent->gender ?? "Nam") : "Nam";
        ?>
        <div class="card mb-4 border-secondary-subtle">
            <div class="card-header bg-light fw-semibold">
                <?= $isEdit ? "Sửa thông tin sinh viên" : "Thêm sinh viên mới" ?>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php" class="row g-3">
                    <input type="hidden" name="action" value="<?= $isEdit ? "update" : "create" ?>">
                    <input type="hidden" name="current_keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id" value="<?= (int)($editingStudent->id ?? 0) ?>">
                    <?php endif; ?>

                    <div class="col-md-3">
                        <label class="form-label">Mã SV</label>
                        <input
                            type="text"
                            name="studentcode"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars((string)$editCode, ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Họ tên</label>
                        <input
                            type="text"
                            name="fullname"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars((string)$editName, ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Điện thoại</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars((string)$editPhone, ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Giới tính</label>
                        <select name="gender" class="form-select">
                            <option value="Nam" <?= $editGender === "Nam" ? "selected" : "" ?>>Nam</option>
                            <option value="Nữ" <?= $editGender === "Nữ" ? "selected" : "" ?>>Nữ</option>
                            <option value="Khác" <?= $editGender === "Khác" ? "selected" : "" ?>>Khác</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?= $isEdit ? "Lưu thay đổi" : "Lưu sinh viên" ?>
                        </button>
                        <a
                            href="index.php<?= $keyword !== '' ? '?keyword=' . urlencode($keyword) : '' ?>"
                            class="btn btn-outline-secondary"
                        >Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <form method="GET" action="index.php" class="d-flex gap-2 mb-3">
        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Nhập họ tên cần tìm..."
            value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit" class="btn btn-primary px-3 text-nowrap">Tìm kiếm</button>
    </form>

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
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $sv): ?>
                        <?php
                            $code = $sv->studentCode ?? $sv->studentcode ?? "";
                            $name = $sv->fullName ?? $sv->fullname ?? "";
                            $svId = (int)($sv->id ?? 0);
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars((string)$code, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($sv->phone ?? ""), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($sv->gender ?? ""), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-end text-nowrap">
                                <a
                                    href="index.php?edit_id=<?= $svId ?><?= $keyword !== '' ? '&keyword=' . urlencode($keyword) : '' ?>"
                                    class="btn btn-warning btn-sm"
                                >Sửa</a>
                                <form
                                    method="POST"
                                    action="index.php"
                                    class="d-inline"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?');"
                                >
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $svId ?>">
                                    <input type="hidden" name="current_keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Không tìm thấy sinh viên phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>