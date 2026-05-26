<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ControlHub</title>
</head>
<body>

    <h1>Login</h1>

    <form action="/login" method="POST">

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

        <button type="submit">
            Entrar
        </button>

    </form>

</body>
</html>