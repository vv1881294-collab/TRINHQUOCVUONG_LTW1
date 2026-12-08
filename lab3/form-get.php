<?php
$fullname = '';
$ageInput = '';
$email = '';
$gender = '';
$mclass = '';
$errors = [];
$isSubmitted = ($_SERVER['REQUEST_METHOD'] === 'POST');
$validClasses = ['CNTT1', 'CNTT2', 'KTPM1', 'HTTT1'];
$validGenders = ['1' => 'Nam', '2' => 'Nữ', '3' => 'Khác'];
if ($isSubmitted) {
    $fullname = trim((string)($_POST['fullname'] ?? ''));
    $ageInput = trim((string)($_POST['age'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $gender = (string)($_POST['gender'] ?? '');
    $mclass = trim((string)($_POST['mclass'] ?? ''));
    if ($fullname === '' || mb_strlen($fullname, 'UTF-8') < 3) {
        $errors[] = 'Họ và tên không được để trống và phải có ít nhất 3 ký tự.';
    }
    $ageVal = filter_var($ageInput, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 18, 'max_range' => 60]
    ]);
    if ($ageVal === false) {
        $errors[] = 'Tuổi phải là số nguyên từ 18 đến 60.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không được để trống và phải đúng định dạng hợp lệ.';
    }
    if (!array_key_exists($gender, $validGenders)) {
        $errors[] = 'Vui lòng chọn giới tính hợp lệ.';
    }
    if ($mclass === '' || !in_array($mclass, $validClasses, true)) {
        $errors[] = 'Vui lòng chọn lớp hợp lệ.';
    }
}
require __DIR__ . "/includes/header.php";
?>

<main class="container my-4">
    <section class="lorem-box mb-4">
        <h2 class="mb-3">Form</h2>
        <form action="form-get.php" method="get" novalidate>
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                       value="<?php echo htmlspecialchars($fullname); ?>" required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age"
                       value="<?php echo htmlspecialchars($ageInput); ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach ($validClasses as $cls): ?>
                        <option value="<?php echo htmlspecialchars($cls); ?>"
                            <?php echo ($mclass === $cls) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cls); ?>
                        </option>
<?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3 mt-3">
                <label class="form-label d-block">Giới tính:</label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1"
                        <?php echo ($gender === '1') ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender2" name="gender" value="2"
                        <?php echo ($gender === '2') ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender3" name="gender" value="3"
                        <?php echo ($gender === '3') ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="gender3">Khác</label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <?php if ($isSubmitted): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger mt-3" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    Thông tin sinh viên hợp lệ
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 200px;">Họ và tên</th>
                                <td><?php echo htmlspecialchars($fullname); ?></td>
                            </tr>
                            <tr>
                                <th>Tuổi</th>
                                <td><?php echo (int)$ageVal; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo htmlspecialchars($email); ?></td>
                            </tr>
                            <tr>
                                <th>Giới tính</th>
                                <td><?php echo htmlspecialchars($validGenders[$gender]); ?></td>
                            </tr>
<tr>
                                <th>Lớp</th>
                                <td><?php echo htmlspecialchars($mclass); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>