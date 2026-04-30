<?php
session_start();
include 'config.php';
$_SESSION['usuario'] = 'admin'; 
$result = mysqli_query($conn, "SELECT * FROM usuarios");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD PHP - 2A</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Usuários</h2>
    <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'admin') { ?>
    <a href="create.php" class="btn btn-primary mb-3">Novo Usuário</a>
<?php } ?>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Deseja excluir?')">Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>
