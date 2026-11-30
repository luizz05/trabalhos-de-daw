<?php
$conn = new mysqli("localhost", "root", "", "albergue");
if ($conn->connect_error) {
die("Erro ao conectar ao banco de dados");
}
?>
