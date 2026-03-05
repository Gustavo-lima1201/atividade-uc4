<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $frase = $_POST["frase"];

    // 1️⃣ Nome formatado
    $nomeMinusculo = strtolower($nome);
    $nomeFormatado = ucfirst($nomeMinusculo);

    // 2️⃣ Quantidade de caracteres
    $totalCaracteres = strlen($nome);

    // 3️⃣ Primeiro nome
    $primeiroNomeArray = explode(" ", $nome);
    $primeiroNome = $primeiroNomeArray[0];

    // 4️⃣ Email verificado
    if (strpos($email, "@") === false) {
        $emailStatus = "Email inválido";
    } else {
        $emailStatus = "Email válido!";
    }

    // 5️⃣ Censura automática
    $fraseModificada = str_replace("programação", "tecnologia", $frase);

    // 6️⃣ Frase invertida
    $fraseInvertida = strrev($frase);

    // 7️⃣ Comparação com admin
    if (strcasecmp($primeiroNome, "admin") == 0) {
        $tipoUsuario = "Usuário administrador detectado!";
    } else {
        $tipoUsuario = "Usuário comum";
    }

    echo "<h2>Resultado:</h2>";
    echo "<p><strong>Nome formatado:</strong> $nomeFormatado</p>";
    echo "<p><strong>Total de caracteres:</strong> $totalCaracteres</p>";
    echo "<p><strong>Primeiro nome:</strong> $primeiroNome</p>";
    echo "<p><strong>$emailStatus</strong></p>";
    echo "<p><strong>Frase modificada:</strong> $fraseModificada</p>";
    echo "<p><strong>Frase invertida:</strong> $fraseInvertida</p>";
    echo "<p><strong>$tipoUsuario</strong></p>";

} else {
    echo "Acesso inválido.";
}

?>

<a href="index.php" class="voltar">Voltar</a>

</div>

</body>
</html>