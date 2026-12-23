# PHARMACY OS

Hệ thống quản lý nhà thuốc (SaaS đa tổ chức, đa chi nhánh) cho Việt Nam: web, macOS, iPhone, iPad.
Thị trường đầu tiên: Việt Nam · Tiếng Việt · VND · múi giờ Asia/Ho_Chi_Minh.

**Trạng thái:** Phase 0 hoàn tất (khởi tạo). Xem `PROJECT_STATUS.md` và `ROADMAP.md`.

## Cấu trúc
- `apps/web` (Next.js), `apps/apple` (SwiftUI) · `services/api` (NestJS)
- `database/` migrations, seeds, schemas · `packages/shared-contracts`
- `infrastructure/` docker, scripts, monitoring · `tests/`
- `docs/` product, requirements, architecture, database, api, security, ui-ux, deployment, testing, academic, business
- `.claude/agents/` 8 agent chuyên biệt

## Lưu ý
Dự án độc lập, không dùng chung tài nguyên với dự án khác. Chưa có code ứng dụng, chưa có CSDL production, chưa triển khai gì.
