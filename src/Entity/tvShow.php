<?php
declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use PDO;

class tvShow
{
    public ?int $id = null;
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
     * @return string
     */
    public function getHomepage(): string
    {
        return $this->homepage;
    }

    /**
     * @param string $homepage
     */
    public function setHomepage(string $homepage): void
    {
        $this->homepage = $homepage;
    }

    /**
     * @return string
     */
    public function getOverview(): string
    {
        return $this->overview;
    }

    /**
     * @param string $overview
     */
    public function setOverview(string $overview): void
    {
        $this->overview = $overview;
    }

    public function setPosterId(string $posterId): void
    {
        $this->posterId = $posterId;
    }

    /**
     * @return int
     */
    public function getPosterId(): int
    {
        return $this->posterId;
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

        if ($this->id == null) {
            $this->insert();
        } else {
            $requete = MyPDO::getInstance()->prepare("UPDATE tvShow SET name = :name WHERE id = :id");
            $requete->execute([
                'name' => $this->name,
                'id' => $this->id
            ]);
        }
        return $this;
    }

    public function insert(): tvShow
    {
        $pdo = MyPdo::getInstance();
        $requete = $pdo->prepare("INSERT INTO tvshow (name) VALUES (:name)");
        $requete->execute(['name' => $this->name]);
        $this->id = (int)$pdo->lastInsertId();
        return $this;
    }

    public function save(): void
    {
        $pdo = MyPdo::getInstance();
        if ($this->id === null) {
            $stmt = $pdo->prepare('INSERT INTO tvshow (name, homepage, overview) VALUES (:name, :homepage, :overview)');
            $stmt->execute([
                'name' => $this->name,
                'homepage' => $this->homepage,
                'overview' => $this->overview,
            ]);
            $this->id = (int)$pdo->lastInsertId();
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

    public function delete(): void
    {
        $pdo = MyPdo::getInstance();
        $stmt = $pdo->prepare('DELETE FROM tvshow WHERE id = :id');
        $stmt->execute(['id' => $this->id]);
    }

    public static function findAll(): false|array
    {
        $pdo = MyPdo::getInstance();
        $stmt = $pdo->query('SELECT * FROM tvshow');
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }
}
