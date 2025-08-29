<?php
    session_start();
    if(!isset($_SESSION['login']) || !isset($_SESSION['pass'])){
        header("Location: index.html");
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
        echo "<h2> Bem vindo, ".$_SESSION['login']."!<h2>";
    ?>
</body>
</html>