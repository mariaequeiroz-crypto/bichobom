<?php

include "config/conexao.php";
$pesquisa=$_GET["pesquisa"]??"";

$sql = "SELECT * FROM tb_cadastroservicos
WHERE nome LIKE '%$pesquisa%' ";
$resultado = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Serviços | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Bicho Bom</h1>
        <p class="subtitulo">Serviço cadastrados com sucesso!! 🐶 </p>

        <div class="formulario">

            <h2>Lista de Produtos</h2>
            <form action="listar.php" method="GET">
                <input type="text" name="pesquisa"
                placeholder="Digite o nome do produto">
                <button type="submit">Pesquisar</button>
                <a href="listar.php">Limpar</a>
            </form>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>Raça</th>
                    <th>Serviço</th>
                    <th>Preço</th>
                    
                </tr>

                <?php while ($produto = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>

                    <td>
                        <td><?php echo $produto["id_servico"]; ?></td>
                        <td>
                        <?php if ($produto["imagem"]): ?>
                            <img width="70px" src="uploads/<?= $produto["imagem"] ?>"
                            <?php else: ?>
                                <span>Sem imagem</span>
                                <?php endif;?>
                        </td>
                        <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                        <td><?php echo htmlspecialchars($produto["raca"]); ?></td>
                        <td><?php echo $produto["servico"]; ?></td>
                        <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>

                    </tr>

                <?php } ?>

            </table>

            <a href="cadastrar.html" class="botao">Voltar</a>

        </div>

    </div>

</body>
</html>