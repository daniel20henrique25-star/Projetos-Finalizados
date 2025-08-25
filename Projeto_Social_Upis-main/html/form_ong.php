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
    <link rel="stylesheet" href="../src/form_ong.css"/>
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


          senhaOriginal.value = "";

          form.submit();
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
          <form action="../php/gravarong.php" method="post" id="form">
            <h1>Quero Ajudar</h1>

            <div class="input">
              <label for="ONG">Nome ONG:</label>
              <input type="text" name="ONG" id="ONG" required />
            </div>

            <div class="input">
              <label for="RESPONSAVEL">Nome do Resposável:</label>
              <input type="text" name="RESPONSAVEL" id="RESPONSAVEL" required />
            </div>

            <div class="input">
              <label for="EMAIL_ONG">E-mail:</label>
              <input type="email" name="EMAIL_ONG" id="EMAIL_ONG" required />
            </div>

            <div class="input">
              <label for="TELEFONE_ONG">Telefone:</label>
              <input
                type="tel" name="TELEFONE_ONG" id="TELEFONE_ONG" required />
            </div>

            <div class="input">
              <label for="LOCAL">Local:</label>
              <input type="tel" name="LOCAL" id="LOCAL" required />
            </div>

            <div class="input">
              <label for="LOGIN">Usuario:</label>
              <input type="text" name="LOGIN" id="login" required />
            </div>

            <div class="input">
              <label for="SENHA">Senha:</label>
              <input type="password" name="SENHA" id="senha" required />
              <input type="hidden" name="senhaHASH" id="senhaHash" required />
            </div>

            <button type="submit">Enviar</button>
          </form>
        </div>

        <div class="main--login">
          <button class="btn_voltar" id="btnlogin">Login</button>
        </div>
      </div>
    </main>

    <footer>
    </footer>

    <script src="../script.js"></script>
  </body>
</html>
