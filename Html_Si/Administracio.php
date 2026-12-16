
<?php




/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: Administracio.php
 * Descripció: Mostra el panell d'administració
 * i permet gestionar els comptes d'usuari.
 */



// Recuperar la sessió automàticament
require_once __DIR__ . '/../Config/RecordarSessio.php';

// Incloure el controlador d'administració
require_once __DIR__ . '/../Controlador/AdminController.php';

// Recuperar el missatge
$missatgeAdmin = $_SESSION['missatge_admin'] ?? '';
unset($_SESSION['missatge_admin']);

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Administració de MotoGP Fans">
    <title>MotoGP | Administració</title>
    <link rel="stylesheet" href="../Css/Styles.css">
</head>

<body>

    <a href="#contenido" class="saltar-contenido">
        Salta al contingut principal
    </a>

    <?php if ($missatgeAdmin !== ''): ?>
        <script>
            alert(<?= json_encode($missatgeAdmin) ?>);
        </script>
    <?php endif; ?>

    <header class="capçelera">

        <img class="logo" src="../Img/Logotipo-MotoGP-de-velocidad-y-color.webp"
            alt="Logotip de MotoGP Fans">

        <nav class="menu" aria-label="Navegació principal">
            <a href="./Principal_Registrat.php">Inici</a>
            <a href="./Perfil.php">Mi perfil</a>
            <a href="../Controlador/LogoutController.php">Tancar sessió</a>
        </nav>

    </header>

    <main id="contenido" class="contenido-principal" tabindex="-1">

        <section class="panell-administracio">
            <div class="administracio-capcalera">
                <span class="administracio-etiqueta">PANELL DE CONTROL</span>
                <h1>Administració d'usuaris</h1>
                <p>Des d'aquesta pàgina pots consultar i gestionar els usuaris registrats.</p>
            </div>

            <div class="taula-usuaris-contenidor">
                <table class="taula-usuaris">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom d'usuari</th>
                            <th>Correu electrònic</th>
                            <th>Rol</th>
                            <th>Accions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($usuaris as $usuari): ?>

                            <tr>
                                <td><?= htmlspecialchars($usuari['id'], ENT_QUOTES, 'UTF-8') ?></td>

                                <td><?= htmlspecialchars($usuari['usuari'], ENT_QUOTES, 'UTF-8') ?></td>

                                <td><?= htmlspecialchars($usuari['correu'], ENT_QUOTES, 'UTF-8') ?></td>

                                <td><?= htmlspecialchars($usuari['rol'], ENT_QUOTES, 'UTF-8') ?></td>

                                <td>

                                    <?php if ((int) $usuari['id'] !== (int) $_SESSION['user_id']): ?>

                                        <form action="../Controlador/AdminController.php" method="POST"
                                            onsubmit="return confirm('Segur que vols eliminar aquest usuari?');">

                                            <input type="hidden" name="id"
                                                value="<?= (int) $usuari['id'] ?>">

                                            <button type="submit" name="eliminar">
                                                Eliminar
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span>El teu compte</span>

                                    <?php endif; ?>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <footer class="peu-pagina">

        <div class="peu-contingut">
            <h2>MotoGP Fans</h2>
        </div>

        <p class="copyright">
            © 2026 MotoGP Fans - Tots els drets reservats
        </p>

    </footer>

</body>
</html>
