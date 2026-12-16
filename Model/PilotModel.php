
<?php


/*
 * Projecte: MotoGP Fans
 * Autor: Gerard Martínez
 * Fitxer: PilotModel.php
 * Descripció: Gestiona les operacions de la base de dades
 * relacionades amb els pilots i els equips.
 */


class PilotModel {

    private $connexio;

    public function __construct($connexio) {
        $this->connexio = $connexio;
    }

    
    // Comptar els pilots segons la cerca
    public function obtenirTotalPilots($cerca = '') {

        $sql = "SELECT COUNT(*)
                FROM pilots
                INNER JOIN equips
                    ON pilots.equip_id = equips.id";

        if ($cerca !== '') {
            $sql .= " WHERE (
                        pilots.nom LIKE :nom
                        OR pilots.cognoms LIKE :cognoms
                        OR pilots.nacionalitat LIKE :nacionalitat
                        OR CAST(pilots.numero AS CHAR) LIKE :numero
                        OR equips.nom LIKE :equip
                      )";
        }

        $consulta = $this->connexio->prepare($sql);

        if ($cerca !== '') {
            $cercaSQL = '%' . $cerca . '%';

            $consulta->execute([
                ':nom' => $cercaSQL,
                ':cognoms' => $cercaSQL,
                ':nacionalitat' => $cercaSQL,
                ':numero' => $cercaSQL,
                ':equip' => $cercaSQL
            ]);
        } else {
            $consulta->execute();
        }

        return (int) $consulta->fetchColumn();
    }


    
    // Obtenir pilots amb paginacio, ordenacio i cerca
    public function obtenirPilotsOrdenats($limit, $offset, $ordre, $direccio, $cerca = '') {
    
        // Camps permesos per ordenar
        $camps = [
            'numero' => 'pilots.numero',
            'nom' => 'pilots.nom',
            'nacionalitat' => 'pilots.nacionalitat',
            'equip' => 'equips.nom'
        ];
    
        // Comprovar el camp i la direccio
        if (!isset($camps[$ordre])) {
            $ordre = 'numero';
        }
    
        if (!in_array($direccio, ['ASC', 'DESC'], true)) {
            $direccio = 'ASC';
        }
    
        $campOrdenacio = $camps[$ordre];
    
        $sql = "SELECT
                    pilots.id,
                    pilots.nom,
                    pilots.cognoms,
                    pilots.nacionalitat,
                    pilots.numero,
                    pilots.equip_id,
                    pilots.user_id,
                    pilots.reasignable,
                    equips.nom AS equip,
                    COALESCE(usuaris.usuari, 'Anònim') AS creador
                FROM pilots
                INNER JOIN equips
                    ON pilots.equip_id = equips.id
                LEFT JOIN usuaris
                    ON pilots.user_id = usuaris.id";
    
        // Afegir condicions de cerca
        if ($cerca !== '') {
            $sql .= " WHERE (
                        pilots.nom LIKE :nom
                        OR pilots.cognoms LIKE :cognoms
                        OR pilots.nacionalitat LIKE :nacionalitat
                        OR CAST(pilots.numero AS CHAR) LIKE :numero
                        OR equips.nom LIKE :equip
                      )";
        }
    
        $sql .= " ORDER BY $campOrdenacio $direccio
                  LIMIT :limit OFFSET :offset";
    
        $consulta = $this->connexio->prepare($sql);
    
        // Aplicar els filtres de cerca
        if ($cerca !== '') {
            $cercaSQL = '%' . $cerca . '%';
    
            $consulta->bindValue(':nom', $cercaSQL, PDO::PARAM_STR);
            $consulta->bindValue(':cognoms', $cercaSQL, PDO::PARAM_STR);
            $consulta->bindValue(':nacionalitat', $cercaSQL, PDO::PARAM_STR);
            $consulta->bindValue(':numero', $cercaSQL, PDO::PARAM_STR);
            $consulta->bindValue(':equip', $cercaSQL, PDO::PARAM_STR);
        }
    
        $consulta->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $consulta->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
    
        $consulta->execute();
    
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
    

    // Obtenir tots els equips
    public function obtenirEquips() {

        $sql = "SELECT id, nom FROM equips ORDER BY nom ASC";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar un pilot per ID
    public function obtenirPerId($id) {

        $sql = "SELECT * FROM pilots WHERE id = :id";

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([
            ':id' => $id
        ]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Crear un pilot assignant-li l'usuari autenticat
    public function crear($nom, $cognoms, $nacionalitat, $numero, $equipId, $usuariId) {

        $sql = "INSERT INTO pilots
                (nom, cognoms, nacionalitat, numero, equip_id, user_id)
                VALUES
                (:nom, :cognoms, :nacionalitat, :numero, :equip_id, :user_id)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':nom' => $nom,
            ':cognoms' => $cognoms,
            ':nacionalitat' => $nacionalitat,
            ':numero' => $numero,
            ':equip_id' => $equipId,
            ':user_id' => $usuariId
        ]);
    }

    // Editar un pilot
    public function editarPropi($id, $nom, $cognoms, $nacionalitat, $numero, $equipId, $usuariId, $esAdmin = false) {

        $sql = "UPDATE pilots
                SET nom = :nom,
                    cognoms = :cognoms,
                    nacionalitat = :nacionalitat,
                    numero = :numero,
                    equip_id = :equip_id
                WHERE id = :id";

        if (!$esAdmin) {
            $sql .= " AND user_id = :user_id";
        }

        $consulta = $this->connexio->prepare($sql);

        $parametres = [
            ':nom' => $nom,
            ':cognoms' => $cognoms,
            ':nacionalitat' => $nacionalitat,
            ':numero' => $numero,
            ':equip_id' => $equipId,
            ':id' => $id
        ];

        if (!$esAdmin) {
            $parametres[':user_id'] = $usuariId;
        }

        $consulta->execute($parametres);

        return $consulta->rowCount();
    }

    // Eliminar un pilot
    public function eliminarPropi($id, $usuariId, $esAdmin = false) {

        $sql = "DELETE FROM pilots
                WHERE id = :id";

        if (!$esAdmin) {
            $sql .= " AND user_id = :user_id";
        }

        $consulta = $this->connexio->prepare($sql);

        $parametres = [
            ':id' => $id
        ];

        if (!$esAdmin) {
            $parametres[':user_id'] = $usuariId;
        }

        $consulta->execute($parametres);

        return $consulta->rowCount();
    }

    
    // Canviar el propietari d'un pilot
    public function reassignarPropietari($id, $nouUsuariId, $adminId) {

        $sql = "UPDATE pilots
                SET user_id = :user_id,
                    reasignable = 0
                WHERE id = :id
                AND (reasignable = 1 OR user_id = :admin_id)";

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':user_id' => $nouUsuariId,
            ':id' => $id,
            ':admin_id' => $adminId
        ]);
    }

}

?>
