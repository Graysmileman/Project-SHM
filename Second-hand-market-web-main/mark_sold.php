<?php
session_start();
require_once __DIR__ . '/db/db_connect.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$product_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user']['id'];

/* เช็คว่าเป็นเจ้าของสินค้า */
$stmt = $pdo->prepare("
SELECT id FROM listings 
WHERE id = ? AND user_id = ?
");

$stmt->execute([$product_id, $user_id]);

$product = $stmt->fetch();

if(!$product){
    echo "คุณไม่มีสิทธิ์แก้ไขสินค้านี้";
    exit;
}

/* เปลี่ยนสถานะเป็น sold */
$stmt = $pdo->prepare("
UPDATE listings
SET sell_status = 'sold'
WHERE id = ?
");

$stmt->execute([$product_id]);

header("Location: product_detail.php?id=".$product_id);
exit;