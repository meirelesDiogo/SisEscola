<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="atualiza.php" method="post">
<label for="">Selecione o aluno:</label>
<select name="aluno" id="">
<?php

include_once('conexao.php');

$seleciona = mysqli_query($conexao,"SELECT * FROM Aluno");
while ($linha = mysqli_fetch_array($seleciona)) {

echo "<option value='".$linha['Nome_aluno']."'>".$linha['Nome_aluno']."</option>";
};

?>


</select>
<input type="submit" value="Enviar">
    </form>
</body>
</html>