<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-5">
        <div class="d-flex justify-content-between mb-3">
            <h4>Danh sách sinh viên</h4>
            <a href="#" class="btn btn-primary">
                Thêm sinh viên
            </a>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th width="180">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $key => $student) {
                ?>
                    <tr>
                        <td><?= ($key + 1); ?></td>
                        <td><?= $student->studentCode; ?></td>
                        <td><?= $student->fullName; ?></td>
                        <td><?= $student->phone; ?></td>
                        <td><?= $student->gender; ?></td>
                        <td>
                            <a href="#" class="btn btn-info btn-sm">
                                Chi tiết
                            </a>
                            <a href="#" class="btn btn-warning btn-sm">
                                Sửa
                            </a>
                            <a href="#" class="btn btn-danger btn-sm">
                                Xóa
                            </a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </section>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>