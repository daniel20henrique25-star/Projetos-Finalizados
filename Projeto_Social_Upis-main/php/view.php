<?php
include 'conexao.php';
session_start();

if (!isset($_SESSION['cargo_ong']) || ($_SESSION['cargo_ong'] !== 'adm' && $_SESSION['cargo_ong'] !== 'ongadm')) {
    header("Location: loginrequest.php?erro=permissao");
    exit();
}
?>
<?php
$sql = "SELECT P.ID_PS, V.NOME, S.SERVICO, O.ONG
        FROM PS P
        LEFT JOIN VULNERAVEL V ON V.ID_VULNERAVEL = P.ID_VULNERAVEL
        LEFT JOIN SERVICO S ON S.ID_SERVICO = P.ID_SERVICO
        LEFT JOIN ONGS O ON O.ID_ONG = P.ID_ONG";
$stmt = $conn->prepare($sql);
$stmt->execute();

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" type="image/x-icon" href="../img/icon-site.ico"/>
    <link rel="stylesheet" href="../src/reset.css"/>
    <link rel="stylesheet" href="../src/base.css"/>
    <link rel="stylesheet" href="../src/view.css"/>
    <title>Projeto Social - Elo Solidário</title>
  </head>

  <body>
    <header>
      <nav class="navbar">
        <div class="navbar--left">
          <a href="../html/main.php">
            <img src="../img/logo.png" alt="logo-site" class="logo" />
          </a>
        </div>

        <div class="navbar--right">
          <button class="nav-button" id="btncontatophp">Contato</button>
          <button class="nav-button" id="btnservicosphp">Serviços</button>
          <button class="nav-button" id="btnformphp">Cadastro</button>
          <button class="nav-button" id="btneditphp">Editar</button>
          <button class="nav-button" id="btnlogout">Logout</button>
          <button class="btn_voltar" id="btnvoltarphp" hidden>Voltar</button>
        </div>
      </nav>
    </header>

    <main>
      <div class="main--container">

        <table>
            <tr>
              <th>VULNAREAVEIS</th><th>VULNERABILIDADE</th><th>ONG</th>
              <?php if ($_SESSION['cargo_ong'] == 'adm'): ?>
              <th>CRUD</th>
              <?php endif; ?>
            </tr>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
              <tr>
              <td><?= htmlspecialchars($row['NOME']?? "") ?></td>
              <td><?= htmlspecialchars($row['SERVICO']?? "") ?></td>
              <td><?= htmlspecialchars($row['ONG']?? "")  ?></td>
              <?php if ($_SESSION['cargo_ong'] == 'adm'): ?>
              <td>
              <a href="editar.php?id=<?= $row['ID_PS'] ?>">Editar |</a>
              <a href="deletar.php?id=<?= $row['ID_PS'] ?>">Deletar</a>
              <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
        </table>

      </div>
    </main>

    <footer>
    </footer>

    <script src="../script_php.js"></script>
  </body>
</html>
