<?php
    include("conexao.php");
    $name = $_POST['nome'];
    $email = $_POST['email'];
    $fone = $_POST['fone'];
    $data_nasc = $_POST['nasc'];
    $sexo = $_POST['sexo'];
    $senha = $_POST['pass'];

    if(isset($_POST['btnCadastrar'])){
        $sql = "INSERT INTO usuarios (nome_usuario, email_usuario, fone_usuario, data_nascimento, sexo_usuario) VALUES ('$name', '$email', '$fone', '$data_nasc', '$sexo')";
        $result = mysqli_query($conexao, $sql);
        if($result){
            $sqlLogin = "INSERT INTO logins (email_login, senha_usuario) VALUES ('$email', md5('$senha'))";
            $resultLogin = mysqli_query($conexao, $sqlLogin);
            if($resultLogin){
                echo "<script>alert('Usuario cadastrado com sucesso! Faça login!');window.location.href = 'index.html';</script>";
            }
            else{
                echo "<script>alert('Erro ao cadastrar usuario! Tente novamente!);window.location.href = 'index.html';</script>";
            }
        }
    }
?>