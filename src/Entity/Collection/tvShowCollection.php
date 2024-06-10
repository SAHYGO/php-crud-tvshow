<?php
declare(strict_types=1);

namespace Entity\Collection;
use Entity\tvShow;
use Database\MyPdo;
use PDO;
class tvShowCollection
{
    public function findAll():array
    {
        MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_show;charset=utf8', 'bles0003', 'bles0003');
        $requete = MyPDO::getInstance()->prepare(
            <<<'SQL'
            SELECT * FROM tvshow ORDER BY name 
            SQL
        );
        $requete->execute();
        return $requete->fetchAll(PDO::FETCH_CLASS, tvShow::class);
    }
}