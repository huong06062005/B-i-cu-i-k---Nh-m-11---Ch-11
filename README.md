<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
  </a>
</p>

# 🌏 VIETTRAVEL - Hệ Thống Quản Lý Combo Du Lịch

Ứng dụng quản lý điều hành và đặt tour dịch vụ combo lữ hành trực tuyến, được xây dựng trên nền tảng framework **Laravel 12** tuân thủ mô hình kiến trúc đa tầng MVC.

---

## 📝 THÔNG TIN BÁO CÁO CỐI KỲ

* **Học phần:** Lập trình ứng dụng Web 2
* **Giảng viên hướng dẫn:** TS. Phạm Đức Bắc
* **Nhóm thực hiện:** Nhóm 11
* **Lớp:** N01 — Trường Đại học Phenikaa
* **Sinh viên thực hiện:**
  1. Nguyễn Trung Anh (MSV: 230155676)
  2. Vũ Thu Hương (MSV: 23015586)
  3. Đinh Thị Duyên (MSV: 23015)

📂 **Liên kết tài liệu:** [Xem Bản Mềm Báo Cáo Nhóm 11 Tại Đây](https://drive.google.com/file/d/1rfDSdACYFJ3d4fG70O0W96W3JywHwRlN/view?usp=drive_link)

---

## ✨ Các Phân Hệ & Tính Năng Đã Hoàn Thành

### 1. Phân hệ Khách hàng (Client Interface)
* **Xác thực:** Chức năng đăng ký tài khoản mới và đăng nhập bảo mật (Session Fixation Protection).
* **Tra cứu:** Bộ lọc tìm kiếm combo thông minh tích hợp đa tiêu chí (địa điểm, giá cả, loại dịch vụ).
* **Giao dịch:** Biểu mẫu đặt combo trực tuyến an toàn, tự động tính tổng chi phí (totalPrice) tại máy chủ để chống hacker can thiệp HTML đổi giá.
* **Thanh toán:** Tích hợp thành công cổng hiển thị mã **VietQR động** đối xứng trực tiếp với thông tin hóa đơn.
* **Cá nhân:** Trang quản lý hồ sơ cá nhân và theo dõi bảng lịch sử trạng thái đơn đặt (`pending`, `confirmed`, `cancelled`).

### 2. Phân hệ Quản trị viên (Admin Center)
* **Dashboard:** Bảng điều khiển trực quan cập nhật số liệu tổng doanh thu thực tế và tỉ lệ chuyển đổi đơn hàng qua thư viện **Chart.js** theo thời gian thực.
* **Quản lý dữ liệu (CRUD):** Công cụ quản lý tài khoản khách hàng, kho dịch vụ lẻ thành phần (lưu trú, xe di chuyển, vé tham quan) và danh mục các gói combo du lịch tổng.
* **Kiểm duyệt luồng:** Phê duyệt nhanh hoặc hủy đơn đặt của khách ngay trên danh sách thông qua cơ chế Flash Session thông báo trực quan.

### 3. Tối ưu kỹ thuật & Giao diện
* **Cơ sở dữ liệu:** Đồng bộ cấu trúc qua Migration, bẻ gãy quan hệ Nhiều - Nhiều ($N-N$) thông qua bảng trung gian `combo_service` giúp loại bỏ hoàn toàn dữ liệu rác.
* **Bảo mật:** Khóa lỗ hổng gán dữ liệu hàng loạt bằng cơ chế danh sách trắng `fillable` và chống tấn công giả mạo chéo qua Token `CSRF`.
* **Responsive Design:** Tối ưu hóa toàn bộ các class chia màn hình của framework **Tailwind CSS**, tự động thu gọn menu Header thành nút bấm Hamburger và co giãn bảng lịch sử thành dạng thẻ xếp chồng khi hiển thị trên các thiết bị di động.

---

## 📊 Thống Kê Hoạt Động Kho Lưu Trữ

<table align="center" style="margin: 0 auto; border-collapse: collapse; border: none;">
  <tr style="border: none;">
    <td align="center" style="border: none; padding: 10px; vertical-align: top;">
      <a href="https://github.com/anuraghazra/github-readme-stats">
        <img src="https://github-readme-stats.vercel.app/api?username=huong0606&show_icons=true&theme=tokyonight&locale=vi&hide_border=false" 
             alt="GitHub Stats của huong0606" 
             style="max-width: 100%; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);" />
      </a>
    </td>
    <td align="center" style="border: none; padding: 10px; vertical-align: top;">
      <a href="https://github.com/anuraghazra/github-readme-stats">
        <img src="https://github-readme-stats.vercel.app/api/top-langs/?username=huong0606&layout=compact&theme=tokyonight&locale=vi&hide_border=false" 
             alt="Top Ngôn ngữ của huong0606" 
             style="max-width: 100%; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);" />
      </a>
    </td>
  </tr>
</table>
