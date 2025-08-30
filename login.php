<?php
    include("conexao.php");
    session_start();
    $login = $_POST['login'];
    $pass = $_POST['pass'];

    if(isset($_POST['btnEntrar'])){
        $sql = "SELECT * FROM logins WHERE email_login = '$login' AND senha_usuario = md5('$pass')";
        $result = mysqli_query($conexao, $sql);
        $row  = mysqli_num_rows($result);
        if($row == 1){
            header("Location: inicio.php");
            $_SESSION['login'] = $login;
            $_SESSION['pass'] = $pass;
        }
        else{
            echo "<script>alert('Usuário ou senha inválidos!'); window.location.href = 'index.html';</script>";
            $_SESSION['login'] = null;
        }
    }
?>    