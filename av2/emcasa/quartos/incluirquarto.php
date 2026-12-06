<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);
if ($conn->connect_error)
{
    die("Conexão com o banco de dados falhou");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $numero = $_POST["numero"] ?? "";
    $qtd_vagas = $_POST["qtd_vagas"] ?? 0;
    $caracteristica = $_POST["caracteristica"] ?? "";
    if (!is_numeric($qtd_vagas))
    {
        echo "Quantidade de vagas inválida";
        exit;
    }
    if ($qtd_vagas != 4 && $qtd_vagas != 8 && $qtd_vagas != 12)
    {
        echo "Quantidade de vagas deve ser 4, 8 ou 12";
        exit;
    }
    $qtd_vagas = (int)$qtd_vagas;
    $numero = $conn->real_escape_string($numero);
    $caracteristica = $conn->real_escape_string($caracteristica);
    $tem_banheiro = ($qtd_vagas == 4 || $qtd_vagas == 12) ? "sim" : "nao";
    $sql = "INSERT INTO quarto (numero, qtd_vagas, tem_banheiro, caracteristica) VALUES ('$numero', $qtd_vagas, '$tem_banheiro', '$caracteristica')";
    if ($conn->query($sql) === TRUE)
    {
        echo "Quarto cadastrado";
    }
    else
    {
        echo "Erro ao cadastrar quarto";
    }
}
?>
