<?php

include "config/conexao.php";

$nome = $_POST["nome"];
$raca = $_POST["raca"];
$servico = $_POST["servico"];
$preco = $_POST["preco"];

$nomeImagem = null;

if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $extensao = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Use JPG, PNG, WEBP.");
    }

    if ($_FILES["imagem"]["size"] > 2 * 1024 * 1024) {
        die("Imagem muito grande.");
    }
    $nomeImagem = uniqid("pet_") . "." . $extensao;
    move_uploaded_file($_FILES["imagem"]["tmp_name"], "uploads/" . $nomeImagem);
}


$sql = "INSERT INTO tb_cadastroservicos(nome, raca, servico, imagem, preco)
                    VALUES ('$nome', '$raca', '$servico', '$nomeImagem', '$preco') ";

if ($conexao->query($sql)) {
    echo "Serviço cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar o serviço!";
}
echo "<br><a href='cadastrar.html'>Voltar</a>";