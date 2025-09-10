<?php
    /**
     * Méthode qui ajoute une note en BDD
     * @param array $note liste de notes
     * @return void ne retourne rien
     */
    function saveNote(array $note): void {
        try {

            $request = "INSERT INTO note(title, content, created_at, id_users)
            VALUES(?,?,NOW(),?)";

            $req = connectBDD()->prepare($request);

            $req->bindParam(1, $note["title"], PDO::PARAM_STR);
            $req->bindParam(2, $note["content"], PDO::PARAM_STR);
            $req->bindParam(3, $note["idUser"], PDO::PARAM_INT);

            $req->execute();
        } catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
    /**
     * Méthode qui retourne la liste des notes d'un utilsiateur (idUsers)
     * @param int $idUsers
     * @return array tableau de Notes
     */
    function findAllNote(int $idUser): array {
        try {

            $request = "SELECT n.id_note, n.title, n.content, n.created_at, n.id_users FROM note AS n
            INNER JOIN users AS u ON n.id_users = u.id_users WHERE n.id_users = ? ORDER BY n.title";

            $req = connectBDD()->prepare($request);

            $req->bindParam(1, $idUser, PDO::PARAM_INT);

            $req->execute();

            return $req->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
?>