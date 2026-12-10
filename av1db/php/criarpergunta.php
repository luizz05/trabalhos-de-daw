<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av1";

$conn = new mysqli($server, $host, $password, $database);
if($conn->connect_error)
{
die("Conexão com o banco de dados falhou");
}

if($_SERVER['REQUEST_METHOD'] == 'GET')
{
$id = (int) $_GET["id"];
$pergunta = $conn->real_escape_string($_GET["pergunta"]);
$questao1 = $conn->real_escape_string($_GET["questao1"]);
$questao2 = $conn->real_escape_string($_GET["questao2"]);
$questao3 = $conn->real_escape_string($_GET["questao3"]);
$questao4 = $conn->real_escape_string($_GET["questao4"]);
$resposta = (int) $_GET["resposta"];

$sql = "INSERT INTO perguntas (id, pergunta, alt1, alt2, alt3, alt4, resposta) VALUES ($id, '$pergunta', '$questao1', '$questao2', '$questao3', '$questao4', $resposta)";
if($conn->query($sql) === TRUE)
{
echo "Pergunta cadastrada";
}
else
{
echo "Erro ao cadastrar pergunta";
}
}
?>