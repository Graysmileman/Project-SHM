<?php
session_start();
require_once __DIR__ . "/../db/db_connect.php";

/* เพิ่มหมวดหมู่ */

if(isset($_POST['name'])){

$name = $_POST['name'];

$stmt = $pdo->prepare("
INSERT INTO categories(name)
VALUES(?)
");

$stmt->execute([$name]);

header("Location: categories.php");
}

/* ดึงหมวดหมู่ */

$cats = $pdo->query("
SELECT * FROM categories
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<title>จัดการหมวดหมู่</title>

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
margin-bottom:20px;
}

h2{
color:var(--primary);
}

/* dashboard button */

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
margin-bottom:30px;
}

/* form */

input{
padding:10px;
width:250px;
border-radius:6px;
border:1px solid #ccc;
margin-right:10px;
}

button{
background:var(--accent);
border:none;
padding:10px 15px;
color:white;
border-radius:6px;
cursor:pointer;
}

button:hover{
opacity:0.9;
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

.table th{
background:var(--primary);
color:white;
padding:12px;
}

.table td{
padding:12px;
border-bottom:1px solid #eee;
}

.table tr:hover{
background:#f9f9f9;
}

</style>

</head>

<body>

<div class="header">

<h2>จัดการหมวดหมู่สินค้า</h2>

<a href="index.php" class="back-btn">← กลับ Dashboard</a>

</div>

<div class="card">

<form method="POST">

<input type="text" name="name" placeholder="ชื่อหมวดหมู่" required>

<button type="submit">เพิ่มหมวดหมู่</button>

</form>

</div>

<table class="table">

<tr>
<th>ID</th>
<th>ชื่อหมวดหมู่</th>
</tr>

<?php foreach($cats as $c){ ?>

<tr>

<td><?= $c['id'] ?></td>

<td><?= htmlspecialchars($c['name']) ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>