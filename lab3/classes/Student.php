<?php

class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    public function __construct
    (
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) 
    {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }
    public function getAge(): int
    {
        $currentYear = (int)date('Y');
        return max(0, $currentYear - $this->birthYear);
    }
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return 'Xuất sắc';
        } elseif ($avg >= 8.0) {
            return 'Giỏi';
        } elseif ($avg >= 6.5) {
            return 'Khá';
        } elseif ($avg >= 5.0) {
            return 'Trung bình';
        } else {
            return 'Yếu';
        }
    }
    public function getScholarship(): string
    {
        $hasScholarship = $this->getAverage() >= 8.0
            && $this->scoreHtml >= 6.5
            && $this->scoreCss >= 6.5
            && $this->scorePhp >= 6.5;

        return $hasScholarship ? 'Đạt học bổng' : 'Không đạt';
    }
    public function showInfo(): void
    {
        $id = htmlspecialchars($this->studentId);
        $name = htmlspecialchars($this->fullName);
        $gender = htmlspecialchars($this->gender);
        $birthYear = (int)$this->birthYear;
        $age = $this->getAge();
        $html = number_format($this->scoreHtml, 1);
        $css = number_format($this->scoreCss, 1);
        $php = number_format($this->scorePhp, 1);
        $total = number_format($this->getTotalScore(), 1);
        $rank = htmlspecialchars($this->getRank());
        $scholarship = htmlspecialchars($this->getScholarship());

        echo "<tr>";
        echo "<td>{$id}</td>";
        echo "<td>{$name}</td>";
        echo "<td>{$gender}</td>";
        echo "<td>{$birthYear}</td>";
        echo "<td>{$age}</td>";
        echo "<td class=\"text-end\">{$html}</td>";
        echo "<td class=\"text-end\">{$css}</td>";
        echo "<td class=\"text-end\">{$php}</td>";
        echo "<td class=\"text-end fw-bold\">{$total}</td>";
        echo "<td>{$rank}</td>";
        echo "<td>{$scholarship}</td>";
        echo "</tr>";
    }
}
