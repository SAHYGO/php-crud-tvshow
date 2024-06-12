<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Exception\EntityNotFoundException;

class Genre
{
    private int $id;

    private string $name;

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Trouve un genre par son identifiant.
     *
     * Cette méthode utilise l'instance de MyPDO pour préparer et exécuter une requête SQL
     * qui sélectionne un genre dans la base de données en utilisant l'identifiant fourni.
     * Si un genre correspondant est trouvé, il est renvoyé sous forme d'objet Genre.
     * Si aucun épisode correspondant n'est trouvé, une exception EntityNotFoundException est levée.
     *
     * @param int $id L'identifiant du genre à trouver.
     * @return Genre L'objet Genre correspondant à l'identifiant fourni.
     * @throws EntityNotFoundException Si aucun episode correspondant n'est trouvé.
     */
    public static function findById(int $id): Genre
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
SELECT *
FROM genre
WHERE id = :id
SQL
        );

        $stmt->execute(['id' => $id]);

        $genre = $stmt->fetchObject(Genre::class);

        if (!$genre) {
            throw new EntityNotFoundException('Aucun genre associé à cet id;' . $id);
        }

        return $genre;
    }
}