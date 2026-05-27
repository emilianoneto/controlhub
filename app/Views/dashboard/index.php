<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <link
        rel="stylesheet"
        href="/assets/css/style.css"
    >

    <title>Dashboard</title>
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

            <a href="/logout">
                Sair
            </a>

        </aside>

        <main class="content">

            <h1>Dashboard ControlHub</h1>

            <div class="metrics">

                <div class="metric-card">

                    <h3>Total Equipamentos</h3>

                    <div class="metric-number">

                        <?= $totalEquipments ?>

                    </div>

                </div>

                <div class="metric-card">

                    <h3>Ativos</h3>

                    <div class="metric-number">

                        <?= $activeEquipments ?>

                    </div>

                </div>

                <div class="metric-card">

                    <h3>Manutenção</h3>

                    <div class="metric-number">

                        <?= $maintenanceEquipments ?>

                    </div>

                </div>

                <div class="metric-card">

                    <h3>Danificados</h3>

                    <div class="metric-number">

                        <?= $damagedEquipments ?>

                    </div>

                </div>

                <div class="metric-card">

                    <h3>Descartados</h3>

                    <div class="metric-number">

                        <?= $discardedEquipments ?>

                    </div>

                </div>

                <div class="metric-card">

                    <h3>Usuários</h3>

                    <div class="metric-number">

                        <?= $totalUsers ?>

                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>