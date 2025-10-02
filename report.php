<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายงานการทำความสะอาดย้อนหลัง</title>
</head>
<body>
  <h2>📑 รายงานการทำความสะอาดย้อนหลัง</h2>
  <table border="1" cellpadding="8">
    <tr>
      <th>วันที่</th>
      <th>ก่อนทำ</th>
      <th>หลังทำ</th>
      <th>บันทึกเมื่อ</th>
    </tr>
    <?php
    $result = $db->query("SELECT * FROM cleaning_reports ORDER BY date DESC");
    foreach($result as $row){
        echo "<tr>";
        echo "<td>".$row['date']."</td>";

        // ก่อนทำ
        echo "<td>";
        echo nl2br($row['before_clean']);
        if ($row['before_image']) {
            echo "<br><img src='".$row['before_image']."' width='150'>";
        }
        echo "</td>";

        // หลังทำ
        echo "<td>";
        echo nl2br($row['after_clean']);
        if ($row['after_image']) {
            echo "<br><img src='".$row['after_image']."' width='150'>";
        }
        echo "</td>";

        echo "<td>".$row['created_at']."</td>";
        echo "</tr>";
    }
    ?>
  </table>

  <p><a href="index.php">🏠 กลับหน้าแรก</a></p>
</body>
</html>
