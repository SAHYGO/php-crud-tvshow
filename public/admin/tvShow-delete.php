<?php
require '../vendor/autoload.php';

use Html\WebPage;
use Database\MyPdo;
use Entity\tvShow;

MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="../css/index.css">');
$page->setTitle('Supprimer une série');

$page->appendContent('<div class="topnav"><a href="../index.php">Accueil</a><a href="tvShow-form.php?action=create">Créer une série</a><a href="tvShow-form.php?action=edit">Éditer une série</a><a href="tvShow-delete.php?action=delete">Supprimer une série</a></div>');

$page->appendContent("<header><h1>Supprimer une série</h1></header>");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    $tvShow = new TvShow();
    $tvShow->setId($id);
    $tvShow->delete();

    header('Location: ../index.php');
    exit();
}

$tvShows = (new tvShow())->findAll();

$page->appendContent("<form method='POST' action='tvShow-delete.php?action=delete'>");
$page->appendContent("<label for='id'>Choisir une série :</label>");
$page->appendContent("<select name='id' id='id'>");

foreach ($tvShows as $tvShow) {
    $page->appendContent("<option value='{$tvShow->getId()}'>{$tvShow->getName()}</option>");
}

$page->appendContent("</select>");
$page->appendContent("<button type='submit'>Supprimer</button>");
$page->appendContent("</form>");

$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();
?>
