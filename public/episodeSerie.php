<?php
declare(strict_types=1);

require_once '../vendor/autoload.php';
use Database\MyPdo;
use Html\WebPage;
$page = New WebPage();

$id = htmlspecialchars($_GET['Serie']);
$id = intval($id);

$page->appendContent(' <div class="topnav"> <a class="active" href="index.php">Menu</a> </div> ');


MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
$requete = MyPDO::getInstance()->prepare("SELECT posterId, name, originalName, overview FROM tvshow WHERE id = {$id}");
$requete->execute();
$ligne = $requete->fetch();
$name = $ligne['name'];
$originalName = $ligne['originalName'];
$text = $ligne['overview'];

$png = new \Entity\poster();
$png = $png->findById($ligne['posterId']);
$png = base64_encode($png->jpeg);
$page->setTitle($name);
$page->appendContent('<header><h1> Séries TV :' . $name . '</h1></header>');


$header = <<< HTML
<div class="content"><div><p><img src="data:image/png;base64,{$png}"/> <span class="box"><span class="nom_serie">{$name}</span> <span class="nom_original">{$originalName}</span> <span class="text">{$text}</span></span></div>
HTML;
$page->appendContent($header);
$page->appendCssUrl('css/episodeSerie.css');






$requete2 = MyPDO::getInstance()->prepare("SELECT posterId, name, id FROM season WHERE tvshowid = {$id}");
$requete2->execute();

while (($ligne = $requete2->fetch()) !== false) {
    $posterId = $ligne['posterId'];
    $name = $ligne['name'];
    $id = $ligne['id'];
    $png = new \Entity\poster();
    $png = $png->findById($ligne['posterId']);
    $png = base64_encode($png->jpeg);
    $content = <<< HTML
    <a href="/saisonEpisode.php?saison={$id}"><div><img src="data:image/png;base64,{$png}"/> <span class="nom">{$name}</span></div></a>
    HTML;
    $page->appendContent($content);
}

$page->appendContent('</div>');
$page->appendContent("<div><footer>Dernière modification : <span id='date'></span></footer></div>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();