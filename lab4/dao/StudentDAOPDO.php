<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRowToStudent(array $row): Student
    {
        $code  = (string)($row["studentcode"] ?? $row["studentCode"] ?? "");
        $name  = (string)($row["fullname"] ?? $row["fullName"] ?? "");
        $phone = (string)($row["phone"] ?? "");
        $gender = (string)($row["gender"] ?? "");

        $student = new Student($code, $name, $phone, $gender);

        if (isset($row["id"])) {
            $student->id = (int)$row["id"];
        }
        if (isset($row["created_at"])) {
            $student->created_at = $row["created_at"];
            $student->createdAt  = $row["created_at"];
        }

        return $student;
    }

    private function getStudentCode(Student $student): string
    {
        return (string)($student->studentCode ?? $student->studentcode ?? "");
    }

    private function getFullName(Student $student): string
    {
        return (string)($student->fullName ?? $student->fullname ?? "");
    }

    private function getId(Student $student): int
    {
        return (int)($student->id ?? 0);
    }

    public function getAll(): array
    {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRowToStudent($row);
        }

        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE id = :id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRowToStudent($row);
    }

    public function search(string $keyword): array
    {
        $keyword = trim($keyword);
        if ($keyword === "") {
            return $this->getAll();
        }

        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":keyword" => "%" . $keyword . "%"]);

        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRowToStudent($row);
        }

        return $students;
    }

    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (:studentcode, :fullname, :phone, :gender)";
        $stmt = $this->conn->prepare($sql);

        $phone = trim((string)($student->phone ?? ""));
        $gender = trim((string)($student->gender ?? "Nam"));

        return $stmt->execute([
            ":studentcode" => trim($this->getStudentCode($student)),
            ":fullname"    => trim($this->getFullName($student)),
            ":phone"       => $phone !== "" ? $phone : null,
            ":gender"      => $gender !== "" ? $gender : "Nam"
        ]);
    }

    public function update(Student $student): bool
    {
        $id = $this->getId($student);
        if ($id <= 0) {
            return false;
        }

        $sql = "UPDATE students
                SET studentcode = :studentcode,
                    fullname    = :fullname,
                    phone       = :phone,
                    gender      = :gender
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        $phone = trim((string)($student->phone ?? ""));
        $gender = trim((string)($student->gender ?? "Nam"));

        return $stmt->execute([
            ":id"          => $id,
            ":studentcode" => trim($this->getStudentCode($student)),
            ":fullname"    => trim($this->getFullName($student)),
            ":phone"       => $phone !== "" ? $phone : null,
            ":gender"      => $gender !== "" ? $gender : "Nam"
        ]);
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }
}