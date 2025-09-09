<?php
include '../includes/db.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
$stmt->execute([$id]);

header("Location: services_list.php");
