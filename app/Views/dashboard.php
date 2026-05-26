<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard</h1>

    <hr>

    <p>
        Usuário autenticado:
        <strong><?= $user['name'] ?></strong>
    </p>

    <p>
        Email:
        <strong><?= $user['email'] ?></strong>
    </p>

    <p>
        Cargo:
        <strong><?= $user['role'] ?></strong>
    </p>

    <hr>

    <a href="/logout">
        Sair
    </a>

</body>
</html>