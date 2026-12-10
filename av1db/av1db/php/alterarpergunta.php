<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av1";

$conn = new mysqli($server, $host, $password, $database);
if($conn->connect_error)
{
die("Erro ao se conectar ao banco de dados");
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

$sql = "UPDATE perguntas SET pergunta = '$pergunta', alt1 = '$questao1', alt2 = '$questao2', alt3 = '$questao3', alt4 = '$questao4', resposta = $resposta WHERE id = $id";
if($conn->query($sql) === TRUE)
{
echo "Pergunta alterada";
}
else
{
echo "Erro ao alterar pergunta";
}
}
?>