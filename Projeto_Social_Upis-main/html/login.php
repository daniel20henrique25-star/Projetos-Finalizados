<?php
session_start();
include '../php/conexao.php';

$cargo = $_SESSION['cargo_ong'] ?? null;
  
?>
<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" type="image/x-icon" href="../img/icon-site.ico"/>
    <link rel="stylesheet" href="../src/reset.css"/>
    <link rel="stylesheet" href="../src/base.css"/>
    <link rel="stylesheet" href="../src/login.css"/>
    <title>Projeto Social - Elo Solidário</title>

    <script>   
      document.addEventListener("DOMContentLoaded", () => {
        const form = document.getElementById("form");
        const senhaOriginal = document.getElementById("senha");
        const senhaHash = document.getElementById("senhaHash");

        form.addEventListener("submit", async (e) => {
          e.preventDefault();

          const senha = senhaOriginal.value;
          const encoder = new TextEncoder();
          const data = encoder.encode(senha);

          const hashBuffer = await crypto.subtle.digest("SHA-256", data);
          const hashArray = Array.from(new Uint8Array(hashBuffer));
          const hashHex = hashArray.map(b => b.toString(16).padStart(2, "0")).join("");

          senhaHash.value = hashHex;
          
          form.submit();

          senhaOriginal.value = "";
        });
      });
    </script>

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
          <button class="nav-button" id="btncontato">Contato</button>
          <button class="nav-button" id="btnservicos">Serviços</button>
          <button class="nav-button" id="btnformphp">Cadastro</button>
          <?php if ($cargo === 'adm' || $cargo === 'ongadm'): ?>
          <button class="nav-button" id="btnedit">Editar</button>
          <?php endif; ?>
          <?php if ($cargo === 'adm' || $cargo === 'ongadm' || $cargo === 'ONG'): ?>
          <button class="nav-button" id="btnlogout">Logout</button>
          <?php endif; ?>
          <button class="nav-button" id="btnpessoa" hidden>Pessoa</button>
          <button class="nav-button" id="btnong" hidden>Ong</button>
        </div>
      </nav>
    </header>

    <main>
      <!-- CARROSSEL -->
      <input type="radio" id="radio-1" name="carousel" hidden />
      <input type="radio" id="radio-2" name="carousel" hidden />
      <input type="radio" id="radio-3" name="carousel" hidden />
      <input type="radio" id="radio-4" name="carousel" hidden />

      <div class="main--container">

        <div class="main--voltar">
          <button class="btn_voltar" id="btnvoltar">Voltar</button>
        </div>

        <div class="form-ong">

        <?php
        if (isset($_GET['erro'])) {
          if ($_GET['erro'] === 'permissao') {
            echo '<div class="erro">Você não tem permissão para acessar aquela página.</div>';
          }   elseif ($_GET['erro'] === 'login') {
            echo '<div class="erro">Login ou senha inválidos.</div>';
          }
        }
        ?>



          <form action="../php/loginrequest.php" method="post" id="form">
            <h1>LOGIN ONG</h1>

            <div class="input">
              <label for="login">login:</label>
              <input type="text" name="LOGIN" id="login" required />
            </div>

            <div class="input">
              <label for="senha">senha:</label>
              <input type="password" name="SENHA" id="senha" required />
              <input type="hidden" name="senhaHASH" id="senhaHash"/>

            </div>

            <button type="submit">Enviar</button>
          </form>
        </div>

        <div class="main--login">
          <button class="btn_voltar button--login">Login</button>
        </div>

      </div>
    </main>


    <footer>
    </footer>

    <script src="../script.js"></script>
  </body>
</html>