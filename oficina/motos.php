<?php include "conexao.php"; ?>

<h2>Cadastro de Motos</h2>
<form method="POST">
    Cliente:
    <select name="cliente_id" required>
        <?php
        $res = $conn->query("SELECT * FROM clientes");
        while ($c = $res->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['nome']}</option>";
        }
        ?>
    </select><br>
    Marca: <input type="text" name="marca" required><br>
    Modelo: <input type="text" name="modelo" required><br>
    Ano: <input type="number" name="ano" required><br>
    Placa: <input type="text" name="placa" required><br>
    Chassi: <input type="text" name="chassi" required><br>
    <button type="submit">Cadastrar</button>
</form>

<?php
if ($_POST) {
    $sql = "INSERT INTO motos (cliente_id, marca, modelo, ano, placa, chassi)
            VALUES ('{$_POST['cliente_id']}','{$_POST['marca']}','{$_POST['modelo']}','{$_POST['ano']}','{$_POST['placa']}','{$_POST['chassi']}')";
    $conn->query($sql);
    echo "Moto cadastrada!";
}

$result = $conn->query("SELECT m.*, c.nome as cliente FROM motos m JOIN clientes c ON m.cliente_id=c.id");
echo "<h3>Lista de Motos</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>{$row['cliente']} - {$row['marca']} {$row['modelo']} ({$row['ano']}) - Placa: {$row['placa']}</li>";
}
echo "</ul>";
?>
