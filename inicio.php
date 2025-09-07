<?php
    session_start();
    header("Cache-Control: no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0 ");
    if(!isset($_SESSION['login']) || !isset($_SESSION['pass'])){
        header("Location: index.html");
    }
    else{
        include("conexao.php");
        $email = $_SESSION['login'];
        $sql = "SELECT * FROM usuarios WHERE email_usuario = '$email'";
        $result = mysqli_query($conexao, $sql);
        $result = mysqli_fetch_array($result);
        $nome  = $result['nome_usuario'];
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Inicio</title>
</head>
<body>
    <?php
        echo "<h2> Bem vindo, ".$nome."!<h2>";
    ?>
    <a href="logout.php">Sair</a>
    <script src="js/script.js"></script>
</body>
</html>