# Lab 4 - PHP & MySQL (MVC - DAO)

## 1. Phân biệt MySQL và phpMyAdmin
- MySQL: Hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) lưu trữ, quản lý và xử lý dữ liệu bằng ngôn ngữ SQL.
- phpMyAdmin: Công cụ giao diện web (viết bằng PHP) giúp quản trị và thao tác với MySQL trực quan (tạo DB, bảng, chạy SQL, import/export) mà không cần gõ lệnh trên terminal.

## 2. Phân biệt Database, Table, Record và Field
- Database: Cơ sở dữ liệu — nơi chứa tập hợp các bảng và đối tượng dữ liệu liên quan.
- Table: Bảng — cấu trúc lưu dữ liệu theo dạng hàng và cột (ví dụ: bảng `students`).
- Record: Bản ghi (một hàng trong bảng) — đại diện cho một đối tượng dữ liệu cụ thể (ví dụ: thông tin một sinh viên).
- Field: Trường (một cột trong bảng) — đại diện cho một thuộc tính của dữ liệu (ví dụ: `studentcode`, `fullname`, `phone`, `gender`).

## 3. Giải thích PRIMARY KEY, AUTO_INCREMENT và UNIQUE
- PRIMARY KEY: Khóa chính — định danh duy nhất cho mỗi bản ghi trong bảng, không chứa giá trị `NULL` và không trùng lặp.
- AUTO_INCREMENT: Tự động tăng — tự sinh số nguyên tăng dần cho cột (thường dùng cho `id`) mỗi khi thêm bản ghi mới.
- UNIQUE: Ràng buộc duy nhất — đảm bảo giá trị trong cột không bị trùng lặp giữa các bản ghi (có thể cho phép `NULL` tùy hệ quản trị/cấu hình).

## 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
- MySQLi Procedural: Viết theo phong cách hàm thủ tục, truyền biến kết nối `$conn` vào tham số đầu tiên của từng hàm (ví dụ: `mysqli_connect()`, `mysqli_query($conn, $sql)`).
- MySQLi Object-Oriented: Viết theo hướng đối tượng, thao tác thông qua phương thức của đối tượng `mysqli` và `mysqli_stmt` (ví dụ: `new mysqli(...)`, `$conn->prepare(...)`, `$stmt->execute()`).

## 5. Phân biệt `fetch_assoc()` và `fetch_all()`
- `fetch_assoc()`: Lấy từng bản ghi (một dòng) dưới dạng mảng kết hợp (associative array) với key là tên cột; gọi tiếp sẽ lấy dòng kế tiếp, hết dữ liệu trả về `null`.
- `fetch_all()`: Lấy toàn bộ các dòng kết quả cùng lúc thành một mảng nhiều chiều (mặc định `MYSQLI_NUM`, có thể truyền `MYSQLI_ASSOC` để lấy mảng kết hợp).

## 6. Mục đích của Export và Import cơ sở dữ liệu
- Export: Xuất cơ sở dữ liệu (thường ra file `.sql`) để sao lưu (backup), chia sẻ hoặc chuyển dữ liệu sang môi trường khác.
- Import: Nhập dữ liệu từ file `.sql` vào cơ sở dữ liệu để khôi phục (restore) hoặc khởi tạo nhanh cấu trúc bảng và dữ liệu mẫu.