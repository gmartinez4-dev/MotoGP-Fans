# MotoGP Fans

## 1. Descripció del projecte

El projecte **MotoGP Fans** és una aplicació web desenvolupada amb PHP, HTML, CSS i JavaScript, que permet consultar i gestionar informació relacionada amb el món de MotoGP.

L'aplicació disposa de diferents funcionalitats segons el tipus d'usuari:

- **Usuaris no registrats:** poden accedir a les pàgines públiques i consultar la informació disponible.
- **Usuaris registrats:** poden iniciar sessió, gestionar el seu perfil i utilitzar les funcionalitats disponibles per als usuaris autenticats.
- **Administradors:** disposen d'un apartat d'administració per gestionar els usuaris i determinades dades de l'aplicació.

El projecte utilitza una base de dades MySQL per emmagatzemar la informació i PHP amb PDO per gestionar les consultes de manera segura.

També incorpora diferents mecanismes d'autenticació, com ara l'inici de sessió tradicional i l'autenticació mitjançant Google i GitHub amb la biblioteca HybridAuth.

## 2. Funcionalitats principals

### Registre d'usuaris

L'aplicació permet crear comptes nous mitjançant un formulari de registre.

Durant el registre es comproven les dades introduïdes i es valida que el nom d'usuari i el correu electrònic no estiguin registrats prèviament.

Les contrasenyes s'emmagatzemen de manera segura mitjançant les funcions de hash de PHP.

### Inici de sessió

Els usuaris registrats poden iniciar sessió mitjançant el seu nom d'usuari i contrasenya.

El sistema comprova les credencials amb `password_verify()` i crea una sessió per mantenir l'usuari autenticat.

També s'ha implementat l'opció **Remember me**, que permet recordar la sessió de l'usuari mitjançant un sistema de tokens.

### Recuperació automàtica de la sessió

L'aplicació permet recuperar la sessió de l'usuari quan aquest ha seleccionat l'opció de recordar la sessió.

Els tokens es gestionen mitjançant la taula `remember_tokens` de la base de dades.

### Protecció amb reCAPTCHA

Després de tres intents d'inici de sessió incorrectes, el sistema activa la verificació reCAPTCHA.

Aquesta mesura ajuda a evitar intents automatitzats d'accés als comptes.

### Inici de sessió amb xarxes socials (HybridAuth)

S'ha implementat la biblioteca **HybridAuth** per permetre als usuaris iniciar sessió mitjançant serveis externs d'autenticació.

Actualment, l'aplicació permet iniciar sessió amb:

- Google.
- GitHub.

Quan un usuari selecciona un proveïdor, és redirigit a la plataforma corresponent per autenticar-se. Un cop autoritzat l'accés, HybridAuth recupera les dades del perfil social, com ara el nom, el correu electrònic i l'identificador del compte.

El funcionament és el següent:

- Si el correu electrònic ja existeix a la base de dades i està verificat pel proveïdor, es pot iniciar sessió amb el compte existent.
- Si el correu no existeix, es crea un compte nou a la base de dades.
- Si el proveïdor no pot verificar el correu electrònic, no es permet utilitzar-lo per accedir a un compte existent.
- Els comptes socials no necessiten una contrasenya pròpia dins de l'aplicació.
- Els comptes registrats de manera tradicional continuen funcionant amb el seu sistema d'autenticació.

Les credencials OAuth de cada proveïdor es guarden al fitxer `Config/social-auth.php`, protegit per evitar-ne l'accés directe des del navegador.

La biblioteca s'instal·la mitjançant Composer i es carrega amb `vendor/autoload.php`. La lògica comuna d'autenticació es troba a `Controlador/social-auth-common.php`, mentre que cada proveïdor té el seu propi controlador dins de `Controlador/oauth/`.

**Justificació:** HybridAuth permet centralitzar l'autenticació amb diferents serveis externs i simplifica la gestió dels comptes socials.

### Gestió del perfil

Els usuaris autenticats poden accedir al seu perfil i modificar les dades personals disponibles.

També poden gestionar la seva informació i la fotografia de perfil.

### Gestió de pilots

L'aplicació permet consultar la informació dels pilots de MotoGP.

Els pilots estan emmagatzemats a la taula `pilots` i relacionats amb els equips corresponents.

Quan s'elimina un usuari que havia creat pilots, aquests poden ser reasignats a l'administrador perquè no quedin sense un propietari vàlid.

Aquesta reasignació només s'aplica als pilots que pertanyien a l'usuari eliminat.

L'administrador podra reassignar els pilots que estan en el seu poder, una vegada reasignats ja no els podra tocar.

### Gestió d'equips

L'aplicació disposa d'informació dels equips de MotoGP, emmagatzemada a la taula `equips`.

### Cerca de pilots

S'ha incorporat un sistema de cerca per facilitar la localització de pilots.

Els usuaris poden introduir termes de cerca per trobar la informació que necessiten.

### Cerques guardades

L'aplicació permet guardar cerques perquè els usuaris puguin recuperar-les posteriorment.

Aquestes cerques es gestionen mitjançant la taula `cerques_guardades`.

### Ordenació de resultats

S'ha implementat l'ordenació dels resultats en ordre ascendent (ASC) i descendent (DESC), segons el criteri disponible.

### Administració

Els usuaris amb rol d'administrador disposen d'un apartat específic per gestionar els comptes d'usuari.

Entre les funcionalitats disponibles hi ha la gestió i eliminació d'usuaris.

## 3. Gestió de sessions i cookies

El projecte utilitza sessions PHP per controlar l'autenticació dels usuaris.

Les dades principals de la sessió són:

- `user_id`: identificador de l'usuari autenticat.
- `usuari`: nom de l'usuari autenticat.

Quan un usuari inicia sessió correctament, es regenera l'identificador de sessió mitjançant `session_regenerate_id(true)` per millorar la seguretat.

També s'utilitzen cookies i tokens per implementar la funcionalitat de recordar la sessió.

## 4. Base de dades

La base de dades utilitzada pel projecte s'anomena:

`pagina_motogp`

Està desenvolupada amb MySQL i conté les taules principals següents:

| Taula | Funció |
|---|---|
| `usuaris` | Emmagatzema els comptes dels usuaris, les dades personals i la informació d'autenticació. |
| `pilots` | Emmagatzema la informació dels pilots. |
| `equips` | Emmagatzema la informació dels equips. |
| `remember_tokens` | Gestiona els tokens per recordar les sessions. |
| `cerques_guardades` | Emmagatzema les cerques guardades pels usuaris. |

La taula `usuaris` incorpora camps per gestionar l'autenticació tradicional i social:

- `contrasenya`: pot ser nul·la en els comptes creats mitjançant xarxes socials.
- `social_provider`: identifica el proveïdor social.
- `social_id`: identifica el compte de l'usuari dins del proveïdor.

Els camps `social_provider` i `social_id` disposen d'una restricció d'unicitat conjunta per evitar duplicacions del mateix compte social.

La connexió amb la base de dades es realitza mitjançant PDO des del fitxer `Config/conexio.php`.

### Importació de la base de dades

Per configurar la base de dades:

1. Obrir phpMyAdmin.
2. Crear o seleccionar la base de dades `Pagina_MotoGP`.
3. Importar el fitxer SQL proporcionat amb el projecte.
4. Comprovar que s'han creat correctament les taules.

**Fitxer SQL:** cal indicar aquí el nom exacte del fitxer d'exportació de la base de dades.

## 5. Estructura del projecte

L'aplicació està organitzada en diferents directoris per separar la configuració, els models, els controladors i les vistes.

Pagina_MGP/
│
├── Config/
│   ├── conexio.php
│   ├── RecordarSessio.php
│   ├── social-auth.php
│   └── ...
│
├── Controlador/
│   ├── AuthController.php
│   ├── PilotController.php
│   ├── AdminController.php
│   ├── PerfilController.php
│   ├── LogoutController.php
│   ├── social-auth-common.php
│   └── oauth/
│       ├── github.php
│       └── google.php
│
├── Model/
│   ├── UserModel.php
│   ├── PilotModel.php
│   └── ...
│
├── Html_No/
│   └── Login.php
│
├── Html_Si/
│   ├── Principal_Registrat.php
│   ├── Pilots.php
│   ├── Perfil.php
│   └── Administracio.php
│
├── vendor/
│   └── ...
│
├── .htaccess
├── composer.json
├── composer.lock
└── ...


**Nota:** l'estructura anterior mostra els directoris i fitxers principals. També hi ha altres fitxers necessaris per al funcionament de l'aplicació.

## 6. Seguretat

S'han implementat diferents mesures per protegir l'aplicació i les dades dels usuaris.

### Consultes preparades amb PDO

Les consultes a la base de dades utilitzen sentències preparades amb paràmetres per reduir el risc d'injeccions SQL.

### Protecció de contrasenyes

Les contrasenyes es processen amb les funcions natives de PHP:

- `password_hash()`: genera el hash de la contrasenya.
- `password_verify()`: comprova la contrasenya introduïda.

Les contrasenyes no s'emmagatzemen en text pla.

### Validació i escapament de dades

Les dades rebudes dels formularis es validen abans de processar-les.

Per mostrar dades introduïdes pels usuaris s'utilitza `htmlspecialchars()` per reduir el risc d'atacs XSS.

### Control d'accés

Les pàgines privades comproven que l'usuari tingui una sessió iniciada.

Les funcionalitats d'administració també comproven que l'usuari tingui el rol corresponent.

### Protecció de fitxers amb .htaccess

S'ha configurat el fitxer `.htaccess` per aplicar diferents mesures de seguretat:

- Desactivar la visualització del contingut dels directoris amb `Options -Indexes`.
- Bloquejar l'accés directe a fitxers sensibles de configuració.
- Bloquejar l'accés als fitxers ocults.
- Evitar l'accés directe al directori `vendor`.
- Afegir capçaleres HTTP de seguretat.

Entre les capçaleres configurades hi ha:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`

## 7. Instal·lació i configuració

Per executar el projecte en un entorn local cal disposar de:

- XAMPP.
- Apache.
- PHP.
- MySQL o MariaDB.
- Composer.

### Passos d'instal·lació

1. Copiar el projecte dins del directori `htdocs` de XAMPP.
2. Iniciar els serveis Apache i MySQL.
3. Crear la base de dades `Pagina_MotoGP` des de phpMyAdmin.
4. Importar el fitxer SQL de la base de dades.
5. Revisar la configuració de connexió a `Config/conexio.php`.
6. Instal·lar les dependències de Composer des del directori principal del projecte:


composer install


7. Configurar les credencials OAuth de Google i GitHub a `Config/social-auth.php`.
8. Comprovar que les URL de retorn configurades als proveïdors OAuth coincideixen amb les del projecte.
9. Accedir a l'aplicació des del navegador.

URL local:

http://localhost/Diseny/Pagina_MGP/


### Credencials OAuth

Per utilitzar l'inici de sessió amb Google i GitHub cal crear les aplicacions OAuth corresponents i configurar les credencials al fitxer `Config/social-auth.php`.

Aquest fitxer no s'ha de publicar ni compartir perquè conté informació privada.

## 8. Compte d'administrador

L'aplicació disposa d'un compte d'administrador per gestionar els usuaris i les funcionalitats administratives.

El compte s'ha creat mitjançant el formulari de registre habitual. Posteriorment, s'ha modificat el camp `rol` de la taula `usuaris` a través de phpMyAdmin per assignar-li els permisos d'administrador.

- **Usuari:** `admin`
- **Correu electrònic:** `admin@motogpfans.local`
- **Contrasenya:** `MotoGP2026!`

La contrasenya s'emmagatzema a la base de dades mitjançant `password_hash()`.

El fitxer SQL inclou aquest compte d'administrador i diversos comptes ficticis per facilitar les proves de l'aplicació.

**Contrasenya dels comptes de demostració:** `MotoGP2026!`

## 9. Control de versions amb Git

El projecte utilitza Git per controlar els canvis del codi font i mantenir un historial de versions.

El repositori remot del projecte es troba a:

[Afegir aquí l'enllaç del repositori Git]

## 10. Autor

Projecte desenvolupat per **Gerard Martínez** com a part del cicle formatiu de Desenvolupament d'Aplicacions Web (DAW).

