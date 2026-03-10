<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db/db_connect.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT l.id, l.title, l.price, l.sell_status, l.created_at,
    (SELECT file_path FROM listing_images WHERE listing_id = l.id AND is_primary = 1 LIMIT 1) AS image_path
    FROM listings l
    WHERE l.user_id = :uid
    ORDER BY l.created_at DESC
");

$stmt->execute(['uid'=>$user_id]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สินค้าของฉัน</title>

<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Kanit',sans-serif;
    background:#F4F6F7;
    margin:0;
}

/* header */

.header{
    background:#2C3E50;
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    margin:0;
}

.back-btn{
    background:#E67E22;
    color:white;
    padding:8px 15px;
    border-radius:20px;
}

/* grid */

.container{
    padding:40px;
}

.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

/* card */

.product-card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.product-card:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.product-img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.product-info{
    padding:18px;
}

.product-title{
    font-size:16px;
    font-weight:500;
    margin-bottom:8px;
}

.price{
    font-size:20px;
    font-weight:600;
    color:#2C3E50;
}

.meta{
    font-size:13px;
    color:#7f8c8d;
    margin-top:8px;
}

/* status */

.status{
    display:inline-block;
    padding:4px 10px;
    border-radius:12px;
    font-size:12px;
    margin-top:8px;
}

.status.available{
    background:#E8F8F5;
    color:#27AE60;
}

.status.sold{
    background:#FDEDEC;
    color:#E74C3C;
}

/* button */

.btn{
    display:block;
    margin-top:12px;
    text-align:center;
    background:#2C3E50;
    color:white;
    padding:8px;
    border-radius:6px;
    font-size:14px;
}

.btn:hover{
    background:#E67E22;
}

</style>
</head>

<body>

<div class="header">
<h2>📦 สินค้าของฉัน</h2>
<a href="index.php" class="back-btn">← กลับหน้าหลัก</a>
</div>

<div class="container">

<div class="product-grid">

<?php foreach($products as $p): ?>

<?php 
$img = $p['image_path'] ? url($p['image_path']) : 'https://via.placeholder.com/400x300';
?>

<div class="product-card">

<img src="<?= htmlspecialchars($img) ?>" class="product-img">

<div class="product-info">

<div class="product-title"><?= htmlspecialchars($p['title']) ?></div>

<div class="price">฿ <?= number_format($p['price']) ?></div>

<div class="meta">
<?= date('d/m/Y',strtotime($p['created_at'])) ?>
</div>

<?php if($p['sell_status']=='sold'): ?>
<span class="status sold">ขายแล้ว</span>
<?php else: ?>
<span class="status available">ยังขายอยู่</span>
<?php endif; ?>

<a href="product_detail.php?id=<?= $p['id'] ?>" class="btn">ดูรายละเอียด</a>

</div>
</div>

<?php endforeach; ?>

</div>
</div>

</body>
</html>