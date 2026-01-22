<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký nhận tài liệu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/register-style.css') ?>">

</head>
<body>

<div class="container">
    <h2>ĐĂNG KÝ NHẬN TÀI LIỆU</h2>
    <p style="font-size: 13px; color: #666; text-align: center;">Điền thông tin bên dưới để nhận tài liệu AI miễn phí.</p>
    
    <form action="<?php echo base_url('index.php/register/submit'); ?>" method="post">
        <label>Email *</label>
        <input type="email" name="email" placeholder="Ví dụ: nva@gmail.com" required>

        <label>Họ và tên *</label>
        <input type="text" name="fullname" placeholder="Nhập đầy đủ họ tên" required>

        <div style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Giới tính</label>
                <select name="gender">
                    <option value="Nam">Nam</option>
                    <option value="Nữ">Nữ</option>
                    <option value="Khác">Khác</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label>Ngày sinh</label>
                <input type="date" name="birthday" required>
            </div>
        </div>

        <label>Nghề nghiệp</label>
        <input type="text" name="occupation" placeholder="Ví dụ: Sinh viên, Kỹ sư...">

        <label>Địa chỉ</label>
        <textarea name="address" placeholder="Nhập địa chỉ của bạn"></textarea>

        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="lng" id="lng">
        <div id="status" class="location-status">Đang xác định vị trí... (Vui lòng Cho phép nếu trình duyệt hỏi)</div>

        <button type="submit">ĐĂNG KÝ NGAY</button>
        
        <a href="<?php echo base_url(); ?>" class="btn-back">QUAY LẠI TRANG CHỦ</a>
    </form>
</div>

<script>
    // Giữ nguyên phần script định vị cũ của Sương
    window.onload = function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            document.getElementById("status").innerHTML = "Trình duyệt của bạn không hỗ trợ định vị.";
        }
    };

    function showPosition(position) {
        document.getElementById("lat").value = position.coords.latitude;
        document.getElementById("lng").value = position.coords.longitude;
        document.getElementById("status").innerHTML = "✅ Đã lấy được vị trí của bạn.";
        document.getElementById("status").style.color = "green";
    }

    function showError(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED:
                document.getElementById("status").innerHTML = "❌ Bạn đã từ chối chia sẻ vị trí.";
                break;
            case error.POSITION_UNAVAILABLE:
                document.getElementById("status").innerHTML = "❌ Không thể xác định vị trí.";
                break;
            case error.TIMEOUT:
                document.getElementById("status").innerHTML = "❌ Hết thời gian yêu cầu lấy vị trí.";
                break;
            default:
                document.getElementById("status").innerHTML = "❌ Lỗi định vị không xác định.";
                break;
        }
        document.getElementById("status").style.color = "red";
    }
</script>

</body>
</html>