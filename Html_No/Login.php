<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: Login.php
 * Descripció: Mostra el formulari d'inici de sessió
 * i les opcions d'autenticació social.
 */


// Iniciar la sessió
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Comprovar si cal mostrar el reCAPTCHA
$mostrarRecaptcha = isset($_SESSION['intentos_login']) &&
                    $_SESSION['intentos_login'] >= 3;

// Recuperar el mensaje de error del inicio de sesión
$missatgeLogin = $_SESSION['missatge_login'] ?? '';
unset($_SESSION['missatge_login']);

// Carregar les claus de Google reCAPTCHA
require_once __DIR__ . '/../Config/recaptcha.php';

?>


<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Fan Zone">
    <title>MotoGP Fans | Iniciar sessió</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    @media (forced-colors: active) {

        button,
        a,
        input {
            forced-color-adjust: auto;
            border: 1px solid ButtonText;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid Highlight;
            outline-offset: 4px;
        }

        input {
            color: FieldText;
            background-color: Field;
        }
    }
</style>
</head>

<body class="m-0 min-h-screen bg-[#087CA7] font-sans text-white">
    <main class="mx-auto flex w-full max-w-[1920px] flex-col items-center gap-8 px-4 py-8 sm:gap-10 sm:px-5 sm:py-10 lg:flex-row lg:items-start lg:justify-center lg:gap-0 lg:px-0 lg:pt-[80px]">

        <section class="w-full max-w-[613px] text-center lg:mr-[40px] lg:mt-[109px] lg:text-left">

            <img src="../Img/Logotip_Sessio.webp" alt="Logotip de MotoGP Fans"
                class="mx-auto mb-8 block h-[120px] w-[320px] max-w-full object-contain object-center lg:mx-0 lg:object-left">

            <h1 class="mb-5 text-[30px] font-bold text-[#ffffff] sm:text-4xl md:text-5xl">
                Benvingut de nou
            </h1>

            <p class="mx-auto max-w-[613px] text-base leading-relaxed text-white lg:mx-0 sm:text-lg">
            Inicia sessió per gaudir de totes les funcions
            de MotoGP Fans.
            </p>

            <a href="../Index.html"
                class="mt-6 inline-block rounded-lg bg-white px-5 py-3 font-bold text-[#064D68] underline hover:bg-[#EAF8FC] focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-4 focus-visible:ring-2 focus-visible:ring-white">
                Tornar a l'inici
            </a>

        </section>

        <div class="hidden w-[2.5px] self-stretch shrink-0 bg-[#55C5E9] lg:mr-[40px] lg:block" aria-hidden="true">
        </div>

        <section class="w-full max-w-[650px] rounded-2xl bg-[#55C5E9] p-5 shadow-xl sm:rounded-[30px] sm:p-8 md:p-10 lg:max-w-[700px] lg:rounded-[35px] lg:px-12 lg:py-10"
            aria-labelledby="titol-login">

            <h2 id="titol-login" class="mb-8 text-center text-2xl font-bold text-[#000000] sm:text-3xl">
                Iniciar sessió
            </h2>

            <?php if ($missatgeLogin !== ''): ?>
                <div role="alert" class="mb-6 rounded-xl border-2 border-red-700 bg-red-100 p-4 text-center font-semibold text-red-900">
                    <?php echo htmlspecialchars($missatgeLogin); ?>
                </div>
            <?php endif; ?>

            <form class="flex flex-col gap-5 sm:gap-6" action="../Controlador/AuthController.php" method="POST">

                <input type="hidden" name="accio" value="login">

                <div class="flex flex-col gap-2">
                    <label for="usuari" class="font-semibold text-[#064D68]">
                        Nom d'usuari
                    </label>

                    <input id="usuari" name="usuari" type="text" placeholder="Escriu el teu nom d'usuari"
                        autocomplete="username" required
                        class="h-[58px] w-full rounded-xl border-2 border-[#087CA7] bg-[#EAF8FC] px-4 text-base text-[#20242A] outline-none transition placeholder:text-gray-500 focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-2 focus-visible:ring-2 focus-visible:ring-white sm:h-[64px]">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="contrasenya" class="font-semibold text-[#064D68]">
                        Contrasenya
                    </label>

                    <input id="contrasenya" name="contrasenya" type="password" placeholder="Escriu la teva contrasenya"
                        autocomplete="current-password" required
                        class="h-[58px] w-full rounded-xl border-2 border-[#087CA7] bg-[#EAF8FC] px-4 text-base text-[#20242A] outline-none transition placeholder:text-gray-500 focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-2 focus-visible:ring-2 focus-visible:ring-white sm:h-[64px]">
                </div>
                
                <div class="flex items-center gap-3">
                    <input
                        id="recordar"
                        name="recordar"
                        type="checkbox"
                        value="1"
                        class="h-5 w-5 cursor-pointer accent-[#087CA7]"
                    >

                    <label for="recordar" class="cursor-pointer font-semibold text-[#064D68]">
                        Recordar-me
                    </label>
                </div>
                <?php if ($mostrarRecaptcha): ?>
                
                    <div class="flex justify-center">
                        <div class="g-recaptcha"
                             data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>">
                        </div>
                    </div>
                
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                
                <?php endif; ?>
                <button type="submit"
                    class="mt-2 flex min-h-[66px] w-full items-center justify-center rounded-xl bg-[#FFB800] px-6 py-4 text-lg font-bold text-black transition hover:bg-[#E5A600] focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-black focus-visible:ring-2 focus-visible:ring-white active:scale-[0.99] sm:min-h-[76px]">
                    Iniciar sessió
                </button>
                
                
                <div class="mt-2 flex items-center justify-center gap-6">
                                
                    <!-- Inici de sessió amb GitHub -->
                    <a href="../Controlador/oauth/github.php"
                        aria-label="Iniciar sessió amb GitHub"
                        title="Iniciar sessió amb GitHub"
                        class="flex h-[65px] w-[65px] items-center justify-center rounded-full bg-[#24292F] shadow-md transition hover:scale-110 hover:bg-[#3A4149] focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-4">
                                
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            class="h-9 w-9"
                            fill="white"
                            aria-hidden="true">
                            <path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.53v-2.05c-3.1.67-3.76-1.32-3.76-1.32-.5-1.3-1.24-1.65-1.24-1.65-1.01-.7.08-.69.08-.69 1.12.08 1.71 1.15 1.71 1.15.99 1.7 2.59 1.21 3.22.93.1-.72.39-1.21.7-1.49-2.48-.28-5.09-1.24-5.09-5.53 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.95 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.55 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.53.23 2.67.11 2.95.72.78 1.15 1.78 1.15 3 0 4.3-2.61 5.25-5.1 5.53.4.35.76 1.03.76 2.08V22c0 .29.2.63.77.52A11.1 11.1 0 0 0 12 .9Z"/>
                        </svg>
                    </a>
                                
                    <!-- Inici de sessió amb Google -->
                    <a href="../Controlador/oauth/google.php"
                        aria-label="Iniciar sessió amb Google"
                        title="Iniciar sessió amb Google"
                        class="flex h-[65px] w-[65px] items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110 hover:bg-[#E8EAED] focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-4">
                                
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 48 48"
                            class="h-9 w-9"
                            aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.98 6.19c4.66-4.3 6.82-10.63 6.82-17.84Z"/>
                            <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a24 24 0 0 0 0 21.56l7.98-6.19Z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.81l-7.98-6.19c-2.22 1.5-5.06 2.4-7.93 2.4-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z"/>
                        </svg>
                    </a>
                                
                </div>


                <div class="text-center">
                    <a href="RecuperarContrasenya.html"
                        class="font-semibold text-[#064D68] underline decoration-2 underline-offset-4 transition hover:text-black">
                        He oblidat la contrasenya
                    </a>
                </div>

                <p class="text-center text-sm text-[#064D68] sm:text-base">
                    Encara no tens un compte?

                    <strong>
                        <a href="Registre.php"
                            class="font-bold text-[#064D68] underline decoration-2 underline-offset-4 transition hover:text-black focus-visible:outline-3 focus-visible:outline-black focus-visible:outline-offset-2">
                            Registra't
                        </a>
                    </strong>
                </p>

            </form>

        </section>

    </main>

</body>
</html>
