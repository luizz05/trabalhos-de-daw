<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "alevis_disciplina";
$conexao = new mysqli($servidor, $usuario, $senha, $banco);
if($conexao->connect_error)
{
die("Erro ao conectar com o banco de dados.");
}
if($_SERVER['REQUEST_METHOD'] == 'GET')
{
$disciplina = $_GET["nome"];
$sigla = $_GET["sigla"];
$cargaHoraria = $_GET["carga"];
$sql = "INSERT INTO disciplina (nome, sigla, carga) VALUES ('$disciplina', '$sigla', $cargaHoraria)";
if($conexao->query($sql) === TRUE)
{
echo "Disciplina cadastrada com sucesso!";
}
else
{
echo "Erro ao cadastrar disciplina.";
}
}
?>
