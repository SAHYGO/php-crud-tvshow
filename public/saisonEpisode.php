<?php
declare(strict_types=1);

require_once '../vendor/autoload.php';
use Database\MyPdo;
use Html\WebPage;

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="css/saisonEpisode.css">');

$id = intval(htmlspecialchars($_GET['saison']));

MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
$season = MyPDO::getInstance()->prepare("SELECT * FROM season WHERE id = {$id}");
$season->execute();
$ligne = $season->fetch();
$idSerie = $ligne['tvShowId'];
$titreSaison = $ligne['name'];

$requete = MyPDO::getInstance()->prepare("SELECT name FROM tvshow WHERE id = {$idSerie}");
$requete->execute();
$ligne2 = $requete->fetch();
$titreSerie = $ligne2['name'];

$header = <<<HTML
<header><h1> Séries TV : {$titreSerie}</h1> <h1>{$titreSaison}</h1></header>
HTML;
$page->appendContent($header);
$page->appendContent('<div class="topnav"><a href="index.php">Accueil</a><a href="admin/tvShow-form.php?action=create">Créer une série</a><a href="admin/tvShow-form.php?action=edit">Éditer une série</a><a href="admin/tvShow-delete.php?action=delete">Supprimer une série</a></div>');

$posterId = $ligne['posterId'];
$png = new \Entity\poster();
$png = $png->findById($posterId);
$png = base64_encode($png->jpeg);

$content = <<<HTML
<div class="content">
    <div class="saison">
        <img src="data:image/png;base64,{$png}" alt="Poster"/>
        <span class="box">
            <span class="titreSerie"><a href="episodeSerie.php?Serie={$idSerie}">{$titreSerie}</a></span>
            <span class="titreSaison">{$titreSaison}</span>
        </span>
    </div>
HTML;
$page->appendContent($content);

$episode = MyPDO::getInstance()->prepare("SELECT * FROM episode WHERE seasonId = {$id} ORDER BY seasonId");
$episode->execute();

while (($ligne3 = $episode->fetch()) !== false) {
    $id = $ligne3['id'];
    $titreEpisode = $ligne3['name'];
    $text = $ligne3['overview'];
    $episodeContent = <<<HTML
    <div>
        <p>{$id}</p>
        <p>{$titreEpisode}</p>
        <p>{$text}</p>
    </div>
HTML;
    $page->appendContent($episodeContent);
}

$page->appendContent("</div>");
$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();
?>
