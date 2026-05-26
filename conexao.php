<?php

$host="localhost";
$user="root";
$pass="";
$banco="BD_Escola";

$conexao=mysqli_connect(
$host,
$user,
$pass,
$banco
);

if(!$conexao)
{
die("Erro na conexão");
}

?>