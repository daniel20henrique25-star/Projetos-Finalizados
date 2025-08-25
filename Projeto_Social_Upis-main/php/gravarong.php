<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $ong = $_POST["ONG"];
    $responsavel = $_POST["RESPONSAVEL"];
    $email = $_POST["EMAIL_ONG"];
    $telefone = $_POST["TELEFONE_ONG"];
    $local = $_POST["LOCAL"];
    $login = $_POST["LOGIN"];
    $senha = $_POST["senhaHASH"];

    if ((!empty($ong) && !empty($responsavel) && !empty($email) && !empty($telefone) && !empty($local) && !empty($login) && !empty($senha) )) {
        try {
            $sql = "INSERT INTO ONGS (ONG, RESPONSAVEL, EMAIL, TELEFONE, LOCAL, USUARIO, SENHA) 
                    VALUES (:ong, :responsavel, :email, :telefone, :local, :login, :senha)";
            
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':ong', $ong);
            $stmt->bindParam(':responsavel', $responsavel);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':local', $local);
            $stmt->bindParam(':login', $login);
            $stmt->bindParam(':senha', $senha);

            if ($stmt->execute()) {
                echo "<p>ONG cadastrada com sucesso.</p>";
            } else {
                echo "<p>Erro ao executar a query.</p>";
                print_r($stmt->errorInfo());
            }

        } catch (PDOException $e) {
            echo "Erro no banco de dados: " . $e->getMessage();
        }
    } else {
        echo "<p>O campo ONG não pode estar vazio.</p>";
    }

        if ($stmt) {
            header("Location: ../html/form_ong.php");
        exit;
    }
exit;
}
?>
