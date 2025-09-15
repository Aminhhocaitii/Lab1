<!DOCTYPE html>
<html>
<head>
<title>ĐẾM SỐ LẦN XUẤT HIỆN VÀ TẠO MẢNG DUY NHẤT</title>
<meta charset="utf-8">
<style>
* {
    font-family: Tahoma;
}
table {
    width: 400px;
    margin: 100px auto;
}
table th {
    background: #66CCFF;
    padding: 10px;
    font-size: 18px;
}
input {
    width: 100%;
}
</style>
</head>
<body>
<?php
// Khai báo các biến
$mang_so = [];
$mang_duy_nhat = [];
$so_lan = [];
$chuoi = "";
$ket_qua_mang_duy_nhat = "";

// Hàm in mảng duy nhất
function mang_duy_nhat($mang_so) {
    if (!empty($mang_so)) {
        return implode(", ", $mang_so);
    }
    return "";
}

// Xử lý form khi được gửi
if (isset($_POST['nhap_mang']) && !empty($_POST['nhap_mang'])) {
    // Tách chuỗi thành mảng
    $mang_so = explode(",", $_POST['nhap_mang']);
    // Loại bỏ khoảng trắng và kiểm tra giá trị
    $mang_so = array_map('trim', $mang_so);
    // Đếm số lần xuất hiện
    $so_lan = array_count_values($mang_so);
    // Tạo mảng duy nhất
    $mang_duy_nhat = array_unique($mang_so);
    
    // Tạo chuỗi số lần xuất hiện
    $chuoi = "";
    foreach ($so_lan as $key => $value) {
        $chuoi .= $key . ":" . $value . " ";
    }
    $chuoi = trim($chuoi);
    
    // Tạo chuỗi mảng duy nhất
    $ket_qua_mang_duy_nhat = mang_duy_nhat($mang_duy_nhat);
}
?>
<form action="bai6,3.php" method="POST">
<table border="0">
<thead>
    <tr>
        <th colspan="2">ĐẾM SỐ LẦN XUẤT HIỆN VÀ TẠO MẢNG DUY NHẤT</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td>Mảng:</td>
        <td><input type="text" name="nhap_mang" value="<?php echo isset($_POST['nhap_mang']) ? htmlspecialchars($_POST['nhap_mang']) : ''; ?>"></td>
    </tr>
    <tr>
        <td>Số lần xuất hiện:</td>
        <td><input type="text" name="so_lan_xuat_hien" value="<?php echo isset($chuoi) ? htmlspecialchars($chuoi) : ''; ?>" disabled="disabled"></td>
    </tr>
    <tr>
        <td>Mảng duy nhất:</td>
        <td><input type="text" name="mang_duy_nhat" value="<?php echo isset($ket_qua_mang_duy_nhat) ? htmlspecialchars($ket_qua_mang_duy_nhat) : ''; ?>" disabled="disabled"></td>
    </tr>
    <tr>
        <td colspan="2"><input type="submit" value="Thực hiện"></td>
    </tr>
</tbody>
</table>
</form>
</body>
</html>