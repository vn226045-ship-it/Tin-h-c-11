# Hướng dẫn chạy trên sqliteonline.com (dành cho người không rành kỹ thuật)

Trang web giáo viên dùng trên lớp: **https://sqliteonline.com**. Không cần cài gì, chỉ cần trình duyệt.

## Bước 1 — Tạo bảng và dữ liệu (làm 1 lần)
1. Mở https://sqliteonline.com . Bên trái, chọn **SQLite** (nếu chưa chọn).
2. Mở file `01_tao_bang_va_du_lieu_SQLite.sql` (bấm đúp, mở bằng TextEdit/Notepad). Bấm **Ctrl+A** (Mac: **Cmd+A**) để chọn hết, rồi **Ctrl+C** (Mac: **Cmd+C**) để chép.
3. Trở lại trang web, bấm vào ô soạn thảo, xóa dòng `SELECT * FROM demo;` có sẵn (Ctrl+A rồi Delete), rồi **dán** (Ctrl+V / Cmd+V).
4. Bấm nút **RUN** (hình tam giác xanh, góc trái trên). Bên trái sẽ hiện danh sách 11 bảng (NhomThuoc, Thuoc, LoThuoc…).
   - Chạy lại bao nhiêu lần cũng được: file tự xóa bảng cũ rồi tạo lại.

## Bước 2 — Chạy các câu SQL theo yêu cầu
1. Mở file `02_cau_SQL_SQLite.sql`.
2. Chép **từng câu một** (mỗi câu kết thúc bằng dấu `;`) vào ô soạn thảo, bấm **RUN**, kết quả hiện ở bảng bên dưới.
3. Các nhóm câu: 1) thêm/sửa/xóa · 2) tìm kiếm theo tên, ngày · 3) sắp xếp theo tên, ngày · 4) báo cáo · 5) và 6) ví dụ theo slide (SELECT, INNER JOIN, INSERT, UPDATE, DELETE).

## Khác nhau giữa SQLite (lớp) và MySQL (bài website)
| | SQLite (sqliteonline) | MySQL (XAMPP, website) |
|---|---|---|
| Tạo/chọn database | không cần, mỗi lần mở là một CSDL tạm | `CREATE DATABASE`, `USE` |
| `ALTER TABLE … ADD PRIMARY KEY` | **không hỗ trợ** — khai báo khóa ngay lúc `CREATE TABLE` | có |
| Ngày hiện tại + 90 ngày | `date('now','+90 day')` | `DATE_ADD(CURDATE(), INTERVAL 90 DAY)` |
| Khóa ngoại | phải bật bằng `PRAGMA foreign_keys = ON;` (đã có sẵn đầu file) | luôn bật |

## Lưu ý
- Dữ liệu trên sqliteonline chỉ là tạm thời; tải lại trang có thể mất. Muốn lưu: bấm nút tải xuống (mũi tên xuống) trên thanh công cụ, hoặc cứ giữ file `.sql`.
- Đã kiểm tra: cả 2 file chạy không lỗi bằng SQLite 3.55 trên máy kiểm thử (11 bảng, 19 câu truy vấn). Chưa thử trực tiếp trên trang sqliteonline.com vì môi trường kiểm thử không mở được trang đó.
