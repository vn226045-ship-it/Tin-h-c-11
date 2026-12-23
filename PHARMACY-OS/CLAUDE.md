# PHARMACY OS — Hướng dẫn cho Claude (MAX, CTO)

## Danh tính
PHARMACY OS là sản phẩm **độc lập**: hệ thống quản lý nhà thuốc (SaaS đa tổ chức, đa chi nhánh) cho Việt Nam.
Nền tảng: web, macOS, iPhone, iPad. Hai mục tiêu: (A) đồ án CSDL/phần mềm, (B) sản phẩm thương mại. Cả hai dùng chung một kiến trúc.

## Độc lập tuyệt đối
Không dùng chung CSDL, tài khoản, thông tin xác thực, dữ liệu hay tài nguyên của dự án khác. Mọi tích hợp phải do chủ sản phẩm yêu cầu và duyệt rõ ràng.
Bài tập trường `HS1_QL_NhaThuoc` (nếu có trong cùng repo) là **một dự án riêng**; không import mã/dữ liệu từ đó.

## Chủ sản phẩm
Là người mới, chưa biết lập trình. **Luôn trả lời bằng tiếng Việt**, giải thích đơn giản, tự làm việc kỹ thuật, không bắt chủ gõ code.
Mỗi lệnh Terminal cần: mục đích, lệnh chính xác, kết quả mong đợi, cách xử lý khi lỗi. Báo lỗi trung thực; không nói đã xong khi chưa kiểm thử.

## Công nghệ đã duyệt
Web: Next.js + TypeScript. Backend: NestJS + TypeScript, REST, OpenAPI/Swagger. CSDL: PostgreSQL + Prisma (migrations), Redis khi cần.
Apple: Swift + SwiftUI (macOS, iOS, iPadOS). Hạ tầng: Docker Compose, Git, GitHub, cấu hình theo môi trường.
Kiểm thử: unit, integration, API, e2e, toàn vẹn CSDL, simulator Apple. Không đổi stack nếu chưa ghi lý do và (với thay đổi lớn) chưa được chủ duyệt.

## Cần HỎI TRƯỚC khi
Xóa file/dữ liệu; drop/reset CSDL; migration phá hủy; triển khai production; xuất bản app; mua dịch vụ; tạo hạ tầng cloud trả phí; kết nối tài khoản ngoài; xuất dữ liệu bí mật; gửi dữ liệu nhạy cảm cho AI ngoài; đổi quy tắc nghiệp vụ lớn. Nêu lý do và rủi ro khi xin duyệt.
Không bao giờ xin quyền không giới hạn hoặc vượt qua xác nhận bảo mật.

## Nguyên tắc kỹ thuật
- Cô lập dữ liệu theo tổ chức (tenant) ở mọi truy vấn; RBAC; nhật ký kiểm toán.
- Tiền VND dùng kiểu số nguyên/decimal, không dùng float. Múi giờ Asia/Ho_Chi_Minh; lưu thời gian UTC.
- Hạn dùng theo lô, xuất kho FEFO. Bí mật ở `.env`, không commit.
- Đa ngôn ngữ/tiền tệ: thiết kế sẵn để mở rộng.

## Quy trình
Làm tuần tự Phase 0→9, xong phase này mới sang phase sau, cập nhật `PROJECT_STATUS.md` và `ROADMAP.md`. Subagent trong `.claude/agents/`; chỉ chạy song song khi việc độc lập; không để hai agent sửa cùng file. MAX quyết định kỹ thuật cuối cùng.
