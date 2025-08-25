<?php
session_start();
include '../php/conexao.php';

if (!isset($_SESSION['cargo_ong']) || $_SESSION['cargo_ong'] !== 'ONG') {
  header("Location: loginrequest.php?erro=permissao");
  exit();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projeto Social - Elo Solidário</title>
  <link rel="shortcut icon" type="image/x-icon" href="../img/icon-site.ico" />
  <link rel="stylesheet" href="../src/reset.css" />
  <link rel="stylesheet" href="../src/base.css" />
  <link rel="stylesheet" href="../src/areaespera1.css" />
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
        <button class="nav-button" id="btnlogout">Logout</button>
        <button class="nav-button" id="btnpessoa" hidden>Pessoa</button>
        <button class="nav-button" id="btnong" hidden>Ong</button>
        <button class="nav-button" id="btnvoltar" hidden>Voltar</button>
        <button class="nav-button" id="btnlogin" hidden>Login</button>
      </div>
    </nav>
  </header>

  <main>
    <div class="container">
      <div class="box mensagem visivel" id="mensagem1">
        <h2>Aguarde um Momento</h2>
        <p>Um de nossos especialistas entrará em contato com você em breve.</p>
        <p>
          Nosso time está aqui para ouvir, acolher e ajudar da melhor forma possível.<br>
          Obrigado por confiar em nosso projeto! 💙
        </p>
        <br>
        <p><span>Email:</span> contato@projetosocial.org</p>
        <p><span>Telefone:</span> (61) 1234-5678</p>
        <p><span>Horário:</span> Seg a Sex, das 8h às 17h</p>
      </div>

      <div class="box mensagem" id="mensagem2">
        <h2>Quase lá!</h2>
        <p>Para continuar com o atendimento, por favor <strong>efetue logout e entre novamente</strong>.</p>
        <p>Isso nos ajuda a atualizar suas informações e continuar o suporte. 💙</p>
      </div>
    </div>
  </main>

  <footer>
    <!-- Rodapé opcional -->
  </footer>

  <script>
    setTimeout(() => {
      const msg1 = document.getElementById('mensagem1');
      const msg2 = document.getElementById('mensagem2');

      msg1.classList.remove('visivel');
      msg2.classList.add('visivel');
    }, 8000); // troca após 8 segundos
  </script>
  <script src="../areaespera.js"></script>
</body>
</html>
