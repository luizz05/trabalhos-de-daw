<?php
include "conexao.php";
$sql = "SELECT * FROM camas";
$camas = conn->query(sql);
echo "<h1>Lista de Camas</h1>";
if ($camas->num_rows > 0) {
while ($linha = $camas->fetch_assoc())
{

echo "ID: " . $linha['id'] . "<br>";
echo "ID do Quarto: " . $linha['id_quarto'] . "<br>";
echo "Banheiro: " . $linha['banheiro'] . "<br>";
echo "Status: " . $linha['status'] . "<br><br>";
}

} else {

echo "Nenhuma cama cadastrada.";
}
?>
<a href="criar_camas.php">Voltar</a>
