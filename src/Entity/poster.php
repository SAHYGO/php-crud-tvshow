<?php
declare(strict_types=1);

namespace Entity;

use Database\MyPdo;

class poster
{
    public int $id;

    public string $jpeg;

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getJpeg(): string
    {
        return $this->jpeg;
    }

    public function findById(int $id): Poster
    {
        MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_music;charset=utf8', 'bles0003', 'bles0003');
        $requete = MyPDO::getInstance()->prepare("SELECT * FROM poster WHERE id = {$id}");
        $requete->execute();
        $poster = $requete->fetchObject('Entity\Cover');
        return $poster;
    }
}