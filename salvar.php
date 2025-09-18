<?php
include 'conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>
