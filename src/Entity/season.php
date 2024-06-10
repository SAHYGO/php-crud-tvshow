<?php
declare(strict_types=1);

namespace Entity;

class season
{
    public int $id;
    protected int $tvShowId;
    public string $name;
    protected int $seasonNumber;
    protected int $posterId;
}