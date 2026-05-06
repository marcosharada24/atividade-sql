<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin - Exclusão Segura</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Painel Admin - Exclusão Segura (Simulação)</h1>
<p><a href="index.php">Voltar</a></p>

<form method="POST">
    <input type="text" name="id" placeholder="ID do produto">
    <button type="submit">Simular exclusão</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id === false || $id === null) {
        echo "<div class='resultado erro'>ID inválido.</div>";
    } else {

        $preview = "DELETE FROM produtos WHERE id = " . $id;

        echo "<h3>SQL simulado</h3>";
        echo "<pre class='codigo'>" . htmlspecialchars($preview) . "</pre>";

        echo "<div class='resultado sucesso'>
            Simulação segura: nenhuma ação foi executada no banco.
        </div>";
    }
}
?>

<h2>Testes didáticos</h2>
<pre class="codigo">1 
1 OR 1=1</pre>
</div>
</body>
</html>