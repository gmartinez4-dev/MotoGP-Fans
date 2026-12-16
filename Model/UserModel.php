
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: UserModel.php
 * Descripció: Gestiona les operacions de la base de dades
 * relacionades amb els usuaris, les sessions i les cerques.
 */


class UserModel {

    private PDO $connexio;

    public function __construct(PDO $connexio) {
        $this->connexio = $connexio;
    }

    // Comprovar si existeix l'usuari o el correu
    public function existeixUsuari(string $usuari, string $correu): array|false {

        $sql = "SELECT id FROM usuaris
                WHERE usuari = :usuari OR correu = :correu";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':usuari' => $usuari,
            ':correu' => $correu
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar un usuari
    public function registrarUsuari(string $usuari, string $correu, string $contrasenya, ?string $data): bool {

        $sql = "INSERT INTO usuaris
                (usuari, correu, contrasenya, data_naixement)
                VALUES (:usuari, :correu, :contrasenya, :data)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':usuari' => $usuari,
            ':correu' => $correu,
            ':contrasenya' => $contrasenya,
            ':data' => $data
        ]);
    }

    // Buscar usuari per nom
    public function obtenirUsuari(string $usuari): array|false {

        $sql = "SELECT * FROM usuaris WHERE usuari = :usuari";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([':usuari' => $usuari]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Guardar un token de recordatori
    public function guardarToken(int $usuariId, string $selector, string $tokenHash, string $caducitat): bool {

        $sql = "INSERT INTO remember_tokens
                (user_id, selector, token_hash, expires_at)
                VALUES (:user_id, :selector, :token_hash, :expires_at)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':user_id' => $usuariId,
            ':selector' => $selector,
            ':token_hash' => $tokenHash,
            ':expires_at' => $caducitat
        ]);
    }

    // Buscar un token pel selector
    public function obtenirToken(string $selector): array|false {

        $sql = "SELECT * FROM remember_tokens
                WHERE selector = :selector
                AND expires_at > NOW()";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':selector' => $selector
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar un token
    public function eliminarToken(string $selector): bool {

        $sql = "DELETE FROM remember_tokens
                WHERE selector = :selector";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':selector' => $selector
        ]);
    }

    // Buscar usuari per ID
    public function obtenirUsuariPerId(int $id): array|false {

        $sql = "SELECT id, usuari FROM usuaris
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);

        $consulta->execute([
            ':id' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Obtenir totes les dades d'un usuari pel seu ID
    public function obtenirPerfil(int $id): array|false {

        $sql = "SELECT id, usuari, correu, data_naixement, foto_perfil, rol
                FROM usuaris
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':id' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Actualitzar les dades del perfil
    public function actualitzarPerfil(int $id, string $usuari, string $correu, ?string $data): bool {

        $sql = "UPDATE usuaris
                SET usuari = :usuari,
                    correu = :correu,
                    data_naixement = :data
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':usuari' => $usuari,
            ':correu' => $correu,
            ':data' => $data,
            ':id' => $id
        ]);
    }

    // Comprovar si el nom o el correu pertanyen a un altre usuari
    public function existeixAltreUsuari(string $usuari, string $correu, int $id): array|false {

        $sql = "SELECT id FROM usuaris
                WHERE (usuari = :usuari OR correu = :correu)
                AND id != :id";

        $consulta = $this->connexio->prepare($sql);

        $consulta->execute([
            ':usuari' => $usuari,
            ':correu' => $correu,
            ':id' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Actualitzar la fotografia del perfil
    public function actualitzarFotoPerfil(int $id, string $foto): bool {

        $sql = "UPDATE usuaris
                SET foto_perfil = :foto
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':foto' => $foto,
            ':id' => $id
        ]);
    }

    // Obtenir tots els usuaris
    public function obtenirTotsUsuaris(): array {

        $sql = "SELECT id, usuari, correu, rol
                FROM usuaris
                ORDER BY id ASC";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar un usuari i transferir els seus pilots a l'administrador
    public function eliminarUsuari(int $id, int $idAdmin): bool {

        try {
            // Iniciar una transacció
            $this->connexio->beginTransaction();

            // Transferir els pilots a l'administrador
            $sql = "UPDATE pilots
                    SET user_id = :id_admin,
                        reasignable = 1
                    WHERE user_id = :id";

            $consulta = $this->connexio->prepare($sql);
            $consulta->execute([
                ':id_admin' => $idAdmin,
                ':id' => $id
            ]);

            // Eliminar els tokens de recordatori de l'usuari
            $sql = "DELETE FROM remember_tokens
                    WHERE user_id = :id";

            $consulta = $this->connexio->prepare($sql);
            $consulta->execute([
                ':id' => $id
            ]);

            // Eliminar l'usuari
            $sql = "DELETE FROM usuaris
                    WHERE id = :id";

            $consulta = $this->connexio->prepare($sql);
            $consulta->execute([
                ':id' => $id
            ]);

            // Confirmar els canvis
            $this->connexio->commit();

            return true;

        } catch (PDOException $e) {

            // Desfer els canvis si hi ha algun error
            if ($this->connexio->inTransaction()) {
                $this->connexio->rollBack();
            }

            return false;
        }
    }

    // Guardar una cerca de l'usuari
    public function guardarCerca(int $usuariId, string $terme): bool {

        $sql = "INSERT INTO cerques_guardades (user_id, terme)
                VALUES (:user_id, :terme)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':user_id' => $usuariId,
            ':terme' => $terme
        ]);
    }

    // Obtenir les cerques guardades d'un usuari
    public function obtenirCerquesGuardades(int $usuariId): array {

        $sql = "SELECT id, terme, data_creacio
                FROM cerques_guardades
                WHERE user_id = :user_id
                ORDER BY data_creacio DESC";

        $consulta = $this->connexio->prepare($sql);

        $consulta->execute([
            ':user_id' => $usuariId
        ]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar una cerca guardada
    public function eliminarCercaGuardada(int $id, int $usuariId): bool {

        $sql = "DELETE FROM cerques_guardades
                WHERE id = :id AND user_id = :user_id";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':id' => $id,
            ':user_id' => $usuariId
        ]);
    }

    // Comprovar si existeix un usuari pel seu correu
    public function userExistsByEmail(string $correu): array|false {

        $sql = "SELECT id FROM usuaris
                WHERE correu = :correu";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':correu' => $correu
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Registrar un usuari nou mitjançant una xarxa social
    public function insertNewSocialUser(string $usuari, string $correu, string $proveidor, string $socialId): bool {

        $sql = "INSERT INTO usuaris
                (usuari, correu, contrasenya, data_naixement, social_provider, social_id)
                VALUES (:usuari, :correu, NULL, NULL, :proveidor, :social_id)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':usuari' => $usuari,
            ':correu' => $correu,
            ':proveidor' => $proveidor,
            ':social_id' => $socialId
        ]);
    }

    // Obtenir el proveidor social d'un usuari
    public function getUserSocialProvider(int $id): ?string {

        $sql = "SELECT social_provider FROM usuaris
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':id' => $id
        ]);

        $resultat = $consulta->fetch(PDO::FETCH_ASSOC);

        return $resultat ? $resultat['social_provider'] : null;
    }

    // Obtenir l'identificador del compte social d'un usuari
    public function getUserSocialId(int $id): ?string {

        $sql = "SELECT social_id FROM usuaris
                WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':id' => $id
        ]);

        $resultat = $consulta->fetch(PDO::FETCH_ASSOC);

        return $resultat ? $resultat['social_id'] : null;
    }
}
