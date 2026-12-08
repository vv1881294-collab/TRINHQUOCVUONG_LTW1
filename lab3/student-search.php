<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn An", "Nam", 2005, 8.5, 9.0, 7.5, "CNTT1"),
    new Student("SV002", "Trần Thị Bích", "Nữ", 2004, 9.5, 9.0, 9.2, "CNTT1"),
    new Student("SV003", "Lê Văn Cường", "Nam", 2005, 7.5, 8.0, 8.5, "CNTT2"),
    new Student("SV004", "Phạm Thị Dung", "Nữ", 2006, 6.5, 7.0, 6.0, "KTPM1"),
    new Student("SV005", "Hoàng Minh Em", "Nam", 2004, 5.0, 5.5, 4.5, "CNTT2"),
    new Student("SV006", "Vũ Thu Giang", "Nữ", 2005, 8.0, 8.2, 8.1, "HTTT1"),
    new Student("SV007", "Đặng Quốc Huy", "Nam", 2003, 9.0, 8.8, 9.2, "CNTT1"),
    new Student("SV008", "Bùi Khánh Ly", "Nữ", 2006, 7.0, 6.5, 7.5, "KTPM1"),
    new Student("SV009", "Ngô Thành Nam", "Nam", 2005, 4.0, 5.0, 4.5, "HTTT1"),
    new Student("SV010", "Đỗ Phương Thảo", "Nữ", 2004, 8.8, 8.6, 8.7, "CNTT2"),
    new Student("SV011", "Trịnh Đức Vinh", "Nam", 2006, 6.0, 5.8, 6.2, "KTPM1"),
];

$validGenders = ["Nam", "Nữ", "Khác"];
$validClasses = ["CNTT1", "CNTT2", "KTPM1", "HTTT1"];

$fullname = trim((string)($_GET["fullname"] ?? ""));
$gender = trim((string)($_GET["gender"] ?? ""));
$classFilter = trim((string)($_GET["class"] ?? ""));

$errors = [];

if ($fullname !== "" && mb_strlen($fullname, "UTF-8") > 100) {
    $errors[] = "Họ và tên tìm kiếm không được vượt quá 100 ký tự.";
}

if ($gender !== "" && !in_array($gender, $validGenders, true)) {
    $errors[] = "Giới tính lựa chọn không hợp lệ.";
}

if ($classFilter !== "" && !in_array($classFilter, $validClasses, true)) {
    $errors[] = "Lớp lựa chọn không hợp lệ.";
}

$results = [];
if (count($errors) === 0) {
    foreach ($students as $st) {
        $matchName = true;
        $matchGender = true;
        $matchClass = true;

        if ($fullname !== "") {
            $matchName = mb_strpos(
                mb_strtolower($st->fullName, "UTF-8"),
                mb_strtolower($fullname, "UTF-8")
            ) !== false;
        }

        if ($gender !== "") {
            $matchGender = ($st->gender === $gender);
        }

        if ($classFilter !== "") {
            $matchClass = ($st->className === $classFilter);
        }

        if ($matchName && $matchGender && $matchClass) {
            $results[] = $st;
        }
    }
}
?>

<main class="container my-4">
    <section class="lorem-box mb-4">
        <h2 class="mb-3">Tìm kiếm sinh viên</h2>
        <form action="student-search.php" method="get" class="row g-3">
            <div class="col-md-5">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                       placeholder="Nhập họ tên..."
                       value="<?php echo htmlspecialchars($fullname); ?>">
            </div>

            <div class="col-md-3">
<label for="gender" class="form-label">Giới tính</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">-- Tất cả --</option>
                    <?php foreach ($validGenders as $g): ?>
                        <option value="<?php echo htmlspecialchars($g); ?>"
                            <?php echo ($gender === $g) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($g); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="class" class="form-label">Lớp</label>
                <select class="form-select" id="class" name="class">
                    <option value="">-- Tất cả --</option>
                    <?php foreach ($validClasses as $cls): ?>
                        <option value="<?php echo htmlspecialchars($cls); ?>"
                            <?php echo ($classFilter === $cls) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($cls); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-secondary">Xóa lọc</a>
            </div>
        </form>
    </section>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <section class="mb-4">
            <h3 class="h5 mb-3">
                Số lượng sinh viên tìm được: <strong><?php echo count($results); ?></strong>
            </h3>

            <?php if (count($results) === 0): ?>
                <div class="alert alert-warning" role="alert">
                    Không tìm thấy sinh viên phù hợp với điều kiện tìm kiếm.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0 bg-white">
                        <thead class="table-dark">
                            <tr>
                                <th>Mã SV</th>
                                <th>Họ và tên</th>
                                <th>Giới tính</th>
                                <th>Năm sinh</th>
                                <th>Tuổi</th>
                                <th>Lớp</th>
                                <th class="text-end">Điểm HTML</th>
                                <th class="text-end">Điểm CSS</th>
<th class="text-end">Điểm PHP</th>
                                <th class="text-end">Tổng điểm</th>
                                <th>Xếp loại</th>
                                <th>Học bổng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $student): ?>
                                <?php $student->showInfo(); ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
