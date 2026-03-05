<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Manipulação de Strings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Formulário</h2>

    <form action="processa.php" method="POST">
        <label>Nome completo:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="text" name="email" required>

        <label>Frase de apresentação:</label>
        <input type="text" name="frase" required>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>