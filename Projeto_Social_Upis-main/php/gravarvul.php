<?php
include 'conexao.php'; // Aqui $conn deve ser uma instância PDO

if (isset($_POST['NOME'])) {

    $nome = $_POST['NOME'] ?? "";
    $nasc = $_POST['DATA_DE_NASCIMENTO'] ?? "";
    $cpf = $_POST['CPF'] ?? "";
    $email = $_POST['EMAIL'] ?? "";
    $tel = $_POST['TELEFONE'] ?? "";

    try {
        // Início da transação
        $conn->beginTransaction();

        // Inserir pessoa vulnerável
        $sqlIn = "INSERT INTO VULNERAVEL (NOME, DATA_NASC, CPF, EMAIL, TELEFONE)
                  VALUES (:nome, :nasc, :cpf, :email, :tel)";
        $stmtvul = $conn->prepare($sqlIn);
        $stmtvul->bindParam(':nome', $nome);
        $stmtvul->bindParam(':nasc', $nasc);
        $stmtvul->bindParam(':cpf', $cpf);
        $stmtvul->bindParam(':email', $email);
        $stmtvul->bindParam(':tel', $tel);

        if (!$stmtvul->execute()) {
            throw new Exception("Erro ao inserir pessoa: " . implode(" | ", $stmtvul->errorInfo()));
        }

        // Obter ID inserido
        $idPessoa = $conn->lastInsertId();

        // Inserir serviços (caso existam)
        if (!empty($_POST['VULNERABILIDADE'])) {
            $vul = $_POST['VULNERABILIDADE'];

            if (!is_array($vul)) {
                $vul = [$vul];
            }

            $sqlInsertServico = "INSERT INTO PS (ID_VULNERAVEL, ID_SERVICO) VALUES (:idPessoa, :idServico)";
            $stmtServico = $conn->prepare($sqlInsertServico);

            foreach ($vul as $idServico) {
                $stmtServico->bindParam(':idPessoa', $idPessoa);
                $stmtServico->bindParam(':idServico', $idServico);
                if (!$stmtServico->execute()) {
                    throw new Exception("Erro ao inserir serviço: " . implode(" | ", $stmtServico->errorInfo()));
                }
            }

            $conn->commit();
            header("Location: form_v.php?status=sucesso");
            exit;

        } else {
            $conn->commit();
            header("Location: form_v.php?status=sem_servico");
            exit;
        }

    } catch (Exception $e) {
        $conn->rollBack();
        die("Erro no processo: " . $e->getMessage());
    }

} else {
    header("Location: form_v.php?status=erro");
    exit;
}
?>