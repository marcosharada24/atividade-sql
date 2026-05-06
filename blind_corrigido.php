<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blind SQL Injection - Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Blind SQL Injection - Versão Segura</h1>
<p><a href="index.php">Voltar</a></p>

<p>Esta tela verifica a existência de registros sem expor dados sensíveis.</p>

<form method="GET">
    <input type="text" name="id" placeholder="ID do usuário">
    <button type="submit">Verificar</button>
</form>

<?php
if (isset($_GET["id"])) {

    $id = $_GET["id"];

    // validação forte
    if (!ctype_digit($id)) {
        echo "<div class='resultado erro'>ID inválido.</div>";
    } else {

        $id = (int)$id;

        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            echo "<div class='resultado sucesso'>Registro localizado no sistema.</div>";
        } else {
            echo "<div class='resultado erro'>Nenhum registro encontrado.</div>";
        }

        $stmt->close();
    }
}
?>

<h2>Testes didáticos</h2> 
<pre class="codigo">1' AND '1'='1' #
 1' AND '1'='2' #
 1' OR '1'='1' #</pre>
</div>

</body>
</html>