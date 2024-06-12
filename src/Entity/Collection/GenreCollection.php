<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Genre;
use PDO;

class GenreCollection
{
    /**
     * Récupère toutes les genres de la base de données.
     *
     * Cette méthode prépare et exécute une requête SQL pour sélectionner toutes les genres
     * de la table 'genre', triés par leur nom. Elle renvoie un tableau d'objets Genre,
     * chaque objet représentant une genre.
     *
     * @return Genre[] Un tableau d'objets Genre, chaque objet représentant une genre.
     */

    public static function findAll(): array
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
        SELECT *
        FROM genre
        ORDER BY name
        SQL
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_CLASS, Genre::class);
    }

}