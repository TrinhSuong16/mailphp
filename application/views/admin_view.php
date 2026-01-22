<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống Quản trị ALPHA</title>
    
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2022.3.1109/styles/kendo.common.min.css">
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2022.3.1109/styles/kendo.default-v2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-style.css') ?>"> <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <script src="https://kendo.cdn.telerik.com/2022.3.1109/js/kendo.all.min.js"></script>
    <script src="https://kendo.cdn.telerik.com/2022.3.1109/js/messages/kendo.messages.vi-VN.min.js"></script>
</head>
<body>
    <div class="header-area">
        <h2>DANH SÁCH ĐĂNG KÝ NHẬN TÀI LIỆU</h2>
        <div>
            <span style="margin-right: 15px; font-style: italic; color: #666;">Giờ hệ thống: <?= date('H:i d/m/Y') ?></span>
            <a href="<?= base_url('index.php/auth/logout') ?>" class="k-button k-button-md k-rounded-md k-button-solid k-button-solid-base">Đăng xuất</a>
        </div>
    </div>
    <div id="grid"></div>
    <script>
        // TRUYỀN DỮ LIỆU TỪ PHP SANG JS
        var GLOBAL_RESEND_URL = "<?= base_url('index.php/register/resend_handler/') ?>";
        var GLOBAL_API_URL = "<?= base_url('index.php/admin/api_get_data') ?>";
        var GLOBAL_ENQUEUE_URL = "<?= base_url('index.php/register/enqueue_job/') ?>";

        var DATA_FROM_PHP = [
            <?php foreach($customers as $c): ?>
            {
                ID: "<?= $c->id ?>",
                Email: "<?= $c->email ?>",
                Fullname: "<?= $c->fullname ?>",
                Gender: "<?= $c->gender ?>",
                Birthday: "<?= $c->birthday ?>",
                Occupation: "<?= $c->occupation ?>",
                Address: "<?= $c->address ?>",
                StatusVerified: "<?= $c->is_verified ? 'Đã xác minh' : 'Chưa xác minh' ?>",
                StatusRead: "<?= $c->is_email_opened ? 'Đã đọc' : 'Chưa đọc' ?>",
                StatusDownloaded: "<?= $c->is_downloaded ? 'Đã tải' : 'Chưa tải' ?>",
                ReadDate: "<?= $c->opened_at ? date('d/m/Y H:i', strtotime($c->opened_at)) : '-' ?>",
                DownloadDate: "<?= $c->downloaded_at ? date('d/m/Y H:i', strtotime($c->downloaded_at)) : '-' ?>",
                CreatedDate: "<?= date('d/m/Y H:i', strtotime($c->created_at)) ?>"
            },
            <?php endforeach; ?>
        ];

        var GRID_COLUMNS_CONFIG = [
            { field: "Fullname", title: "Họ tên", width: 160, locked: true, filterable: false , },
            { field: "Email", title: "Email", width: 180 ,filterable: false},
            { field: "Gender", title: "Giới tính", width: 90, filterable: false },
            { field: "Occupation", title: "Nghề nghiệp", width: 130, filterable: false },
            { 
                field: "StatusVerified", 
                title: "Xác minh", 
                width: 140,
                template: "<span class='status-badge #= StatusVerified == \"Đã xác minh\" ? \"yes\" : \"no\" #'>#= StatusVerified #</span>",
                filterable: { multi: true }
            },
            { 
                field: "StatusRead", 
                title: "Đọc Email", 
                width: 130,
                template: "<span class='status-badge #= StatusRead == \"Đã đọc\" ? \"yes\" : \"no\" #'>#= StatusRead #</span>",
                filterable: { multi: true }
            },
            { 
                field: "StatusDownloaded", 
                title: "Tải tài liệu", 
                width: 130,
                template: "<span class='status-badge #= StatusDownloaded == \"Đã tải\" ? \"yes\" : \"no\" #'>#= StatusDownloaded #</span>",
                filterable: { multi: true }
            },
            {
                title: "Thao tác",
                width: 160,
                template: function(dataItem) {
                    if (dataItem.StatusVerified === "Chưa xác minh" || dataItem.StatusRead === "Chưa đọc") {
                        return "<button class='k-button k-button-md k-rounded-md k-button-solid k-button-solid-warning' onclick='resendAction(\"" + dataItem.ID + "\", \"activation\")'>Gửi lại mail xác minh</button>";
                    } else if (dataItem.StatusVerified === "Đã xác minh" && dataItem.StatusDownloaded === "Chưa tải") {
                        return "<button class='k-button k-button-md k-rounded-md k-button-solid k-button-solid-info' onclick='resendAction(\"" + dataItem.ID + "\", \"download\")'>Gửi lại mail tải</button>";
                    } else if (dataItem.StatusVerified === "Đã xác minh" && dataItem.StatusDownloaded === "Đã tải") {
                        return "<button class='k-button k-button-md k-rounded-md k-button-solid k-button-solid-success' disabled style='opacity: 1; cursor: default;'><span class='k-icon k-i-check-outline'></span> Hoàn tất</button>";
                    }
                    return "";
                }
            },
            { field: "ReadDate", title: "Ngày đọc", width: 140, filterable: false },
            { field: "DownloadDate", title: "Ngày tải", width: 140, filterable: false},
            { field: "CreatedDate", title: "Ngày ĐK", width: 140, filterable: false },
            { field: "Birthday", title: "Ngày sinh", width: 110, hidden: true , filterable: false},
            { field: "Address", title: "Địa chỉ", width: 200, filterable: false }
        ];
        var GRID_COLUMNS_CONFIG = rawColumns.map(function(col) {
            return $.extend(true, {}, col, {
                attributes: { style: "text-align: center;" },
                headerAttributes: { style: "text-align: center;" }
            });
        });
    </script>

    <script src="<?= base_url('assets/js/adminViewModel.js') ?>"></script>
</body>
</html>