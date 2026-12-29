# Bảng kiểm thử website QL_NhaThuoc

Kiểm thử thật bằng cách chạy website (`php -S`) trên CSDL mẫu vừa tạo, gửi yêu cầu HTTP và đối chiếu cả trang web lẫn CSDL. **Kết quả: 21/21 ca đạt.**

| STT | Chức năng | Thao tác | Kết quả mong đợi | Kết quả thực tế | Đạt? |
|---|---|---|---|---|---|
| 1 | Xem danh sách thuốc | Mở list.php?t=Thuoc | Hiện đủ 3 thuốc mẫu | HTTP 200, thấy 3 thuốc mẫu | ✅ |
| 2 | Thêm thuốc | Gửi form thêm T04 Ibuprofen | Báo «Đã thêm mới.», CSDL có 4 thuốc | Thông báo: «Đã thêm mới.»; số thuốc trong CSDL = 4 | ✅ |
| 3 | Thêm trùng mã | Thêm lại mã T04 | Báo «Mã bị trùng.», không thêm | Thông báo: «Mã bị trùng.» | ✅ |
| 4 | Thêm với khóa ngoại sai | Thêm thuốc thuộc nhóm N99 (không tồn tại) | Báo lỗi khóa ngoại, không thêm | Thông báo: «Khóa ngoại không hợp lệ.» | ✅ |
| 5 | Sửa thuốc | Đổi giá T04 từ 2500 lên 2800 | Báo «Đã cập nhật.», giá = 2800 | Thông báo: «Đã cập nhật.»; GiaBan T04 = 2800 | ✅ |
| 6 | Tìm theo tên | Tìm «para» trong trang Thuốc | Chỉ hiện Paracetamol | Chỉ còn Paracetamol 500mg | ✅ |
| 7 | Sắp xếp theo giá | Sắp GiaBan giảm dần | 3000, 2800, 2000, 1500 | Thứ tự: Amoxicillin 3000 → Ibuprofen 2800 → Vitamin C 2000 → Paracetamol 1500 | ✅ |
| 8 | Sắp xếp theo tên | Sắp TenThuoc tăng dần | Theo thứ tự chữ cái | Thứ tự A→Z: Amoxicillin, Ibuprofen, Paracetamol, Vitamin C | ✅ |
| 9 | Xóa thuốc | Xóa T04 | Báo «Đã xóa.», dòng biến mất | Thông báo: «Đã xóa.» | ✅ |
| 10 | Chặn xóa dữ liệu đang dùng | Xóa nhóm N01 (đang có thuốc thuộc nhóm) | Báo «Không xóa được…», nhóm còn nguyên | Thông báo: «Không xóa được: dữ liệu đang được dùng ở bảng khác.» | ✅ |
| 11 | Tìm theo ngày | Trang Bán hàng: lọc hóa đơn từ 21/11 đến 21/11/2026 | Chỉ hiện HD02 | Chỉ hiện HD02 (21/11/2026) | ✅ |
| 12 | Sắp xếp theo ngày | Trang Bán hàng: sắp hóa đơn theo ngày giảm dần | Ngày mới nhất lên đầu | HD02 (21/11) đứng trước HD01 (20/11) | ✅ |
| 13 | Bán hàng | Lập hóa đơn HD99: 5 viên lô L01 × 1500 | Lưu hóa đơn, tổng 7500, tồn L01 giảm còn 495 | «Đã lưu HD99, tổng 7.500 đ. Tồn kho đã cập nhật.»; tồn L01 = 495 (500−5); tổng tiền = 7500 | ✅ |
| 14 | Bán quá tồn | Bán 9999 viên lô L02 (chỉ còn 200) | Từ chối, không lưu gì (rollback) | «Lô L02 không đủ tồn kho.»; tồn L02 vẫn = 200, không có HD98 | ✅ |
| 15 | Nhập hàng | Phiếu nhập PN99: 100 viên L01 × 1000 từ C01 | Tồn L01 = 595, công nợ C01 = 100000 | «Đã lưu PN99, tổng 100.000 đ. Tồn kho đã cập nhật.»; tồn L01 = 595; công nợ C01 = 100000 | ✅ |
| 16 | Báo cáo | Mở baocao.php | Có doanh thu theo ngày, tồn kho, hạn dùng, công nợ | HTTP 200, có mục Doanh thu và Tồn kho | ✅ |
| 17 | Bảng không tồn tại | Mở list.php?t=KhongCo | Trả 404 | HTTP 404 | ✅ |
| 18 | Chống SQL injection | Tìm chuỗi ' OR 1=1 -- | Không lỗi, không trả toàn bộ bảng | HTTP 200, không lộ dữ liệu, CSDL còn nguyên (3 thuốc) | ✅ |
| 19 | Chống XSS | Nhập tên nhóm là <script>…</script> | Hiển thị dạng chữ (đã escape) | Chuỗi script được hiển thị dạng chữ, không chạy | ✅ |
| 20 | Trang chủ | Mở index.php | Mở được | HTTP 200 | ✅ |
| 21 | Tìm phiếu nhập theo ngày | Lọc phiếu nhập từ 10/11 đến 30/11/2026 | Chỉ hiện PN02 | Chỉ hiện PN02 (10/11/2026) | ✅ |

Ghi chú: dữ liệu thử (T04, HD99, PN99…) được tạo trong lúc kiểm thử trên CSDL tạm; không nằm trong file dữ liệu mẫu nộp bài.
