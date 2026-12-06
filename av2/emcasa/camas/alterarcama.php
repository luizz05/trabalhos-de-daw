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
$id_quarto = $_POST["id_quarto"];
$banheiro = $_POST["banheiro"];
$status = $_POST["status"];

$check = $conn->query("SELECT id FROM camas WHERE id = '$id'");

if (!$check || $check->num_rows == 0) {
echo "Cama não encontrada";
} else {

$sql = "UPDATE camas SET
id_quarto = '$id_quarto',
banheiro = '$banheiro',
status = '$status'
WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {

if ($conn->affected_rows > 0) {
echo "Cama alterada com sucesso";
} else {
echo "Nenhum dado alterado";
}

} else {
echo "Erro ao alterar cama";
}

}
}
?>
