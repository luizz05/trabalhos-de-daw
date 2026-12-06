<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);

if ($conn->connect_error)
{
die("Erro na conexão");
}

$sql = "SELECT * FROM cama";
$camas = $conn->query($sql);

if ($camas === false)
{
echo "Erro ao listar camas";
} elseif ($camas->num_rows > 0)
{
while ($linha = $camas->fetch_assoc())
{
echo "ID: " . $linha['id'] . "<br>";
echo "ID da Cama: " . $linha['idcama'] . "<br>";
echo "ID do Quarto: " . $linha['idquarto'] . "<br>";
echo "Status: " . $linha['status'] . "<br><br>";
}
} else {
echo "Nenhuma cama cadastrada";
}
?>
