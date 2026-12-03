
<?php

require_once 'config/database.php';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservas</title>
</head>

<body>

    <h1>Sistema de Reservas de Salas</h1>

    <p>Bem-vindo ao sistema!</p>

    <h2>Menu Principal</h2>

    <nav>
        <ul>
            <li>
                <a href="controllers/TipoSalaController.php">
                    Tipos de Sala
                </a>
            </li>

            <li>
                <a href="controllers/SalasController.php">
                    Salas
                </a>
            </li>

            <li>
                <a href="controllers/EquipamentosController.php">
                    Equipamentos
                </a>
            </li>

            <li>
                <a href="controllers/ReservaController.php">
                    Reservas
                </a>
            </li>
        </ul>
    </nav>

</body>

</html>
