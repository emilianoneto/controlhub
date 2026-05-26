<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ControlHub</title>
</head>
<body>

    <h1>Usuários cadastrados</h1>

    <hr>

    <h2>Cadastrar usuário</h2>

    <form action="/users" method="POST">

        <p>
            <input
                type="text"
                name="name"
                placeholder="Nome"
                required
            >
        </p>

        <p>
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >
        </p>

        <p>
            <input
                type="password"
                name="password"
                placeholder="Senha"
                required
            >
        </p>

        <p>
            <select name="role">

                <option value="user">
                    Usuário
                </option>

                <option value="admin">
                    Administrador
                </option>

            </select>
        </p>

        <button type="submit">
            Cadastrar
        </button>

    </form>

    <hr>

    <?php foreach ($users as $user): ?>

        <p>
            <strong>ID:</strong>
            <?= $user['id'] ?>
        </p>

        <p>
            <strong>Nome:</strong>
            <?= $user['name'] ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= $user['email'] ?>
        </p>

        <p>
            <strong>Cargo:</strong>
            <?= $user['role'] ?>
        </p>

        <hr>

    <?php endforeach; ?>

</body>
</html>