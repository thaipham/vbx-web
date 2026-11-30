# VBX Website — Hướng dẫn cài đặt

Repo chứa theme và plugin WordPress (không phải full WordPress core).

## Cấu trúc

```
vbx-theme/     → copy vào wp-content/themes/
vbx-core/      → copy vào wp-content/plugins/
```

## Bước cài

1. Cài WordPress trên hosting (domain: `vbxtech.com.vn` / `vbxtech.vn`).
2. Copy `vbx-theme` và `vbx-core` vào đúng thư mục `wp-content`.
3. **Plugins → Activate** `VBX Core`.
4. **Appearance → Themes → Activate** `VBX Theme`.
5. **Settings → Permalinks → Post name → Save** (để rewrite `/du-an/`, `/san-pham/` hoạt động).

## Tạo trang & gán template

| Trang        | Slug         | Template          |
|--------------|--------------|-------------------|
| Trang chủ    | (static)     | — dùng Front Page |
| Giới thiệu   | `gioi-thieu` | **Giới thiệu**    |
| Giải pháp    | `giai-phap`  | **Giải pháp**     |
| Liên hệ      | `lien-he`    | **Liên hệ**       |
| Tin tức      | `tin-tuc`    | (trang trống)     |

**Settings → Reading**

- Homepage: trang tĩnh → chọn **Trang chủ** (page trống cũng được; theme dùng `front-page.php`).
- Posts page: **Tin tức**.

## Menu

**Appearance → Menus** tạo menu Primary:

1. Trang chủ  
2. Giới thiệu  
3. Sản phẩm (custom link → `/san-pham/`)  
   - VBX Dân Dụng → taxonomy `/dong-san-pham/dan-dung/`  
   - VBX Doanh Nghiệp → `/dong-san-pham/doanh-nghiep/`  
4. Giải pháp  
5. Dự án → `/du-an/`  
6. Tin tức  
7. Liên hệ  

Gán menu vào vị trí **Primary Menu** (và Footer nếu cần).

> Nếu chưa gán menu, theme có fallback menu sẵn.

## Nhập nội dung

- **Dự án:** Admin → Dự án (meta: khách hàng, địa điểm, quy mô).
- **Sản phẩm:** Admin → Sản phẩm + gán **Dòng sản phẩm** (`dan-dung` / `doanh-nghiep`).
- **Tin tức:** bài viết (Posts) thông thường.
- **Thông tin công ty:** Appearance → Customize → **Thông tin VBX**.
- **Logo:** Appearance → Customize → Site Identity.

## Lưu ý

- Logo theme lấy từ `vbx-theme/assets/brand/` (extract từ `VBX6.png`). Customizer → Site Identity vẫn ghi đè logo header nếu upload.
- Không commit mật khẩu domain/hosting vào repo.
- Form liên hệ gửi email qua `wp_mail` tới email trong Customizer.
