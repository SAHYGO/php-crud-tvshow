<?php
require '../vendor/autoload.php';

use Entity\Collection\tvShowCollection;
use Database\MyPdo;
use Html\WebPage;
use Entity\poster;

MyPdo::setConfiguration('mysql:host=mysql;dbname=segh0010_tvshow;charset=utf8', 'segh0010', 'segh0010');

$tvShowCollection = new tvShowCollection();
$tvShows = $tvShowCollection->findAll();

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="css/index.css">');
$page->setTitle('Séries TV');

// Menu de navigation
$page->appendContent('<div class="topnav"><a href="index.php">Accueil</a><a href="admin/tvShow-form.php?action=create">Créer une série</a><a href="admin/tvShow-form.php?action=edit">Éditer une série</a><a href="admin/tvShow-delete.php?action=delete">Supprimer une série</a></div>');

$page->appendContent("<header><h1>Séries TV</h1></header>");

$page->appendContent("<div class='series-list'>");
foreach ($tvShows as $tvShow) {
    $posterId = $tvShow->getPosterId();
    $poster = (new poster())->findById($posterId);
    $posterData = base64_encode($poster->getJpeg());
    $posterUrl = $posterData ? "data:image/jpeg;base64,{$posterData}" : 'default_poster.png';

    $page->appendContent("<a href='episodeSerie.php?Serie={$tvShow->getId()}'>");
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
