<?php
$conn = mysqli_connect("localhost", "root", "", "gisweb69");
mysqli_set_charset($conn,"utf8");
$sql = "SELECT * FROM yalatour  ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตารางแสดงข้อมูล</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>ตารางแสดงรายการท่องเที่ยวเชิงธรรมชาติ</h4>
            <a href="sample.php" class="btn btn-primary">+ ย้อนไปเพิ่มข้อมูลอีกครั้ง</a>
        </div>
        
        <div class="table-responsive bg-white p-3 shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ลำดับที่/รหัส</th>
                        <th>ชื่อสถานที่ท่องเที่ยว</th>
                        <th>สาระสังเขป</th>
                        <th>พิกัดภูมิศาสตร์</th>
                        <th>ประเภทสถานที่ท่องเที่ยว</th>
                        <th>ไฟล์เอกสาร</th>
                        <th>แก้ไข</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <?php if($row['photo']) { ?>
                                <img src="uploads/<?php echo $row['photo']; ?>" width="80" class="rounded">
                            <?php } ?>
                        </td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['descript']; ?></td>
                        <td><small><?php echo $row['latitude']; ?>,<br><?php echo $row['longitude']; ?></small></td>
                        <td>
                            <span class="badge bg-info text-dark"><?php echo $row['typeplace']; ?></span><br>
                            <small class="text-muted"><?php echo $row['ownplace']; ?></small>
                        </td>
                        <td>
                            <?php if($row['filepdf2']) { ?>
                                <a href="uploads/<?php echo $row['filepdf2']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary">เปิดเฟล์</a>
                            <?php } else { echo "-"; } ?>
                        </td>
                        <td>
                            <a href="Updatefeb68.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">แก้ไข/ปรับปรุงข้อมูล</a>
                        </td>
                        <td>
                            <a href="delete68.php?id=<?php echo $row['id']; ?>" 
                                class="btn btn-danger btn-sm" 
                                onclick="return confirm('ยืนยันการลบข้อมูล');"> ลบข้อมู </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>