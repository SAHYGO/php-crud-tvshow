<?php
declare(strict_types=1);

namespace Entity\Collection;
use Entity\tvShow;
use Database\MyPdo;
use Entity\Tvshow_genre;
use PDO;
use Exception\EntityNotFoundException;
class tvShowCollection
{
    public static function findAll():array
    {
        MyPdo::setConfiguration('mysql:host=mysql;dbname=segh0010_tvshow;charset=utf8', 'segh0010', 'segh0010');
        $requete = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT * FROM tvshow ORDER BY name 
            SQL
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_CLASS, tvShow::class);
    }

    /**
     * @throws EntityNotFoundException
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

        $tvshow_genre = $stmt->fetchObject(tvShowCollection::class);

        if (!$tvshow_genre) {
            throw new EntityNotFoundException('Aucun genre de série associé à cet id;' . $id);
        }

        return $tvshow_genre;
    }
}