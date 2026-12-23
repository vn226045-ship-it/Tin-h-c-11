# Kế hoạch Phase 1 (chờ chủ duyệt)

Mục tiêu: chốt yêu cầu, kiến trúc và ERD trước khi viết code.

1. **Yêu cầu** (`docs/requirements`): tổ chức/chi nhánh, người dùng & phân quyền, danh mục thuốc, tồn kho theo lô/hạn, mua hàng, bán hàng/POS, khách hàng & đơn thuốc, tài chính, báo cáo.
2. **Quy định Việt Nam** (`docs/business`): rà soát yêu cầu về kê đơn, thuốc kiểm soát, truy xuất, hóa đơn điện tử — ghi rõ chỗ cần chuyên gia pháp lý xác nhận.
3. **Kiến trúc** (`docs/architecture`): sơ đồ hệ thống, mô hình multi-tenant, xác thực/RBAC, quyết định công nghệ (ADR), kiểm tra tương thích phiên bản Node/NestJS/Next.js/Prisma.
4. **CSDL** (`docs/database`): ERD, từ điển dữ liệu, chuẩn hóa, chỉ mục, quy tắc toàn vẹn, FEFO.
5. **API** (`docs/api`): danh sách endpoint, quy ước, lỗi, phân trang.
6. **Bảo mật** (`docs/security`): mô hình mối đe dọa, cô lập tenant, nhật ký kiểm toán, quyền riêng tư.
7. **UI/UX** (`docs/ui-ux`): luồng POS, màn hình chính web/Apple.
8. **Học thuật** (`docs/academic`): ánh xạ yêu cầu đồ án (sơ đồ, CRUD, tìm kiếm, sắp xếp, báo cáo).
9. **Đồng thời**: hướng dẫn cài Docker Desktop (để chạy PostgreSQL/Redis), xử lý Xcode.

Đầu ra: bộ tài liệu trong `docs/`, ERD, danh sách quyết định cần chủ duyệt. Không viết code ứng dụng, không tạo CSDL production, không triển khai.
