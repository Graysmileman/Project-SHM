<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../db/db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* KPI */
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$totalListings = $pdo->query("
SELECT COUNT(*) 
FROM listings 
WHERE visibility='public'
")->fetchColumn();

$soldListings = $pdo->query("
SELECT COUNT(*) 
FROM listings 
WHERE sell_status='sold'
")->fetchColumn();

/* latest listings (5 ล่าสุด) */
$latest = $pdo->query("
SELECT id,title,price,sell_status,created_at
FROM listings
ORDER BY created_at DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<title>Admin Dashboard</title>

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
display:flex;
}

/* sidebar */

.sidebar{
width:240px;
height:100vh;
background:var(--primary);
color:white;
padding:25px;
position:fixed;
}

.sidebar img{
height:40px;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:10px;
color:white;
text-decoration:none;
border-radius:8px;
margin-bottom:8px;
}

.sidebar a:hover{
background:var(--accent);
}

/* main */

.main{
margin-left:240px;
padding:30px;
width:100%;
}

/* cards */

.cards{
display:flex;
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:25px;
border-radius:12px;
flex:1;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.card h6{
color:#777;
margin-bottom:10px;
}

.card h2{
color:var(--primary);
}

/* table */

.table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table th,
.table td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

.table th{
background:var(--primary);
color:white;
}

/* buttons */

.btn{
padding:6px 10px;
border:none;
border-radius:6px;
cursor:pointer;
color:white;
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

</style>

</head>

<body>

<!-- sidebar -->
<div class="sidebar">

<img src="<?= url('img/logo.png') ?>">

<a href="index.php">Dashboard</a>
<a href="categories.php">จัดการหมวดหมู่</a>
<a href="reports.php">ตรวจประกาศ</a>
<a href="../logout.php">ออกจากระบบ</a>

</div>


<!-- main -->
<div class="main">

<h2 style="margin-bottom:25px;">Admin Dashboard</h2>

<div class="cards">

<div class="card">
<h6>จำนวนผู้ใช้</h6>
<h2><?= $totalUsers ?></h2>
</div>

<div class="card">
<h6>จำนวนประกาศ</h6>
<h2><?= $totalListings ?></h2>
</div>

<div class="card">
<h6>ขายแล้ว</h6>
<h2><?= $soldListings ?></h2>
</div>

</div>


<h3 style="margin-bottom:10px;">ประกาศล่าสุด (5 รายการล่าสุด)</h3>

<table class="table">

<tr>
<th>ID</th>
<th>สินค้า</th>
<th>ราคา</th>
<th>สถานะ</th>
<th>เวลาโพสต์</th>
<th>จัดการ</th>
</tr>

<?php foreach($latest as $row){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['title']) ?></td>

<td>฿<?= number_format($row['price']) ?></td>

<td><?= $row['sell_status'] ?></td>

<td>
<?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
</td>

<td>

<a href="hide.php?id=<?= $row['id'] ?>">
<button class="btn btn-hide">ซ่อน</button>
</a>

<a href="unhide.php?id=<?= $row['id'] ?>">
<button class="btn btn-show">ยกเลิกซ่อน</button>
</a>

<a href="delete.php?id=<?= $row['id'] ?>">
<button class="btn btn-delete">ลบ</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>