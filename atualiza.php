<?php
include_once('conexao.php');

$aluno = $_POST['aluno'] ?? '';

// evita erro se não vier aluno
if (!$aluno) {
    die("Aluno não informado.");
}

// CORREÇÃO: proteção básica contra SQL Injection
$aluno = mysqli_real_escape_string($conexao, $aluno);

$busca = mysqli_query($conexao,
"SELECT * FROM Aluno WHERE Nome_aluno = '$aluno'");

$linha = mysqli_fetch_array($busca);

// evita erro se não encontrar aluno
if (!$linha) {
    die("Aluno não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">

    <input type="hidden" name="aluno" value="<?php echo $linha['Nome_aluno']; ?>">

    Nome:
    <input type="text" name="nome" value="<?php echo $linha['Nome_aluno']; ?>">
    <br><br>

    Data de nascimento:
    <input type="date" name="data" value="<?php echo $linha['Data_nascimento']; ?>">
    <br><br>

    Endereço:
    <input type="text" name="endereco" value="<?php echo $linha['Endereco']; ?>">
    <br><br>

    Turma:
    <select name="turma">

        <?php
        // CORREÇÃO: agora busca o nome correto da turma
        $buscaTurma = mysqli_query($conexao, "
            SELECT Cod_turma, Nome_turma FROM Turma
        ");

        while ($t = mysqli_fetch_array($buscaTurma)) {
            $selected = ($t['Cod_turma'] == $linha['Cod_turma']) ? "selected" : "";
            echo "<option value='".$t['Cod_turma']."' $selected>".$t['Nome_turma']."</option>";
        }
        ?>

    </select>

    <br><br>

    <input type="submit" name="salvar" value="Salvar">

</form>

<?php
if (isset($_POST['salvar'])) {

    $nome = $_POST['nome'];
    $data = $_POST['data'];
    $endereco = $_POST['endereco'];
    $turma = $_POST['turma'];
    $aluno = $_POST['aluno'];

    // CORREÇÃO: escape básico
    $nome = mysqli_real_escape_string($conexao, $nome);
    $endereco = mysqli_real_escape_string($conexao, $endereco);

    $update = mysqli_query($conexao,
    "UPDATE Aluno SET
        Nome_aluno='$nome',
        Data_nascimento='$data',
        Endereco='$endereco',
        Cod_turma='$turma'
     WHERE Nome_aluno='$aluno'");

    if ($update) {
        echo "Atualizado com sucesso! <a href='menu.php'>Voltar</a>";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }
}
?>

</body>
</html>