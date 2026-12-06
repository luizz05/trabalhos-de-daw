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
    if (!is_numeric($id))
    {
        echo "ID inválido";
        exit;
    }
    $id = (int)$id;
    $sql = "DELETE FROM quarto WHERE id = $id";
    if ($conn->query($sql) === TRUE)
    {
        if ($conn->affected_rows > 0)
        {
            echo "Quarto excluído";
        }
        else
        {
            echo "ID de quarto não existe";
        }
    }
    else
    {
        echo "Erro ao excluir quarto";
    }
}
?>
