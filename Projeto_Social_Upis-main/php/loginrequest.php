<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['LOGIN'], $_POST['senhaHASH'])) {
        $login = trim($_POST['LOGIN']);
        $senha = trim($_POST['senhaHASH']);

        if ($login !== '' && $senha !== '') {
            $stmt = $conn->prepare("SELECT * FROM ONGS WHERE USUARIO = ?");
            $stmt->execute([$login]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && $senha === $user['SENHA']) {
                session_start();
                $_SESSION['cargo_ong'] = $user['CARGO'];
                $_SESSION['id_ong'] = $user['ID_ONG'];
                $_SESSION['usuario_ong'] = $user['RESPONSAVEL'];

                $cargo = strtolower(trim($user['CARGO']));

                if ($user['CARGO'] === 'ONG') {
                    header('Location: areaespera.php');
                    exit();
                } elseif ($user['CARGO'] === 'adm' || $user['CARGO'] === 'ongadm') {
                    header('Location: view.php');
                    exit();
                }
            } else {
                echo "Usuário ou senha incorretos.";
            }
        } else {
            echo "Preencha todos os campos.";
        }
    } else {
        echo "Dados incompletos no envio.";
    }
} else {
    echo "Acesso inválido.";
}
?>
