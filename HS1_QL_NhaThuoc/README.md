# HS1 — Quản lý nhà thuốc (CSDL `QL_NhaThuoc`)

**Nhóm thực hiện**

| Thành viên | Phụ trách chính |
|---|---|
| Nguyễn Việt Hùng | Thiết kế CSDL, file SQL, tổng hợp tài liệu; yêu cầu SQL 1 (thêm/sửa/xóa) và 4 (báo cáo) |
| Nhữ Đình Thi | Website; yêu cầu SQL 2 (tìm kiếm theo tên, ngày) và 3 (sắp xếp theo tên, ngày) |
| Hồ Hữu Nguyên Anh | Bảng list prompt AI, kiểm thử, báo cáo |

Lớp: ……………… · Giáo viên: ……………… · Ngày nộp: ………………  *(điền trước khi nộp)*

## 1. Đề tài
Hệ thống quản lý một nhà thuốc: danh mục thuốc theo nhóm, quản lý **lô thuốc và hạn dùng** (lô hết hạn trước bán trước), nhập hàng từ nhà cung cấp (có công nợ), bán hàng lập hóa đơn (tự trừ tồn kho, chặn bán quá tồn), khách hàng, nhân viên và báo cáo thống kê. Dữ liệu mẫu là **dữ liệu giả**, không có thông tin cá nhân thật.

## 2. Nội dung bài nộp (theo bảng phấn: Folder HS1 gồm 4 mục)

| Mục | Thư mục | Có gì |
|---|---|---|
| 1) Bản thiết kế | `1_Ban_thiet_ke/` | Sơ đồ chuẩn (`so_do_chuan.png`), sơ đồ quan hệ giữa các bảng (`quan_he_giua_cac_bang.png`), **từ điển dữ liệu** (`TU_DIEN_DU_LIEU.md`: 11 bảng, từng trường, kiểu, khóa chính/ngoại), phân công nhóm (`PHAN_CONG.md`) |
| 2) Database | `2_Database/` | `01_tao_bang.sql` (CREATE DATABASE/TABLE, PRIMARY KEY, FOREIGN KEY, CHECK, ALTER TABLE), `02_du_lieu_mau.sql`, `03_yeu_cau_SQL.sql` (các câu SQL theo yêu cầu), **`KET_QUA_SQL.md` (kết quả chạy thật từng câu)**; thư mục `SQLite/` = **bản chạy trên sqliteonline.com** (trang giáo viên dùng trên lớp) kèm hướng dẫn từng bước |
| 3) Website | `3_Website/` | Website PHP + MySQL (`public/`), hướng dẫn chạy (`README.md`), ảnh chụp màn hình (`anh/`), file chạy nhanh trên Mac |
| 4) Bảng list prompt AI | `4_Bang_list_prompt_AI/` | `PROMPTS.md` (các prompt đã dùng), **`BANG_KIEM_THU.md` (21 ca kiểm thử website, kết quả thật)** |

## 3. Đối chiếu yêu cầu trên bảng phấn

| Yêu cầu | Ở đâu | Trạng thái |
|---|---|---|
| Thiết kế, vẽ sơ đồ; Table, Record | `1_Ban_thiet_ke/` | Đạt |
| Tạo Database: CREATE DATABASE, CREATE TABLE, ALTER TABLE ADD PRIMARY KEY, FOREIGN KEY, kiểu dữ liệu | `01_tao_bang.sql` | Đạt |
| SQL 1) Thêm, sửa, xóa — INSERT, UPDATE, DELETE | `03_yeu_cau_SQL.sql` (mục 1, 6) | Đạt |
| SQL 2) Tìm kiếm theo tên, theo ngày | mục 2 | Đạt |
| SQL 3) Sắp xếp theo tên, theo ngày — ORDER BY | mục 3 | Đạt |
| SQL 4) Báo cáo — tính được (thành tiền, tổng tiền) và thống kê (doanh thu theo ngày, tồn kho) | mục 4 | Đạt |
| SELECT … FROM … WHERE … ORDER BY … INNER JOIN (theo slide DML) | mục 5, 6 | Đạt |
| Tạo website | `3_Website/` | Đạt |
| Bảng list prompt, AI | `4_Bang_list_prompt_AI/` | Đạt |

## 4. Cách chạy nhanh
**Cách đơn giản nhất (như trên lớp):** vào https://sqliteonline.com → chọn SQLite → dán nội dung `2_Database/SQLite/01_tao_bang_va_du_lieu_SQLite.sql` → bấm RUN. Hướng dẫn chi tiết: `2_Database/SQLite/HUONG_DAN_SQLITEONLINE.md`.

Chạy với MySQL (cho website):
1. Bật **MySQL** (XAMPP). Nạp lần lượt `2_Database/01_tao_bang.sql` rồi `02_du_lieu_mau.sql` (phpMyAdmin → SQL, hoặc `mysql -uroot < file.sql`). Lưu ý file 01 **xóa và tạo lại** CSDL `QL_NhaThuoc`.
2. Website: trên Mac bấm đúp `3_Website/chay_tren_mac.command`; cách khác: `cd 3_Website/public && php -S localhost:8080`. Chi tiết trong `3_Website/README.md`.

## 5. Kết quả kiểm thử (đã chạy thật)
- 3 file SQL chạy không lỗi trên MariaDB 10.11 (tương thích MySQL); 11 bảng, dữ liệu mẫu đủ cho mọi câu truy vấn. Kết quả từng câu: `2_Database/KET_QUA_SQL.md`.
- Website: 21/21 ca đạt (thêm, sửa, xóa, tìm, sắp xếp, bán hàng, nhập hàng, bán quá tồn bị chặn, chống SQL injection, chống XSS). Chi tiết: `4_Bang_list_prompt_AI/BANG_KIEM_THU.md`.
- Website đã chạy trên Mac (XAMPP) và xem được trên iPhone cùng Wi-Fi.

## 6. Giới hạn
Bài tập học tập: website chưa có đăng nhập/phân quyền; dữ liệu mẫu là giả; không đưa lên mạng công khai.
