<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consultar Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">

    <label>Turma:</label>
    <select name="turma">

        <?php
        include_once("conexao.php");

        $procura = mysqli_query($conexao, "SELECT * FROM Turma");

        while($linha = mysqli_fetch_array($procura)){
            echo "<option value='".$linha['Cod_turma']."'>".$linha['Nome_turma']."</option>";
        }
        ?>

    </select>

    <input type="submit" value="Consultar">

</form>
<br><br>
<a href="menu.php">Voltar ao Menu</a>

<?php
include_once("conexao.php");

if($_POST){

    $turma = $_POST['turma'];

    $sql = mysqli_query($conexao, 
    "SELECT * FROM Aluno WHERE Cod_turma = '$turma'");

    echo "<h3>Alunos da turma:</h3>";

    while($linha = mysqli_fetch_array($sql)){
        echo $linha['Nome_aluno']."<br>";
    }
}
?>

</body>
</html>