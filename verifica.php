<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <?php
    include_once('conexao.php');
$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$busca = mysqli_query($conexao, "SELECT * FROM Usuario WHERE Login = '$usuario' AND Senha = '$senha'");

if(mysqli_num_rows($busca)>0){
    header("Location: menu.php");
}

else{
    echo "Login ou senha Invalidos";
    echo "<a href='index.html'>Voltar pra Pagina inicial</a>";
};

    ?>

</body>
</html>