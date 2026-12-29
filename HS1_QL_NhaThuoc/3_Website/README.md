# Website QL_NhaThuoc (PHP + MySQL)

Website quản lý nhà thuốc, viết bằng PHP thuần + MySQL (chạy bằng XAMPP). Đã kiểm thử với MariaDB 10.11 (tương thích MySQL).

## Cách nhanh nhất trên Mac
Bật MySQL trong XAMPP, rồi bấm đúp `chay_tren_mac.command` (lần đầu: chuột phải → Open). File tự nạp CSDL, mở website và in địa chỉ để mở trên iPhone cùng Wi-Fi. Lưu ý: nó xóa và tạo lại CSDL QL_NhaThuoc. Đã chạy được trên Mac (XAMPP) và xem được trên iPhone cùng Wi-Fi.

## Chạy trên máy (XAMPP, Windows/Mac)
1. Cài XAMPP, bật **Apache** và **MySQL** trong XAMPP Control Panel.
2. Mở http://localhost/phpmyadmin → tab **SQL** → dán và chạy lần lượt 3 file trong `../2_Database/`:
   `01_tao_bang.sql` → `02_du_lieu_mau.sql` (03 chỉ để xem các câu SQL mẫu, không bắt buộc).
3. Chép thư mục `public/` vào `C:\xampp\htdocs\nhathuoc` (Mac: `/Applications/XAMPP/htdocs/nhathuoc`).
4. Mở http://localhost/nhathuoc/ .

Nếu MySQL có mật khẩu root, sửa `public/config.php` (hoặc đặt biến môi trường `DB_USER`, `DB_PASS`).

Chạy nhanh không cần Apache (cần PHP): `cd public && php -S localhost:8080`

## Chức năng
| Trang | Làm được gì | Người phụ trách |
|---|---|---|
| Nhóm thuốc, Thuốc, Lô thuốc | Thêm / sửa / xóa, tìm theo tên, lọc theo hạn dùng, sắp xếp (bấm tiêu đề cột) | Hùng |
| Nhà cung cấp, Nhập hàng | Thêm/sửa/xóa NCC; lập phiếu nhập (cộng tồn kho, cộng công nợ); lọc theo ngày, sắp xếp theo ngày | Thi |
| Khách hàng, Nhân viên, Bán hàng | Thêm/sửa/xóa; lập hóa đơn (tự tính tổng, trừ tồn kho, chặn bán quá tồn) | Nguyên Anh |
| Báo cáo | Doanh thu theo ngày, tồn kho, lô sắp/đã hết hạn (FEFO), công nợ NCC, thuốc bán chạy | cả nhóm |

## Đã kiểm thử
Thêm, sửa, xóa; báo lỗi khi trùng mã hoặc xóa dữ liệu đang được dùng; bán hàng trừ tồn đúng; bán quá tồn bị từ chối và không lưu gì; nhập hàng cộng tồn và công nợ. Ảnh chụp trong thư mục `anh/`. Bảng 21 ca kiểm thử có kết quả thật: `../4_Bang_list_prompt_AI/BANG_KIEM_THU.md`.

## Cấu trúc
`public/config.php` kết nối + mô tả bảng · `lib.php` hàm chung · `list.php` thêm/sửa/xóa/tìm/sắp xếp cho 6 bảng · `giaodich.php` nhập/bán hàng · `baocao.php` · `style.css`

## Lưu ý
Đây là bài tập học tập: chưa có đăng nhập/phân quyền, dữ liệu mẫu là giả. Không đưa lên mạng công khai khi chưa thêm đăng nhập.
