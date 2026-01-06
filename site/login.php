<?php
include("conexao.php");

if(isset($_POST['email']) && isset($_POST['senha'])) {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $resultado = $conn->query($sql);

    if($resultado->num_rows > 0){
        echo "<script>
        alert('Login realizado com sucesso!');
        window.location.href='index.html';
        </script>";
    } else {
        echo "<script>
        alert('Usuário ou senha incorretos');
        window.location.href='login.html';
        </script>";
    }
}
?>
