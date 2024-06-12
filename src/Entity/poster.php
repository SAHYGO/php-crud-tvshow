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
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getJpeg(): string
    {
        return $this->jpeg;
    }

    /**
     * @param string $jpeg
     */
    public function setJpeg(string $jpeg): void
    {
        $this->jpeg = $jpeg;
    }
    public static function findById(int $id): poster
    {
        MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
        $requete = MyPDO::getInstance()->prepare("SELECT * FROM poster WHERE id = {$id}");
        $requete->execute();
        $poster = $requete->fetchObject('Entity\poster');
        return $poster;
    }
}