<?php


declare(strict_types=1);

use Html\AppWebPage;
use Entity\Tvshow;
use Entity\Collection\tvShowCollection;
use Entity\Poster;
use Entity\Tvshow_genre;
use Exception\EntityNotFoundException;
use Entity\Collection\GenreCollection;

$webPage = new AppWebPage("Recherche de séries par genre");

$webPage->appendContent("
<form method='GET' action='searchByGenre.php'>
    <label>Choisir un genre :</label><br>
");

$genres = GenreCollection::findAll();

foreach ($genres as $genre) {
    $webPage->appendContent("<input type='radio' name='genre' value='{$genre->getId()}' id='genre{$genre->getId()}'>
    <label for='genre{$genre->getId()}'>{$genre->getName()}</label><br>");
}

$webPage->appendContent("
    <button type='submit'>Rechercher</button>
</form>
");

if (isset($_GET['genre'])) {
    $genreId = (int)$_GET['genre'];
    try {
        $series = Tvshow_genre::findByGenre($genreId);
    } catch (EntityNotFoundException $e) {
    }

    foreach ($series as $serie) {
        $poster = Poster::findById($serie->getId());
        $webPage->appendContent("
        <div class='serie'>
            <img class='posterSerie' src='poster.php?id={$poster->getId()}' alt='Poster'>
            <div class='textSerie'>
                <h3>{$webPage->escapeString($serie->getName())}</h3>
                <p>{$webPage->escapeString($serie->getOverview())}</p>
            </div>
        </div>
        ");
    }
}

echo $webPage->toHtml();

