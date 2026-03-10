<?php
session_start();
require_once __DIR__ . "/../db/db_connect.php";

$reports = $pdo->query("
SELECT l.id,l.title,l.price,l.visibility,l.created_at
FROM listings l
ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<title>ตรวจประกาศ</title>

<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

:root{
--primary:#2C3E50;
--accent:#E67E22;
--light:#F4F6F7;
}

*{
box-sizing:border-box;
margin:0;
padding:0;
font-family:'Kanit',sans-serif;
}

body{
background:var(--light);
padding:40px;
}

/* header */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

h2{
color:var(--primary);
}

/* back button */

.back-btn{
background:var(--primary);
color:white;
padding:10px 16px;
border-radius:8px;
text-decoration:none;
}

.back-btn:hover{
opacity:0.9;
}

/* card */

.card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* table */

.table{
width:100%;
border-collapse:collapse;
}

.table th{
background:var(--primary);
color:white;
padding:12px;
text-align:left;
}

.table td{
padding:12px;
border-bottom:1px solid #eee;
}

.table tr:hover{
background:#f9f9f9;
}

/* badge */

.badge{
padding:5px 10px;
border-radius:6px;
font-size:13px;
font-weight:500;
}

.badge-public{
background:#eafaf1;
color:#27ae60;
}

.badge-hidden{
background:#fdecea;
color:#e74c3c;
}

/* buttons */

.btn{
padding:6px 12px;
border-radius:6px;
text-decoration:none;
color:white;
font-size:13px;
margin-right:5px;
}

.btn-hide{
background:#f39c12;
}

.btn-show{
background:#27ae60;
}

.btn-delete{
background:#e74c3c;
}

.btn:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="header">

<h2>ตรวจสอบประกาศสินค้า</h2>

<a href="index.php" class="back-btn">← กลับ Dashboard</a>

</div>

<div class="card">

<table class="table">

<tr>
<th>ID</th>
<th>สินค้า</th>
<th>ราคา</th>
<th>สถานะ</th>
<th>เวลาโพสต์</th>
<th>จัดการ</th>
</tr>

<?php foreach($reports as $r){ ?>

<tr>

<td><?= $r['id'] ?></td>

<td><?= htmlspecialchars($r['title']) ?></td>

<td>฿<?= number_format($r['price']) ?></td>

<td>

<?php if($r['visibility']=='public'){ ?>

<span class="badge badge-public">แสดงอยู่</span>

<?php }else{ ?>

<span class="badge badge-hidden">ถูกซ่อน</span>

<?php } ?>

</td>

<td><?= date("d/m/Y H:i", strtotime($r['created_at'])) ?></td>

<td>

<a class="btn btn-hide" href="hide.php?id=<?= $r['id'] ?>">ซ่อน</a>

<a class="btn btn-show" href="unhide.php?id=<?= $r['id'] ?>">แสดง</a>

<a class="btn btn-delete" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('ต้องการลบประกาศนี้?')">ลบ</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>