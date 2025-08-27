<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
<table class="table table-bordered">
    <form action="" method="post">  
        <h1>Formualario de contato</h1>
    <tr>
                <td class="text-primary"><label>Nome:</label></td>
                <td><input type="text" name="nome" size="60" maxlength="60" required></td>
            </tr>
            <tr>
                <td class="text-primary"><label>Cidade:</label></td>
                <td><input type="text" name="cidade" size="30" maxlength="30" required></td>
            </tr>
            <tr>
                <td class="text-primary">E-mail:</td>
                <td><input type="email" name="email" size="30" maxlength="30" required></td>
            </tr>
            <tr>
                <td class="text-primary">Motivo:</td>
                <td><input type="text" name="motivo" size="30" maxlength="45" required></td>
            </tr>
            <tr>
                <td class="text-primary">Telefone:</td>
                <td><input type="text" name="telefone" size="15" maxlength="15"></td>
            </tr>
            <tr>
                <td colspan="2" align="center" class="text-primary">
                    <input type="submit" value="Cadastrar" name="cadastrar" class="btn btn-primary">
                    <a href="index.php">Voltar</a>
                </td>
            </tr>
        </table>
    </form>
    <?php
    if($_SERVER['REQUEST_METHOD'] == 'POST' ){
        echo "cadastro realizado com sucesso";
    }
    ?>
</body>
</html>