<?php
$server = "localhost";
$host = "root";
$password = "";
$database = "av2";

$conn = new mysqli($server, $host, $password, $database);

if ($conn->connect_error) {
die("Erro na conexão");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$id_quarto = $_POST["id_quarto"];
$banheiro = $_POST["banheiro"];
$status = $_POST["status"];

$check = $conn->query("SELECT id FROM quartos WHERE id = '$id_quarto'");

if (!$check || $check->num_rows == 0) {
echo "Quarto não encontrado";
} else {

$sql = "INSERT INTO camas (id_quarto, banheiro, status)
VALUES ('$id_quarto', '$banheiro', '$status')";

if ($conn->query($sql) === TRUE) {
echo "Cama cadastrada com sucesso";
} else {
echo "Erro ao cadastrar cama";
}

}
}
?>
