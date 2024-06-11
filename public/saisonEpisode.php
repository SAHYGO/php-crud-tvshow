<?php
declare(strict_types=1);

require_once '../vendor/autoload.php';
use Database\MyPdo;
use Html\WebPage;

$page = New WebPage();
$page->appendCssUrl('css/saisonEpisode.css');

$id = htmlspecialchars($_GET['saison']);
$id = intval($id);
#$id =2;

$page->appendContent(' <div class="topnav"> <a class="active" href="index.php">Menu</a> </div> ');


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


$header = <<< HTML
<header><h1> Séries TV : {$titreSerie}</h1> <h1>{$titreSaison}</h1></header>
HTML;
$page->appendContent($header);

$posterId = $ligne['posterId'];
$png = new \Entity\poster();
$png = $png->findById($ligne['posterId']);
$png = base64_encode($png->jpeg);
$content = <<< HTML
    <div class="content"><div class="saison"><img src="data:image/png;base64,{$png}"/> <span class="box"><span class="titreSerie"><a href="/episodeSerie.php?Serie={$idSerie}">\n{$titreSerie}</a></span> <span class="titreSaison">{$titreSaison}</span></span></div>
    HTML;
$page->appendContent($content);


MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
$episode = MyPDO::getInstance()->prepare("SELECT * FROM episode WHERE seasonId = {$id} ORDER BY seasonId");
$episode->execute();



while (($ligne3 = $episode->fetch()) !== false) {
    $id = $ligne3['id'];
    $titreEpisode = $ligne3['name'];
    $text = $ligne3['overview'];
    $content = <<< HTML
    <div><p>{$id}</p><p>{$titreEpisode}</p><p>{$text}</p></div>
    HTML;
    $page->appendContent($content);
}







$page->appendContent("</div>");
$page->appendContent("<div><footer>Dernière modification : <span id='date'></span></footer></div>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");
echo $page->toHTML();