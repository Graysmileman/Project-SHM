<?php
session_start();
require_once __DIR__ . "/../db/db_connect.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
UPDATE listings 
SET visibility='hidden' 
WHERE id=?
");

$stmt->execute([$id]);

header("Location: index.php");
exit;