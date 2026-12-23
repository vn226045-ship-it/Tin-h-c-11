# PROJECT STATUS

Cập nhật: 2026-12-23

| Phase | Nội dung | Trạng thái |
|---|---|---|
| 0 | Kiểm tra môi trường, khởi tạo dự án | ✅ Hoàn tất (chờ chủ duyệt Phase 1) |
| 1 | Yêu cầu, kiến trúc, ERD, tài liệu kỹ thuật | ⏳ Chờ duyệt |
| 2–9 | Xem ROADMAP.md | Chưa bắt đầu |

## Môi trường Mac (kiểm tra 2026-12-23)
macOS 26.7.3, Apple M5 Pro (arm64), RAM 24 GB, trống ~635 GB.
Có: Node v26.13.1, npm 11.20.0, Git 2.54, Swift 6.4.2, Xcode, Claude Code 2.1.335.
Thiếu: **Docker Desktop**, PostgreSQL (sẽ chạy qua Docker), Redis (qua Docker), Homebrew (không bắt buộc).
Cần lưu ý: `xcodebuild` báo lỗi khi chạy → có thể cần mở Xcode một lần để đồng ý giấy phép và cài thành phần.
Node v26 là bản rất mới: ở Phase 1 phải kiểm tra tương thích với NestJS/Next.js/Prisma, có thể cần dùng bản LTS.

## Việc còn lại
Xem `docs/PHASE1_PLAN.md`.
