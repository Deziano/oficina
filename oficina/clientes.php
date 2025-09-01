<?php include "conexao.php"; ?>

<h2>Cadastro de Clientes</h2>
<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Telefone: <input type="text" name="telefone"><br>
    E-mail: <input type="email" name="email"><br>
    <button type="submit">Cadastrar</button>
</form>

<?php
if ($_POST) {
    $nome = $_POST['nome'];
    $tel  = $_POST['telefone'];
    $email= $_POST['email'];

    $sql = "INSERT INTO clientes (nome, telefone, email) VALUES ('$nome','$tel','$email')";
    $conn->query($sql);
    echo "Cliente cadastrado!";
}

$result = $conn->query("SELECT * FROM clientes");
echo "<h3>Lista de Clientes</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>{$row['nome']} - {$row['telefone']} - {$row['email']}</li>";
}
echo "</ul>";
?>
