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

$id = $_POST["id"];

$check = $conn->query("SELECT id FROM camas WHERE id = '$id'");

if (!$check || $check->num_rows == 0) {
echo "Cama não encontrada";
} else {

$sql = "DELETE FROM camas WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
echo "Cama excluída com sucesso";
} else {
echo "Erro ao excluir cama";
}

}
}
?>
