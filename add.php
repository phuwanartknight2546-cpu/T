<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = date("Y-m-d");
    $before = $_POST['before_clean'];
    $after = $_POST['after_clean'];

    // อัปโหลดรูป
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

    echo "<p>✅ บันทึกข้อมูลเรียบร้อยแล้ว!</p>";
    echo "<p><a href='index.php'>กลับหน้าแรก</a></p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เพิ่มข้อมูลการทำความสะอาด</title>
</head>
<body>
  <h2>➕ เพิ่มข้อมูลการทำความสะอาด</h2>
  <form method="post" enctype="multipart/form-data">
    <p>วันที่: <strong><?php echo date("Y-m-d"); ?></strong></p>
    
    <p>
      ก่อนทำ (ข้อความ):<br>
      <textarea name="before_clean" rows="3" cols="50"></textarea>
    </p>
    <p>
      ก่อนทำ (รูปภาพ):<br>
      <input type="file" name="before_image" accept="image/*">
    </p>

    <p>
      หลังทำ (ข้อความ):<br>
      <textarea name="after_clean" rows="3" cols="50"></textarea>
    </p>
    <p>
      หลังทำ (รูปภาพ):<br>
      <input type="file" name="after_image" accept="image/*">
    </p>

    <p><button type="submit">บันทึก</button></p>
  </form>
</body>
</html>
