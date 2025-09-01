<?php include "conexao.php"; ?>

<h2>Abertura de OS</h2>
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
    
    Moto:
    <select name="moto_id" required>
        <?php
        $res = $conn->query("SELECT * FROM motos");
        while ($m = $res->fetch_assoc()) {
            echo "<option value='{$m['id']}'>{$m['marca']} {$m['modelo']} - {$m['placa']}</option>";
        }
        ?>
    </select><br>

    Data de Entrada: <input type="date" name="data_entrada" required><br>
    Problema: <textarea name="problema" required></textarea><br>
    Valor Estimado: <input type="number" step="0.01" name="valor"><br>
    <button type="submit">Abrir OS</button>
</form>

<?php
if ($_POST) {
    $sql = "INSERT INTO ordens_servico (cliente_id, moto_id, data_entrada, problema, valor)
            VALUES ('{$_POST['cliente_id']}','{$_POST['moto_id']}','{$_POST['data_entrada']}','{$_POST['problema']}','{$_POST['valor']}')";
    $conn->query($sql);
    echo "OS aberta!";
}

$result = $conn->query("SELECT os.*, c.nome, m.modelo, m.placa 
                        FROM ordens_servico os 
                        JOIN clientes c ON os.cliente_id=c.id 
                        JOIN motos m ON os.moto_id=m.id");

echo "<h3>Ordens de Serviço</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>Cliente: {$row['nome']} | Moto: {$row['modelo']} - {$row['placa']} | Status: {$row['status']} | Valor: R$ {$row['valor']}
          <form method='POST'>
            <input type='hidden' name='update_id' value='{$row['id']}'>
            <select name='novo_status'>
                <option>Aberta</option>
                <option>Em andamento</option>
                <option>Finalizada</option>
            </select>
            <button type='submit'>Atualizar</button>
          </form>
          </li>";
}

if (isset($_POST['update_id'])) {
    $sql = "UPDATE ordens_servico SET status='{$_POST['novo_status']}' WHERE id='{$_POST['update_id']}'";
    $conn->query($sql);
    echo "Status atualizado!";
}
echo "</ul>";
?>
