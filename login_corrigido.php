<?php
include "config.php";
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Login Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<form method="POST">
    <input type="text" name="email" placeholder="Email" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Entrar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 🔐 Sanitização básica
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];

    // 🔐 Consulta segura (sem SQL Injection)
    $stmt = $conn->prepare("SELECT id, nome, email, perfil, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    echo "<h3>Resultado do login</h3>";

    if ($resultado && $resultado->num_rows > 0) {

        $usuario = $resultado->fetch_assoc();

        // 🔐 Verificação segura de senha (hash)
        if (password_verify($senha, $usuario["senha"])) {

            // 🔐 Sessão de login
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            $_SESSION["usuario_perfil"] = $usuario["perfil"];

            echo "<div class='resultado sucesso'>
                Login realizado com sucesso como <strong>" .
                htmlspecialchars($usuario["nome"]) .
                "</strong> (" .
                htmlspecialchars($usuario["perfil"]) .
                ")
            </div>";

        } else {
            echo "<div class='resultado erro'>Senha inválida.</div>";
        }

    } else {
        echo "<div class='resultado erro'>Usuário não encontrado.</div>";
    }

    $stmt->close();
}
?>
<h2>Teste didático</h2>
 <p>No campo email:</p> 
 <pre class="codigo">admin@teste.com' OR '1'='1' #
 </pre>
 <p>Senha: qualquer coisa.</p>
</div>

</body>
</html>