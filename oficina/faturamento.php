<?php include "conexao.php"; ?>

<h2>Relatório de Faturamento</h2>
<form method="GET">
    Período: <input type="date" name="inicio"> até <input type="date" name="fim">
    <button type="submit">Gerar</button>
</form>

<?php
if (isset($_GET['inicio']) && isset($_GET['fim'])) {
    $sql = "SELECT SUM(valor) as total FROM ordens_servico 
            WHERE status='Finalizada' AND data_entrada BETWEEN '{$_GET['inicio']}' AND '{$_GET['fim']}'";
    $res = $conn->query($sql);
    $row = $res->fetch_assoc();
    echo "<h3>Total Faturado: R$ " . number_format($row['total'], 2, ',', '.') . "</h3>";
}
?>
