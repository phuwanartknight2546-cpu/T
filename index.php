<?php
// -------- db.php ในตัว --------
$db = new PDO("sqlite:cleaning.db");
$db->exec("CREATE TABLE IF NOT EXISTS cleaning_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date TEXT,
    before_clean TEXT,
    after_clean TEXT,
    before_image TEXT,
    after_image TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// -------- บันทึกข้อมูล --------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == "save") {
    $date = date("Y-m-d");
    $before = $_POST['before_clean'];
    $after = $_POST['after_clean'];

    // จัดการอัปโหลดไฟล์
    $before_img = null;
    $after_img = null;

    if (!empty($_FILES['before_image']['name'])) {
        $before_img = "uploads/" . time() . "_before_" . basename($_FILES['before_image']['name']);
        move_uploaded_file($_FILES['before_image']['tmp_name'], $before_img);
    }
    if (!empty($_FILES['after_image']['name'])) {
        $after_img = "uploads/" . time() . "_after_" . basename($_FILES['after_image']['name']);
        move_uploaded_file($_FILES['after_image']['tmp_name'], $after_img);
    }

    // บันทึกลง DB
    $stmt = $db->prepare("INSERT INTO cleaning_reports 
        (date, before_clean, after_clean, before_image, after_image) 
        VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$date, $before, $after, $before_img, $after_img]);

    echo "<p style='color:green;'>✅ บันทึกข้อมูลเรียบร้อยแล้ว!</p>";
}

// -------- แสดงผล --------
$mode = isset($_GET['page']) ? $_GET['page'] : "home";
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ระบบรายงานการทำความสะอาดห้องน้ำ</title>
  <style>
    body { font-family: Tahoma, sans-serif; margin: 20px; }
    textarea { width: 100%; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    table, th, td { border: 1px solid #999; }
    th, td { padding: 8px; text-align: left; vertical-align: top; }
    img { max-width: 200px; margin-top: 5px; border: 1px solid #ccc; }
    a { text-decoration: none; }
  </style>
</head>
<body>
  <h1>🚻 ระบบรายงานการทำความสะอาดห้องน้ำ</h1>

  <?php if ($mode == "home"): ?>
      <ul>
        <li><a href="?page=add">➕ เพิ่มข้อมูลการทำความสะอาด</a></li>
        <li><a href="?page=report">📑 ดูรายงานย้อนหลัง</a></li>
      </ul>

  <?php elseif ($mode == "add"): ?>
      <h2>➕ เพิ่มข้อมูลการทำความสะอาด</h2>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save">
        <p>วันที่: <strong><?php echo date("Y-m-d"); ?></strong></p>

        <p>
          ก่อนทำ (ข้อความ):<br>
          <textarea name="before_clean" rows="3"></textarea>
        </p>
        <p>
          ก่อนทำ (รูปภาพ):<br>
          <input type="file" name="before_image" accept="image/*">
        </p>

        <p>
          หลังทำ (ข้อความ):<br>
          <textarea name="after_clean" rows="3"></textarea>
        </p>
        <p>
          หลังทำ (รูปภาพ):<br>
          <input type="file" name="after_image" accept="image/*">
        </p>

        <p><button type="submit">บันทึก</button></p>
      </form>
      <p><a href="index.php">🏠 กลับหน้าแรก</a></p>

  <?php elseif ($mode == "report"): ?>
      <h2>📑 รายงานการทำความสะอาดย้อนหลัง</h2>
      <table>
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
            echo "<td>".nl2br($row['before_clean']);
            if ($row['before_image']) {
                echo "<br><img src='".$row['before_image']."'>";
            }
            echo "</td>";

            // หลังทำ
            echo "<td>".nl2br($row['after_clean']);
            if ($row['after_image']) {
                echo "<br><img src='".$row['after_image']."'>";
            }
            echo "</td>";

            echo "<td>".$row['created_at']."</td>";
            echo "</tr>";
        }
        ?>
      </table>
      <p><a href="index.php">🏠 กลับหน้าแรก</a></p>
  <?php endif; ?>
</body>
</html>
