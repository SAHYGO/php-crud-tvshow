<?php
declare(strict_types=1);

namespace Entity;

class episode
{
    public int $id;
    protected int $seasonId;
    public string $name;
    public string $overview;
    protected int $episodeNumber;
}