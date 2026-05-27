<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipamentos</title>
</head>
<body>

    <h1>Controle de Equipamentos</h1>

    <hr>

    <h2>Cadastrar equipamento</h2>

    <form action="/equipments" method="POST">

        <p>
            <input
                type="text"
                name="patrimony_code"
                placeholder="Código patrimonial"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="name"
                placeholder="Nome equipamento"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="category"
                placeholder="Categoria"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="brand"
                placeholder="Marca"
            >
        </p>

        <p>
            <input
                type="text"
                name="model"
                placeholder="Modelo"
            >
        </p>

        <p>
            <input
                type="text"
                name="serial_number"
                placeholder="Número serial"
            >
        </p>

        <p>
            <input
                type="text"
                name="location"
                placeholder="Localização"
            >
        </p>

        <p>
            <select name="status">

                <option value="active">
                    Ativo
                </option>

                <option value="maintenance">
                    Manutenção
                </option>

                <option value="damaged">
                    Danificado
                </option>

                <option value="discarded">
                    Descartado
                </option>

            </select>
        </p>

        <p>
            <select name="assigned_user_id">

                <option value="">
                    Sem responsável
                </option>

                <?php foreach ($users as $user): ?>

                    <option value="<?= $user['id'] ?>">

                        <?= $user['name'] ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <textarea
                name="notes"
                placeholder="Observações"
            ></textarea>
        </p>

        <button type="submit">
            Cadastrar equipamento
        </button>

    </form>

    <hr>

    <h2>Equipamentos cadastrados</h2>

    <?php foreach ($equipments as $equipment): ?>

        <p>
            <strong>Patrimônio:</strong>

            <?= $equipment['patrimony_code'] ?>
        </p>

        <p>
            <strong>Nome:</strong>

            <?= $equipment['name'] ?>
        </p>

        <p>
            <strong>Categoria:</strong>

            <?= $equipment['category'] ?>
        </p>

        <p>
            <strong>Status:</strong>

            <?= $equipment['status'] ?>
        </p>

        <p>
            <strong>Responsável:</strong>

            <?= $equipment['responsible_name'] ?? 'Não atribuído' ?>
        </p>

        <form
            action="/equipments/delete"
            method="POST"
        >

        <input
            type="hidden"
            name="id"
            value="<?= $equipment['id'] ?>"
        >

        <a
            href="/equipments/edit?id=<?= $equipment['id'] ?>"
        >
            Editar
        </a>

        <button type="submit">

            Excluir

        </button>

        </form>

        <hr>

    <?php endforeach; ?>

</body>
</html>