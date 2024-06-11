<?php
require '../vendor/autoload.php';

use Entity\Collection\tvShowCollection;
use Database\MyPdo;
use Html\WebPage;
use Entity\poster;

// Configuration de la connexion à la base de données avec MyPdo
MyPdo::setConfiguration('mysql:host=mysql;dbname=segh0010_tvshow;charset=utf8', 'segh0010', 'segh0010');

// Récupération de la liste des séries TV
$tvShowCollection = new tvShowCollection();
$tvShows = $tvShowCollection->findAll();

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="css/index.css">'); // Inclure le CSS
$page->setTitle('Séries TV');

// Ajouter un titre en haut de la page
$page->appendContent("<header><h1>Séries TV</h1></header>");

// Affichage des détails de chaque série TV
$page->appendContent("<div class='series-list'>");

foreach ($tvShows as $tvShow) {
    $posterId = $tvShow->getPosterId();
    $poster = (new poster())->findById($posterId);
    $posterData = base64_encode($poster->getJpeg());
    $posterUrl = $posterData ? "data:image/jpeg;base64,{$posterData}" : 'default_poster.png';


    $page->appendContent("<a href='saisonEpisode.php?saison={$tvShow->getId()}'>");
    $page->appendContent("<div class='series-item'>");
    $page->appendContent("<img src='{$posterUrl}' alt='Affiche' class='series-poster'>");
    $page->appendContent("<div class='series-info'>");
    $page->appendContent("<h2>{$tvShow->getName()}</h2>");
    $page->appendContent("<p>{$tvShow->getOverview()}</p>");
    $page->appendContent("</div>");
    $page->appendContent("</div>");
    $page->appendContent("</a>");

}

$page->appendContent("</div>");
$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");
echo $page->toHTML();
?>

