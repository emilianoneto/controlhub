<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Editar Equipamento</title>
</head>
<body>

    <h1>Editar Equipamento</h1>

    <form
        action="/equipments/update"
        method="POST"
    >

        <input
            type="hidden"
            name="id"
            value="<?= $equipment['id'] ?>"
        >

        <p>
            <input
                type="text"
                name="patrimony_code"
                value="<?= $equipment['patrimony_code'] ?>"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="name"
                value="<?= $equipment['name'] ?>"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="category"
                value="<?= $equipment['category'] ?>"
                required
            >
        </p>

        <p>
            <input
                type="text"
                name="brand"
                value="<?= $equipment['brand'] ?>"
            >
        </p>

        <p>
            <input
                type="text"
                name="model"
                value="<?= $equipment['model'] ?>"
            >
        </p>

        <p>
            <input
                type="text"
                name="serial_number"
                value="<?= $equipment['serial_number'] ?>"
            >
        </p>

        <p>
            <input
                type="text"
                name="location"
                value="<?= $equipment['location'] ?>"
            >
        </p>

        <p>
            <select name="status">

                <option
                    value="active"
                    <?= $equipment['status'] === 'active'
                        ? 'selected'
                        : '' ?>
                >
                    Ativo
                </option>

                <option
                    value="maintenance"
                    <?= $equipment['status'] === 'maintenance'
                        ? 'selected'
                        : '' ?>
                >
                    Manutenção
                </option>

                <option
                    value="damaged"
                    <?= $equipment['status'] === 'damaged'
                        ? 'selected'
                        : '' ?>
                >
                    Danificado
                </option>

                <option
                    value="discarded"
                    <?= $equipment['status'] === 'discarded'
                        ? 'selected'
                        : '' ?>
                >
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

                    <option
                        value="<?= $user['id'] ?>"

                        <?= $equipment['assigned_user_id']
                            == $user['id']
                                ? 'selected'
                                : '' ?>
                    >

                        <?= $user['name'] ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <textarea
                name="notes"
            ><?= $equipment['notes'] ?></textarea>
        </p>

        <button type="submit">

            Salvar alterações

        </button>

    </form>

</body>
</html>