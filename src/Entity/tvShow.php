<?php
declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use PDO;

class tvShow
{
    public ?int $id;
    public string $name;
    public string $originalName;
    public string $homepage;
    public string $overview;
    protected int $posterId;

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
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return int
     */
    public function getPosterId(): int
    {
        return $this->posterId;
    }

    /**
     * @return string
     */
    public function getOverview(): string
    {
        return $this->overview;
    }

    public function create(string $name, ?int $id = null): tvShow
    {
        $tvShow = new tvShow();
        $tvShow->name = $name;
        $tvShow->id = $id;
        return $tvShow;
    }

    public function update(): tvShow
    {
        MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');

        if ($this->id == NULL) {
            $this->insert();
        } else {
            $requete = MyPDO::getInstance()->prepare("UPDATE tvShow SET name = {$this->name} WHERE id = {$this->id}");
            $requete->execute();
        }
        return $this;
    }


    public function delete(): tvShow
    {
        MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
        $requete = MyPDO::getInstance()->prepare("DELETE * FROM tvshow WHERE id = {$this->id}");
        $requete->execute();
        $this->id = null;
        return $this;
    }

    public function insert():tvShow
    {
        /*MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
        $requete = MyPDO::getInstance()->prepare("INSERT INTO tvshow VALUES ({$this->id}, {$this->name})");
        $requete->execute();*/
        $pdo = new PDO('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
        $requete = $pdo->prepare("INSERT INTO tvshow VALUES ({$this->id}, {$this->name})");
        $requete->execute();
        $id = $pdo->lastInsertId();
        $id = intval($id);
        $this->id = $id;
        return $this;
    }
    public function save() {
        $pdo = MyPdo::getInstance();
        if ($this->id === null) {
            $stmt = $pdo->prepare('INSERT INTO tvshow (name, homepage, overview) VALUES (:name, :homepage, :overview)');
            $stmt->execute([
                'name' => $this->name,
                'homepage' => $this->homepage,
                'overview' => $this->overview,
            ]);
            $this->id = $pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare('UPDATE tvshow SET name = :name, homepage = :homepage, overview = :overview WHERE id = :id');
            $stmt->execute([
                'name' => $this->name,
                'homepage' => $this->homepage,
                'overview' => $this->overview,
                'id' => $this->id,
            ]);
        }
    }
}