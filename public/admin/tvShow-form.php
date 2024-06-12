<?php
declare(strict_types=1);


$id = htmlspecialchars($_GET['tvShowId']);

$formulaire = new \Html\Form\tvShowForm();
$formulaire->getHtmlForm("/artist-save.php");