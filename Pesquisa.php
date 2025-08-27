<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="text-center text-color border-bottom border-primary">Pesquisa do Cadastro Escolar</h1>
        <p class="text-center">
            <img src="imagens/pesquisa.jfif" alt="Pesquisa">
        </p>
        <p class="text-center">LISTAGEM DO CADASTRO DO PROFESSOR</p>
        <?php
        require "conexao.php";
        $sql="SELECT * FROM tbprofessor ORDER BY nome_professor";
        $resultado = mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
        echo "<table width='1000' border=1 align='center' cellpadding='3'";
        echo "<tr class='bg-primary text-light'>";
        echo "<th width='100' align='right'>Código</th>";
        echo "<th width='250' align='left'>Nome do professor</th>";
        echo "<th width='100' align='left'>Cidade</th>";
        echo "<th width='100' align='right'>E-mail</th>";
        echo "<th width='150' align='right'>Contato</th>";
        echo "<th width='50' align='right'>Editar</th>";
        echo "</tr>";

        while ($linha=mysqli_fetch_array($resultado))
        {
            $codigo = $linha["codprofessor"];
            $nome = $linha["nome_professor"];
            $cidade = $linha["cidade"];
            $email = $linha["email"];
            $contato = $linha["contato"];

            //EXIBINDO OS DADOS
        echo "<tr>";
        echo "<td width='100' align='right'>$codigo</td>";
        echo "<td width='250' align='left'>$nome</td>";
        echo "<td width='100' align='left'>$cidade</td>";
        echo "<td width='100' align='right'>$email</td>";
        echo "<td width='150' align='right'>$contato</td>";
        echo "<td width='50'><a href='editar.php?codigo=$codigo'>Editar</td>";
        echo "</tr>";
        }
        echo "</table>";
        ?>
    </div>
    <p class="text-center"><a href='index.php'>Voltar</p>;
</body>
</html>