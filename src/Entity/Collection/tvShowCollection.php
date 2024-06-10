<?php
declare(strict_types=1);

namespace Entity\Collection;
use Entity\tvShow;
use Database\MyPdo;
use PDO;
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
}
