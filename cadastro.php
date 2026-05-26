<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <?php
    include_once('conexao.php');
 $msg = '';
    if($_POST){
       
$nome = $_POST['nome'];
$datanasc = $_POST['datanasc'];
$endereco = $_POST['endereco'];
$cod = $_POST['turma'];

$cadastra=mysqli_query($conexao, "INSERT INTO Aluno (Nome_aluno,Data_nascimento,Endereco,Cod_turma) 
VALUES('$nome','$datanasc','$endereco','$cod')");

if($cadastra){
    $msg = "Aluno Cadastrado com Sucesso<br> <a href='menu.php'>Voltar</a>";
}
else{
    $msg = "Aluno não cadastrado.Tente novamente mais tarde";
}
    };

    ?>
</head>
<body>

    <form  method="post">
        <label for="">Nome:</label>
        <input type="text" name="nome">
    <br>
        <label for="">Data de Nascimento:</label>
        
        <input type="date" name="datanasc">
        <br>
        <label for="">Endereço:</label>
<input type="text" name="endereco">

<br>
<label for="">Turma:</label>
<select name="turma" id="">
<?php
    include_once("conexao.php");

    $procura = mysqli_query($conexao,"SELECT * FROM Turma");

    while($linha = mysqli_fetch_array($procura)){
    
    echo "<option value='".$linha['Cod_turma']."'>".$linha['Nome_turma']."</option>";

    };

    


?>




</select><br>
<input type="submit" value="Cadastrar">

    </form>

    <?php echo $msg; ?>

</body>
</html>