<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Danh sách sinh viên</h2>
            <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)) { ?>
                    <tr>
                        <td colspan="6" class="text-center">Chưa có dữ liệu sinh viên.</td>
                    </tr>
                <?php } else { ?>
                    <?php $stt = 1; ?>
                    <?php foreach ($students as $student) { ?>
                        <tr>
                            <td><?= $stt++ ?></td>
                            <td><?= htmlspecialchars($student->studentCode) ?></td>
                            <td><?= htmlspecialchars($student->fullName) ?></td>
                            <td><?= htmlspecialchars($student->phone ?? '') ?></td>
                            <td><?= htmlspecialchars($student->gender ?? '') ?></td>
                            <td>
                                <a href="student_detail.php?id=<?= (int)$student->id ?>" class="btn btn-info btn-sm text-white">Chi tiết</a>
                                <a href="student_edit.php?id=<?= (int)$student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <form action="student_delete.php" method="post" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên <?= htmlspecialchars(addslashes($student->fullName)) ?> không?');">
                                    <input type="hidden" name="id" value="<?= (int)$student->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </section>
</main>

<?php
require_once __DIR__ . "/includes/footer.php";
?>