<?php

/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: plantilla.php
 * Descripció: Plantilla comuna per mostrar les pàgines d'error.
 */

$codigoError = $codigoError ?? 500;
$tituloError = $tituloError ?? 'Error del servidor';
$mensajeError = $mensajeError ?? 'S\'ha produït un error inesperat.';
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($codigoError . ' - ' . $tituloError, ENT_QUOTES, 'UTF-8') ?> | MotoGP Fans</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #080F18;
            color: #FFFFFF;
            font-family: Arial, sans-serif;
        }

        .error-contenidor {
            width: 100%;
            max-width: 650px;
            padding: 50px 30px;
            text-align: center;
            background: #111C28;
            border: 1px solid #26394B;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4);
        }

        .error-codi {
            margin-bottom: 15px;
            color: #FFB800;
            font-size: 80px;
            font-weight: bold;
        }

        .error-titol {
            margin-bottom: 15px;
            font-size: 28px;
        }

        .error-missatge {
            margin-bottom: 30px;
            color: #B8C5D1;
            font-size: 16px;
            line-height: 1.6;
        }

        .error-boto {
            display: inline-block;
            padding: 13px 25px;
            background: #FFB800;
            border-radius: 8px;
            color: #080F18;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.2s;
        }

        .error-boto:hover {
            background: #FFD04A;
        }

        .error-boto:focus-visible {
            outline: 3px solid #FFFFFF;
            outline-offset: 4px;
        }

        @media (max-width: 480px) {
            .error-contenidor {
                padding: 35px 20px;
            }

            .error-codi {
                font-size: 65px;
            }

            .error-titol {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <main class="error-contenidor">
        <p class="error-codi"><?= htmlspecialchars((string) $codigoError, ENT_QUOTES, 'UTF-8') ?></p>

        <h1 class="error-titol">
            <?= htmlspecialchars($tituloError, ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <p class="error-missatge">
            <?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <a href="/Diseny/Pagina_MGP/" class="error-boto">
            Tornar a l'inici
        </a>
    </main>

</body>
</html>
