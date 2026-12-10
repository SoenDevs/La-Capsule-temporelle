<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database{

    private $id_theme;
    private $nom_theme;

    public function getAll()
    {
        $sql = $this->db->prepare('SELECT * FROM theme');
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}