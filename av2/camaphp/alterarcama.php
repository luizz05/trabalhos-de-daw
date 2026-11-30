<?php
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$id = $_POST["id"];
$id_quarto = $_POST["id_quarto"];
$banheiro = $_POST["banheiro"];
$status = $_POST["status"];

$sql = "UPDATE camas SET
id_quarto = '$id_quarto',
banheiro = '$banheiro',
status = '$status'
WHERE id = '$id'";

if ($conn->query(sql) === TRUE) {

if ($conn->affected_rows > 0) {
echo "Cama alterada com sucesso";
} else {
echo "ID inexistente ou nenhum dado alterado";
}

} else {
echo "Erro ao alterar cama";
}
}
?>

<h1>Alterar Cama</h1>

<form method="POST">

ID da Cama:
<input type="number" name="id" required><br>

ID do Quarto:
<input type="number" name="id_quarto" required><br>

Banheiro:
<select name="banheiro">
<option>Sim</option>
<option>Não</option>
</select><br>

Status:
<select name="status">
<option>Disponível</option>
<option>Ocupada</option>
<option>Manutenção</option>
</select><br><br>

<button type="submit">Alterar</button>

</form>

<a href="listar_camas.php">Listar Camas</a>
