<?php
require '../vendor/autoload.php';

use Entity\Collection\tvShowCollection;
use Database\MyPdo;
use Html\WebPage;
use Entity\poster;
use Entity\Genre;
use Entity\Collection\GenreCollection;
use Entity\Tvshow_genre;

MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="css/index.css">');
$page->setTitle('Séries TV');

$page->appendContent('<div class="topnav"><a href="index.php">Accueil</a><a href="admin/tvShow-form.php?action=create">Créer une série</a><a href="admin/tvShow-form.php?action=edit">Éditer une série</a><a href="admin/tvShow-delete.php?action=delete">Supprimer une série</a></div>');

$page->appendContent('<div class="content">');
$page->appendContent("<header><h1>Séries TV</h1></header>");

$genres = GenreCollection::findAll();

$page->appendContent("
<form method='GET' action='index.php'>
    <label for='genre'>Choisir un genre :</label>
    <select name='genre' id='genre'>
");

foreach ($genres as $genre) {
    $page->appendContent("<option value='{$genre->getId()}'>{$genre->getName()}</option>");
}

$page->appendContent("
    </select>
    <button type='submit'>Rechercher</button>
</form>
");

$page->appendContent("<div class='series-list'>");

if (isset($_GET['genre'])) {
    $tvShowCollection = new tvShowCollection();
    $genreId = (int) $_GET['genre'];
    $tvShows = $tvShowCollection->findByGenre($genreId);
} else {
    $tvShowCollection = new tvShowCollection();
    $tvShows = $tvShowCollection->findAll();
}

$i = 0;

foreach ($tvShows as $tvShow) {
    $posterId = $tvShow->getPosterId();
    $poster = (new poster())->findById($posterId);
    $posterData = base64_encode($poster->getJpeg());
    $posterUrl = $posterData ? "data:image/jpeg;base64,$posterData" : 'default_poster.png';

    $page->appendContent("<a href='episodeSerie.php?Serie={$tvShow->getId()}'>");
    $page->appendContent("<div class='series-item'>");
    if ($i % 2 == 1) {
        $page->appendContent("<div class='series-info'>");
        $page->appendContent("<h2>{$tvShow->getName()}</h2>");
        $page->appendContent("<p>{$tvShow->getOverview()}</p>");
        $page->appendContent("</div>");
        $page->appendContent("<img src='$posterUrl' alt='Affiche' class='series-poster-right'>");
        $page->appendContent("</div>");

    } else {
        $page->appendContent("<img src='$posterUrl' alt='Affiche' class='series-poster'>");
        $page->appendContent("<div class='series-info'>");
        $page->appendContent("<h2>{$tvShow->getName()}</h2>");
        $page->appendContent("<p>{$tvShow->getOverview()}</p>");
        $page->appendContent("</div>");
        $page->appendContent("</div>");
    }
    $page->appendContent("</a>");

    $i++;
}

$page->appendContent("</div>");
$page->appendContent("</div>"); // Closing content div
$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();
