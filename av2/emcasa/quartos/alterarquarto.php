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
    $id = $_POST["id"] ?? "";
    $numero = $_POST["numero"] ?? "";
    $qtd_vagas = $_POST["qtd_vagas"] ?? 0;
    $caracteristica = $_POST["caracteristica"] ?? "";
    if (!is_numeric($id) || !is_numeric($qtd_vagas))
    {
        echo "Dados inválidos";
        exit;
    }
    if ($qtd_vagas != 4 && $qtd_vagas != 8 && $qtd_vagas != 12)
    {
        echo "Quantidade de vagas deve ser 4, 8 ou 12";
        exit;
    }
    $id = (int)$id;
    $qtd_vagas = (int)$qtd_vagas;
    $numero = $conn->real_escape_string($numero);
    $caracteristica = $conn->real_escape_string($caracteristica);
    $tem_banheiro = ($qtd_vagas == 4 || $qtd_vagas == 12) ? "sim" : "nao";
    $sql = "UPDATE quarto SET numero = '$numero', qtd_vagas = $qtd_vagas, tem_banheiro = '$tem_banheiro', caracteristica = '$caracteristica' WHERE id = $id";
    if ($conn->query($sql) === TRUE)
    {
        if ($conn->affected_rows > 0)
        {
            echo "Quarto alterado";
        }
        else
        {
            echo "ID de quarto não existe ou nenhum dado foi alterado";
        }
    }
    else
    {
        echo "Erro ao alterar quarto";
    }
}
?>
