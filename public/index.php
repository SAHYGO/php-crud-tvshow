<?php

use Entity\Collection\tvShowCollection;
use Database\MyPdo;
use Html\WebPage;


// Configuration de la connexion à la base de données avec MyPdo
MyPdo::setConfiguration('mysql:host=mysql;dbname=segh0010_tvshow;charset=utf8', 'segh0010', 'segh0010');

// Récupération de la liste des séries TV
$tvShowCollection = new tvShowCollection();
$tvShows = $tvShowCollection::findAll();

$page = new WebPage();
$page->setTitle('Séries TV');

// Affichage des détails de chaque série TV
foreach ($tvShows as $tvShow) {

    $page->appendContent("<div class='series-item'>");
    $page->appendContent("<img src='#' alt='Affiche'>");
    $page->appendContent("<h2>{$tvShow->getname()}</h2>");
    $page->appendContent("<p>{$tvShow->getoverview()}</p>");
    $page->appendContent("</div>");
}

$page->appendContent("<footer>Dernière modification : " . date('d/m/Y-H:i:s') . "</footer>");
echo $page->toHTML();
?>
