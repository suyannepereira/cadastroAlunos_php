<?php
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST')  {
    $nome = $_POST["nome"];
    $matricula = $_POST["matricula"];
    $idade = $_POST["idade"];

    echo "Nome: " . $nome . " Matrícula: " . $matricula . " Idade: " . $idade;

    if(!file_exists("alunos.txt")){
        $arqAlunos = fopen("alunos.txt","w") or die("Erro ao criar arquivo");
        $linha = "nome;matricula;idade\n";
        fwrite($arqAlunos,$linha);
        fclose($arqAlunos);
    }

    $arqAlunos = fopen("alunos.txt","a") or die("Erro ao abrir arquivo");
    $linha = $nome . ";" . $matricula . ";" . $idade . "\n";
    fwrite($arqAlunos,$linha);
    fclose($arqAlunos);

    $msg = "Aluno cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>

<h1>Cadastrar Novo Aluno</h1>

<form action="incluirAluno.php" method="POST">
    Nome: <input type="text" name="nome">
    <br><br>

    Matrícula: <input type="text" name="matricula">
    <br><br>

    Idade: <input type="text" name="idade">
    <br><br>

    <input type="submit" value="Cadastrar Aluno">
</form>

<p><?php echo $msg ?></p>

</body>
</html>
