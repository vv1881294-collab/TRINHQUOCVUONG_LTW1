<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn An", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị Bích", "Nữ", 2004, 9.5, 9.0, 9.2),
    new Student("SV003", "Lê Văn Cường", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị Dung", "Nữ", 2006, 6.5, 7.0, 6.0),
    new Student("SV005", "Hoàng Minh Em", "Nam", 2004, 5.0, 5.5, 4.5),
    new Student("SV006", "Vũ Thu Giang", "Nữ", 2005, 8.0, 8.2, 8.1),
    new Student("SV007", "Đặng Quốc Huy", "Nam", 2003, 9.0, 8.8, 9.2),
    new Student("SV008", "Bùi Khánh Ly", "Nữ", 2006, 7.0, 6.5, 7.5),
    new Student("SV009", "Ngô Thành Nam", "Nam", 2005, 4.0, 5.0, 4.5),
    new Student("SV010", "Đỗ Phương Thảo", "Nữ", 2004, 8.8, 8.6, 8.7),
    new Student("SV011", "Trịnh Đức Vinh", "Nam", 2006, 6.0, 5.8, 6.2),
];
?>
<main class="container my-5">
    <section class="mb-4">
        <h2 class="h4 mb-3">Danh sách sinh viên</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0 bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th class="text-end">Điểm HTML</th>
                        <th class="text-end">Điểm CSS</th>
                        <th class="text-end">Điểm PHP</th>
                        <th class="text-end">Tổng điểm</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <?php $student->showInfo(); ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>