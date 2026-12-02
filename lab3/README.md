
### 1. Mục đích và lợi ích của Function
- Gom nhóm code thực hiện một nhiệm vụ cụ thể thành khối độc lập.
- Tránh lặp code (DRY), dễ đọc, dễ bảo trì và tái sử dụng.
### 2. Các loại Function đã sử dụng
- Hàm có sẵn của PHP: `number_format()`, `htmlspecialchars()`, `isset()`, `empty()`.
- Hàm tự định nghĩa:
  - Có `return`: `formatPrice()`, `getTotalQuantity()`, `getTotalPrice()`.
  - Không có `return`: `showProductTable()`.

### 3. Phân biệt Parameter và Argument
- **Parameter (Tham số):** Biến khai báo khi định nghĩa hàm (vd: `$price`, `$currency`, `$decimals` trong `formatPrice($price, $currency = 'đ', $decimals = 0)`).
- **Argument (Đối số):** Giá trị truyền vào khi gọi hàm (vd: `$accessories`, `'VNĐ'`, `2` trong `showProductTable($accessories, 'VNĐ', 2)`).

### 4. Hàm sử dụng tham số mặc định
- `formatPrice($price, $currency = 'đ', $decimals = 0)`
- `showProductTable($products, $currency = 'đ', $decimals = 0)`

### 5. Phân biệt `return` và `echo`
- **`return`:** Trả giá trị về nơi gọi hàm để gán biến/tính toán tiếp và kết thúc hàm ngay tại đó.
- **`echo`:** In trực tiếp chuỗi/HTML ra màn hình, không trả giá trị để gán biến.

### 6. Lợi ích của việc tổ chức hàm dùng chung trong file riêng (`functions/common.php`)
- Tách logic xử lý khỏi giao diện (`index.php`), code gọn và dễ quản lý.
- Dễ nhúng (`require_once`) và tái sử dụng cho nhiều trang trong dự án.
