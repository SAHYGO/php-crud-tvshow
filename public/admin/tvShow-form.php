<?php
require '../vendor/autoload.php';

use Html\WebPage;
use Database\MyPdo;
use Entity\TvShow;

MyPdo::setConfiguration('mysql:host=mysql;dbname=segh0010_tvshow;charset=utf8', 'segh0010', 'segh0010');

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="../css/index.css">');
$page->setTitle('Créer une série');

$page->appendContent('<div class="topnav"><a href="../index.php">Accueil</a><a href="tvShow-form.php?action=create">Créer une série</a><a href="tvShow-form.php?action=edit">Éditer une série</a><a href="tvShow-delete.php?action=delete">Supprimer une série</a></div>');

$page->appendContent("<header><h1>Créer une nouvelle série</h1></header>");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $homepage = $_POST['homepage'];
    $description = $_POST['description'];

    $lastId = MyPDO::getInstance()->prepare("SELECT max(posterId) FROM tvShow");
    $lastId->execute();
    $ligne = $lastId->fetch();
    $posterId = $ligne['posterId'];

    $tvShow = new tvShow();
    $tvShow->setName($name);
    $tvShow->setHomepage($homepage);
    $tvShow->setOverview($description);
    $tvShow->setPosterId($posterId);
    $tvShow->save();

    header('Location: ../index.php');
    exit();
}

$page->appendContent("
<form method='POST' action='tvShow-form.php?action=create'>
    <label for='name'>Nom de la série :</label>
    <input type='text' id='name' name='name' required>
    <label for='homepage'>Page d'accueil :</label>
    <input type='url' id='homepage' name='homepage' required>
    <label for='description'>Description :</label>
    <textarea id='description' name='description' required></textarea>
    <button type='submit'>Créer</button>
</form>
");

$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();
?>
