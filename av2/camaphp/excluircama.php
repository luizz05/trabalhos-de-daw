<?php
include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

$id = $_POST["id"];

sql="DELETEFROMcamasWHEREid='id'";

if (conn->query(sql) === TRUE) {

if ($conn->affected_rows > 0) {
echo "Cama excluída com sucesso";
} else {
echo "ID inexistente";
}

} else {
echo "Erro ao excluir cama";
    }
}
?>

<h1>Excluir Cama</h1>

<form method="POST">

ID da Cama:
<input type="number" name="id" required>

<button type="submit">Excluir</button>

</form>

<a href="listar_camas.php">Listar Camas</a>
