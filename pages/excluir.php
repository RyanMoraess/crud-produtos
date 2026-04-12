<?php
require_once '../config/database.php';

$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE ID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header('Location: listar.php');
exit;
?>