<?php
$serverName = "DESKTOP-6QLOOKE";
$database = "ProjetoSocial";
$user = "sa";
$password = "projetosocialweb";

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$database", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // charset é automático com SQL Server (UTF-8 depende da versão)
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
    exit;
}
?>