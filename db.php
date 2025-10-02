<?php
// เชื่อมต่อฐานข้อมูล SQLite
$db = new PDO("sqlite:cleaning.db");

// สร้างตารางถ้ายังไม่มี (เพิ่มคอลัมน์เก็บไฟล์รูป)
$db->exec("CREATE TABLE IF NOT EXISTS cleaning_reports (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date TEXT,
    before_clean TEXT,
    after_clean TEXT,
    before_image TEXT,
    after_image TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
?>
