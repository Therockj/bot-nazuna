<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "victor_valentina";

// Conexão
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}

// Pegando dados do formulário
$nome  = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

// Inserindo no banco
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senha);

if ($stmt->execute()) {
  echo "
  <script>
    alert('✅ Usuário cadastrado com sucesso!');
    window.location.href = 'login.html';
  </script>
  ";
} else {
  echo "Erro ao cadastrar: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
