
<?php

/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: Pilots.php
 * Descripció: Mostra i gestiona el llistat de pilots,
 * incloent-hi la cerca, l'ordenació, la paginació,
 * la creació, l'edició i l'eliminació de pilots.
 */

function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ca">

<!-- Configuració inicial de la pàgina i càrrega dels estils -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MotoGP | Pilots</title>

    <link rel="stylesheet" href="../Css/Styles.css">

    <style>
        .seccio-pilots {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .taula-pilots {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        .taula-pilots th,
        .taula-pilots td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        .taula-pilots th {
            background: #222;
            color: white;
        }

        .formulari-pilot {
            max-width: 550px;
            padding: 20px;
            margin: 25px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .formulari-pilot label {
            display: block;
            margin-top: 12px;
        }

        .formulari-pilot input,
        .formulari-pilot select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }

        .boto-pilot {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            background: #222;
            color: white;
            border: none;
            text-decoration: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .paginacio {
            margin: 25px 0;
            text-align: center;
        }

        .paginacio a,
        .paginacio strong {
            display: inline-block;
            padding: 8px 12px;
            margin: 3px;
        }

        .missatge-error {
            color: #b00020;
        }

        @media (max-width: 650px) {
            .taula-pilots {
                font-size: 13px;
            }

            .taula-pilots th,
            .taula-pilots td {
                padding: 6px;
            }
        }
    </style>
</head>

<body>


<!-- Capçalera amb el logotip, la navegació i les opcions de l'usuari -->
<header class="capçelera">

    <img class="logo"
         src="../Img/Logotipo-MotoGP-de-velocidad-y-color.webp"
         alt="Logotip de MotoGP Fans">

    <nav class="menu" aria-label="Navegació principal">
        <a href="../Html_Si/Principal_Registrat.php">Inici</a>
        <a href="../Html_Si/Fans-Zone.html">Zona de fans</a>
        <a href="../Html_Si/Historial.html">Historial de campions</a>
        <a href="../Html_Si/Circuits.html">Circuits</a>
        <a href="../Controlador/PilotController.php">Pilots</a>
    </nav>

    <?php if ($usuariAutenticat): ?>

    <?php if ($esAdmin): ?>
        <a class="signup" href="../Html_Si/Administracio.php">
            Administració
        </a>
    <?php else: ?>
        <span>
            Benvingut/da, <?= escapar($_SESSION['usuari'] ?? '') ?>
        </span>
    <?php endif; ?>

        <a class="signup" href="../Html_Si/Perfil.php">
            El meu perfil
        </a>

        <a class="signup" href="../Controlador/LogoutController.php">
            Tancar sessió
        </a>

    <?php else: ?>

        <a class="signup" href="../Html_No/Login.php">
            Iniciar sessió
        </a>

    <?php endif; ?>

</header>


<!-- Contingut principal de la gestió de pilots -->
<main class="seccio-pilots">

    <h1>Pilots de MotoGP</h1>

    <p>
        Consulta els pilots i els equips als quals pertanyen.
    </p>

    <?php if ($usuariAutenticat && in_array($accio, ['crear', 'editar'])): ?>

        <h2>
            <?= $accio === 'crear' ? 'Afegir pilot' : 'Editar pilot' ?>
        </h2>

        <?php if (!empty($errors)): ?>
            <div class="missatge-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= escapar($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Formulari per crear o modificar les dades d'un pilot -->
        <form class="formulari-pilot"
              action="../Controlador/PilotController.php"
              method="POST">

            <input type="hidden" name="accio"
                   value="<?= escapar($accio) ?>">

            <?php if ($accio === 'editar'): ?>
                <input type="hidden" name="id"
                       value="<?= escapar($_GET['id'] ?? $_POST['id'] ?? '') ?>">
            <?php endif; ?>

            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom"
                   value="<?= escapar($pilot['nom']) ?>"
                   maxlength="100" required>

            <label for="cognoms">Cognoms:</label>
            <input type="text" id="cognoms" name="cognoms"
                   value="<?= escapar($pilot['cognoms']) ?>"
                   maxlength="100" required>

            <label for="nacionalitat">Nacionalitat:</label>
            <input type="text" id="nacionalitat" name="nacionalitat"
                   value="<?= escapar($pilot['nacionalitat']) ?>"
                   maxlength="60" required>

            <label for="numero">Número:</label>
            <input type="number" id="numero" name="numero"
                   value="<?= escapar($pilot['numero']) ?>"
                   min="0" max="999" required>

            <label for="equip_id">Equip:</label>
            <select id="equip_id" name="equip_id" required>

                <option value="">Selecciona un equip</option>

                <?php foreach ($equips as $equip): ?>

                    <option value="<?= escapar($equip['id']) ?>"
                        <?= (string) $pilot['equip_id'] === (string) $equip['id'] ? 'selected' : '' ?>>

                        <?= escapar($equip['nom']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="boto-pilot">
                <?= $accio === 'crear' ? 'Guardar pilot' : 'Actualitzar pilot' ?>
            </button>

            <a href="../Controlador/PilotController.php"
               class="boto-pilot">
                Cancel·lar
            </a>

        </form>

    <?php else: ?>

        <?php if ($usuariAutenticat): ?>

            <a href="../Controlador/PilotController.php?accio=crear"
               class="boto-pilot">
                + Afegir pilot
            </a>

        <?php endif; ?>

    <?php endif; ?>

    <h2>Llistat de pilots</h2>

    <!-- Formulari per cercar pilots -->
    <form method="GET" action="../Controlador/PilotController.php">

        <label for="cerca">Cercar pilots:</label>

        <input
            type="text"
            id="cerca"
            name="cerca"
            placeholder="Nom, cognoms, nacionalitat, número o equip"
            value="<?= escapar($cerca) ?>"
        >

        <button type="submit" class="boto-pilot">
            Cercar
        </button>

        <a href="../Controlador/PilotController.php" class="boto-pilot">
            Netejar cerca
        </a>

    </form>

    <!-- Formulari per desar una cerca -->
    <?php if ($usuariAutenticat && $cerca !== ''): ?>
        <form method="POST" action="../Controlador/PilotController.php">
            <input type="hidden" name="accio" value="guardar_cerca">
            <input type="hidden" name="terme" value="<?= escapar($cerca) ?>">
            <button type="submit" class="boto-pilot">Desar cerca</button>
        </form>
    <?php endif; ?>

    <!-- Cerques guardades -->
    <?php if ($usuariAutenticat && !empty($cerquesGuardades)): ?>
        <div class="cerques-guardades">
            <h3>Les meves cerques guardades</h3>

            <?php foreach ($cerquesGuardades as $cercaGuardada): ?>
                <div class="cerca-guardada">
                    <a href="../Controlador/PilotController.php?cerca=<?= urlencode($cercaGuardada['terme']) ?>">
                        <?= escapar($cercaGuardada['terme']) ?>
                    </a>

                    <form method="POST" action="../Controlador/PilotController.php">
                        <input type="hidden" name="accio" value="eliminar_cerca">
                        <input type="hidden" name="id_cerca" value="<?= (int) $cercaGuardada['id'] ?>">
                        <button type="submit" class="boto-pilot">Eliminar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Formulari per ordenar els pilots -->
    <form method="GET" action="../Controlador/PilotController.php">

        <input type="hidden" name="cerca" value="<?= escapar($cerca) ?>">


        <label for="ordre">Ordenar per:</label>

        <select name="ordre" id="ordre">
            <option value="numero" <?= $ordre === 'numero' ? 'selected' : '' ?>>
                Número
            </option>

            <option value="nom" <?= $ordre === 'nom' ? 'selected' : '' ?>>
                Nom
            </option>

            <option value="nacionalitat" <?= $ordre === 'nacionalitat' ? 'selected' : '' ?>>
                Nacionalitat
            </option>

            <option value="equip" <?= $ordre === 'equip' ? 'selected' : '' ?>>
                Equip
            </option>
        </select>

        <label for="direccio">Direcció:</label>

        <select name="direccio" id="direccio">
            <option value="ASC" <?= $direccio === 'ASC' ? 'selected' : '' ?>>
                Ascendent
            </option>

            <option value="DESC" <?= $direccio === 'DESC' ? 'selected' : '' ?>>
                Descendent
            </option>
        </select>

        <label for="quantitat">Pilots per pàgina:</label>

        <select name="quantitat" id="quantitat">
            <option value="5" <?= $pilotsPerPagina === 5 ? 'selected' : '' ?>>5</option>
            <option value="10" <?= $pilotsPerPagina === 10 ? 'selected' : '' ?>>10</option>
            <option value="15" <?= $pilotsPerPagina === 15 ? 'selected' : '' ?>>15</option>
            <option value="20" <?= $pilotsPerPagina === 20 ? 'selected' : '' ?>>20</option>
        </select>

        <button type="submit" class="boto-pilot">
            Ordenar
        </button>

    </form>

    <?php if (empty($pilots)): ?>

        <p>Encara no hi ha pilots registrats.</p>

    <?php else: ?>

        <!-- Taula amb les dades dels pilots i les accions disponibles -->
        <table class="taula-pilots">

            <thead>
                <tr>
                    <th>Número</th>
                    <th>Nom</th>
                    <th>Nacionalitat</th>
                    <th>Equip</th>
                    <th>Creat per</th>

                    <?php if ($esAdmin): ?>
                        <th>Propietari</th>
                    <?php endif; ?>

                    <?php if ($usuariAutenticat): ?>
                        <th>Accions</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($pilots as $pilotLlistat): ?>

                    <tr>
                        <td><?= escapar($pilotLlistat['numero']) ?></td>

                        <td>
                            <?= escapar($pilotLlistat['nom'] . ' ' . $pilotLlistat['cognoms']) ?>
                        </td>

                        <td><?= escapar($pilotLlistat['nacionalitat']) ?></td>

                        <td><?= escapar($pilotLlistat['equip']) ?></td>

                        <td>
                            <?php if ($usuariAutenticat): ?>
                                <?= escapar($pilotLlistat['creador']) ?>
                            <?php else: ?>
                                Anònim
                            <?php endif; ?>
                        </td>

                        <?php if ($esAdmin): ?>
                            <td>
                                <?php if (
                                        (int) $pilotLlistat['reasignable'] === 1 ||
                                        (int) $pilotLlistat['user_id'] === $usuariId
                                ): ?>
                                    <form action="../Controlador/PilotController.php" method="POST">
                                        <input type="hidden" name="accio" value="reassignar">
                                        <input type="hidden" name="id"
                                               value="<?= escapar($pilotLlistat['id']) ?>">

                                        <select name="nou_usuari_id" required>
                                            <?php foreach ($usuarisDisponibles as $usuariDisponible): ?>
                                                <option
                                                    value="<?= escapar($usuariDisponible['id']) ?>"
                                                    <?= (int) $usuariDisponible['id'] === (int) $pilotLlistat['user_id'] ? 'selected' : '' ?>>
                                                    <?= escapar($usuariDisponible['usuari']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                        <button type="submit">Reassignar</button>
                                    </form>
                                <?php else: ?>
                                    No disponible
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>

                        <?php if ($usuariAutenticat): ?>

                            <td>

                                <?php if ($esAdmin || (int) $pilotLlistat['user_id'] === $usuariId): ?>

                                    <a class="boto-pilot"
                                       href="../Controlador/PilotController.php?accio=editar&id=<?= escapar($pilotLlistat['id']) ?>">
                                        Editar
                                    </a>

                                    <form action="../Controlador/PilotController.php"
                                          method="POST"
                                          style="display:inline;">

                                        <input type="hidden" name="accio"
                                               value="eliminar">

                                        <input type="hidden" name="id"
                                               value="<?= escapar($pilotLlistat['id']) ?>">

                                        <button type="submit" class="boto-pilot"
                                                onclick="return confirm('Vols eliminar aquest pilot?')">
                                            Eliminar
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span>No tens permisos</span>

                                <?php endif; ?>

                            </td>

                        <?php endif; ?>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <!-- Navegació entre les diferents pàgines del llistat -->
    <nav class="paginacio" aria-label="Paginació de pilots">

        <?php if ($pagina > 1): ?>

            <a href="?pagina=<?= $pagina - 1 ?>&ordre=<?= urlencode($ordre) ?>&direccio=<?= urlencode($direccio) ?>&quantitat=<?= $pilotsPerPagina ?>&cerca=<?= urlencode($cerca) ?>">
                Anterior
            </a>

        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPagines; $i++): ?>

            <?php if ($i === $pagina): ?>

                <strong aria-current="page"><?= $i ?></strong>

            <?php else: ?>

                <a href="?pagina=<?= $i ?>&ordre=<?= urlencode($ordre) ?>&direccio=<?= urlencode($direccio) ?>&quantitat=<?= $pilotsPerPagina ?>&cerca=<?= urlencode($cerca) ?>"><?= $i ?></a>

            <?php endif; ?>

        <?php endfor; ?>

        <?php if ($pagina < $totalPagines): ?>

            <a href="?pagina=<?= $pagina + 1 ?>&ordre=<?= urlencode($ordre) ?>&direccio=<?= urlencode($direccio) ?>&quantitat=<?= $pilotsPerPagina ?>&cerca=<?= urlencode($cerca) ?>">
                Següent
            </a>

        <?php endif; ?>

    </nav>

</main>


<!-- Peu de pàgina amb la informació del projecte -->
<footer class="peu-pagina">

    <div class="peu-contingut">
        <h2>MotoGP Fans</h2>
        <p>Gestió de pilots de MotoGP</p>
    </div>

    <p class="copyright">
        © 2026 MotoGP Fans - Tots els drets reservats
    </p>

</footer>

</body>
</html>
