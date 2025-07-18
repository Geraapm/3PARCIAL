<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <?php if (session()->getFlashdata('success')) { ?>
        <script>
            alert(<?= json_encode(session()->getFlashdata('success')) ?>);
        </script>
    <?php } ?>

    <div class="container mt-4">
        <table class="table table-sm table-dark">
            <h4>Usuarios</h4>
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>CORREO</th>
                <th>CONTRASEÑA</th>
                <th>CEDULA</th>
                <th>ESTADO</th>
                <th>ELIMINAR</th>
            </tr>
            <?php foreach ($DatosVista as $key) : ?>
                <tr>
                    <td><?= $key['usu_id'] ?></td>
                    <td><?= $key['usu_nombre'] ?></td>
                    <td><?= $key['usu_correo'] ?></td>
                    <td><?= $key['usu_pass'] ?></td>
                    <td><?= $key['usu_cedula'] ?></td>
                    <td><?= $key['usu_estado'] ?></td>
                    <td>
                        <a href="<?= base_url() . 'Eliminar/' . $key['usu_id'] ?>" class="btn btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
        <h4>Productos</h4>
        <table class="table table-sm table-dark">
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>COSTO</th>
                <th>ESTADO</th>
            </tr>
            <?php foreach ($DatosVista2 as $key) : ?>
                <tr>
                    <td><?= $key['pro_id'] ?></td>
                    <td><?= $key['pro_nombre'] ?></td>
                    <td><?= $key['pro_costo'] ?></td>
                    <td><?= $key['pro_estado'] ?></td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</body>

</html>