<?php
include("conexion.php");

// Consulta a la tabla correcta: actores
$sql = "SELECT * FROM actores ORDER BY id_actor DESC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Actores - Prime Cinemas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="tabla-contenedor">
        <h2>Elenco de Actores</h2>

        <?php if ($resultado->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Nacionalidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $fila['id_actor']; ?></td>
                            <td><?php echo htmlspecialchars($fila['nombre_completo']); ?></td>
                            <td><?php echo htmlspecialchars($fila['nacionalidad']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: var(--gris-texto);">
                No se encontraron actores registrados en la base de datos.
            </p>
        <?php endif; ?>

        <a href="index.php" class="btn-volver">← Volver al registro</a>
    </div>

</body>
</html>