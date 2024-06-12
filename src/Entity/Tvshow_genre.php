<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Exception\EntityNotFoundException;

class Tvshow_genre
{
    private int $id;
    private int $genreId;
    private int $tvShowId;

    public function getId(): int
    {
        return $this->id;
    }

    public function getGenreId(): int
    {
        return $this->genreId;
    }

    public function getTvShowId(): int
    {
        return $this->tvShowId;
    }

    /**
     * Trouve un genre de série TV par son Genre.
     *
     * Cette méthode utilise l'instance de MyPDO pour préparer et exécuter une requête SQL
     * qui sélectionne un genre de série TV dans la base de données en utilisant l'identifiant fourni.
     * Si un genre de série TV correspondant est trouvé, il est renvoyé sous forme d'objet Tvshow_genre.
     * Si aucun genre de série TV correspondant n'est trouvé, une exception EntityNotFoundException est levée.
     *
     * @param int $id L'identifiant du genre de série TV à trouver.
     * @return Tvshow_genre L'objet Tvshow_genre correspondant à l'identifiant fourni.
     * @throws EntityNotFoundException Si aucun genre de série TV correspondant n'est trouvé.
     */
    public static function findByGenre(int $id): Tvshow_genre
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
        SELECT *
        FROM tvshow
        WHERE id = (SELECT tvShowId
                    FROM tvshow_genre
                    WHERE genreId = (SELECT id
                                     FROM genre
                                     WHERE id = :id))
SQL
        );

        $stmt->execute(['id' => $id]);

        $tvshow_genre = $stmt->fetchObject(Tvshow_genre::class);

        if (!$tvshow_genre) {
            throw new EntityNotFoundException('Aucun genre de série associé à cet id;' . $id);
        }

        return $tvshow_genre;
    }
}
