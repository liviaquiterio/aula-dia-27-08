<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar o cadastro do professor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
    <h1 class="text-center text-color border-bottom border-primary">Editar p Cadastro do Professor</h1>
    <?php
    require "conexao.php";
    $codigo = $_REQUEST["codigo"];
    $sql = "SELECT * FROM tbprofessor WHERE codigo='$codigo'>";
    $resultado=mysqli_query($conexao, $sql) or die(mysqli_error($conexao));
    ?>
    </div>
</body>
</html>