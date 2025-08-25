<?php
include 'conexao.php';
session_start();
    if (!isset($_SESSION['cargo_ong']) || $_SESSION['cargo_ong'] !== 'adm') {
        header("Location: loginrequest.php?erro=permissao");
        exit();
}

// 2. Verifica se recebeu um ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID inválido.";
    exit();
}

$id = (int) $_GET['id'];


$sql = "SELECT P.ID_PS, V.ID_VULNERAVEL, V.NOME, S.ID_SERVICO, S.SERVICO, O.ID_ONG, O.ONG
        FROM PS P
        LEFT JOIN VULNERAVEL V ON V.ID_VULNERAVEL = P.ID_VULNERAVEL
        LEFT JOIN SERVICO S ON S.ID_SERVICO = P.ID_SERVICO
        LEFT JOIN ONGS O ON O.ID_ONG = P.ID_ONG
        WHERE P.ID_PS = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo "Registro não encontrado.";
    exit();
}
    function buscarOpcoes($conn, $tabela, $idColuna, $nomeColuna) {
        $sql = "SELECT $idColuna, $nomeColuna FROM $tabela";
        $stmt = $conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    $servicos = buscarOpcoes($conn, 'SERVICO', 'ID_SERVICO', 'SERVICO');
    $vulneraveis = buscarOpcoes($conn, 'VULNERAVEL', 'ID_VULNERAVEL', 'NOME');
    $ongs = buscarOpcoes($conn, 'ONGS', 'ID_ONG', 'ONG');
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $novoServico = $_POST['servico'] ?? null;
        $novoVulneravel = $_POST['vulneravel'] ?? null;
        $novaOng = $_POST['ong'] ?? null;
    
        $sqlUpdate = "UPDATE PS SET ID_SERVICO = ?, ID_VULNERAVEL = ?, ID_ONG = ? WHERE ID_PS = ?";
        $stmtUpdate = $conn->prepare($sqlUpdate);
    
        if ($stmtUpdate->execute([$novoServico, $novoVulneravel, $novaOng, $id])) {
            header("Location: view.php");
            exit();
        } else {
            echo "Erro ao atualizar.";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Registro</title>
  <link rel="stylesheet" href="../src/base.css">
  <link rel="stylesheet" href="../src/editar.css">
  <link rel="stylesheet" href="../src/reset.css">
  <script>
  </script>
</head>
<body>
<header>
      <nav class="navbar">
        <div class="navbar--left">
          <a href="./html/main.php">
            <img src="../img/logo.png" alt="logo-site" class="logo" />
          </a>
        </div>

        <div class="navbar--right">
        </div>
      </nav>
    </header>
<main>
  <div class="main--container">
  <h1>Editar Registro</h1>
  <form method="post">
    <label for="vulneravel">Pessoa:</label>
    <select name="vulneravel" id="vulneravel" required>
      <?php foreach ($vulneraveis as $v): ?>
        <option value="<?= $v['ID_VULNERAVEL'] ?>" <?= $v['ID_VULNERAVEL'] == $row['ID_VULNERAVEL'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($v['NOME']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <br><br>

    <label for="servico">Serviço:</label>
    <select name="servico" id="servico" required>
      <?php foreach ($servicos as $s): ?>
        <option value="<?= $s['ID_SERVICO'] ?>" <?= $s['ID_SERVICO'] == $row['ID_SERVICO'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['SERVICO']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <br><br>

    <label for="ong">ONG:</label>
    <select name="ong" id="ong" required>
      <?php foreach ($ongs as $o): ?>
        <option value="<?= $o['ID_ONG'] ?>" <?= $o['ID_ONG'] == $row['ID_ONG'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($o['ONG']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <br><br>

    <button class="edit--button" type="submit">Salvar</button>
 
  </form>
  </div>
</main>
    <footer>
    </footer>
</body>
</html>