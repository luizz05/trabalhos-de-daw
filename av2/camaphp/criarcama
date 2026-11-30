<?php
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$id_quarto = $_POST["id_quarto"];
$banheiro = $_POST["banheiro"];
$status = $_POST["status"];

$sql = "INSERT INTO camas (id_quarto, banheiro, status)
VALUES ('idquarto','banheiro', '$status')";

if (conn->query(sql) === TRUE) {
echo "Cama cadastrada com sucesso";
} else {
echo "Erro ao cadastrar cama";
}
}
?>

<h1>Cadastrar Cama</h1>

<form method="POST">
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

<button type="submit">Cadastrar</button>
</form>

<a href="listar_camas.php">Listar Camas</a>
