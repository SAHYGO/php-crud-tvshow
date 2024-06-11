<?php
declare(strict_types=1);


$id = htmlspecialchars($_GET['tvShowId']);

$formulaire = new \Html\tvShowForm();
$formulaire->getHtmlForm("/artist-save.php");