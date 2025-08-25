<?php
include 'conexao.php';
session_start();
    if (!isset($_SESSION['cargo_ong']) || $_SESSION['cargo_ong'] !== 'adm') {
        header("Location: loginrequest.php?erro=permissao");
    exit();
    }

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID inválido.";
    exit();
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM PS WHERE ID_PS = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

if ($stmt->execute()) {
    header('Location: view.php'); // redirecione para o painel principal
    exit();
} else {
    echo "Erro no banco de dados: " . $e->getMessage();
    exit();
}
?>