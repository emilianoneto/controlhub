<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>
        Auditoria
    </title>

    <link
        rel="stylesheet"
        href="/assets/css/style.css"
    >

</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <h2>ControlHub</h2>

        <a href="/dashboard">
            Dashboard
        </a>

        <a href="/equipments">
            Equipamentos
        </a>

        <a href="/audit">
            Auditoria
        </a>

        <a href="/logout">
            Sair
        </a>

    </aside>

    <main class="content">

        <h1>Logs de Auditoria</h1>

        <div class="card">

            <table class="table">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Usuário</th>

                        <th>Ação</th>

                        <th>Entidade</th>

                        <th>Descrição</th>

                        <th>Data</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($logs as $log): ?>

                        <tr>

                            <td>
                                <?= $log['id'] ?>
                            </td>

                            <td>
                                <?= $log['user_name']
                                    ?? 'Sistema' ?>
                            </td>

                            <td>

                                <span class="badge badge-<?= strtolower($log['action']) ?>">

                                    <?= $log['action'] ?>

                                </span>

                            </td>

                            <td>
                                <?= $log['entity'] ?>
                            </td>

                            <td>
                                <?= $log['description'] ?>
                            </td>

                            <td>
                                <?= $log['created_at'] ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>