<?php

require '../vendor/autoload.php';

use Database\MyPdo;
use Html\Form;
use Html\WebPage;

$action = $_GET['action'] ?? 'create';
$action = htmlspecialchars($action);

MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');

$page = new WebPage();
$page->appendToHead('<link rel="stylesheet" type="text/css" href="css/manageSeries.css">');
$page->setTitle('Gestion des Séries TV');

$page->appendContent('<div class="topnav"><a href="index.php">Accueil</a><a href="manageSeries.php?action=create">Créer une série</a><a href="manageSeries.php?action=edit">Éditer une série</a><a href="manageSeries.php?action=delete">Supprimer une série</a></div>');
$page->appendContent('<header><h1>Gestion des Séries TV</h1></header>');
$page->appendContent('<div class="content">');

if ($action === 'create') {
    $form = new Form('post', 'createSeries.php');
    $form->addText('name', 'Nom de la série')
        ->addText('originalName', 'Nom original')
        ->addTextarea('overview', 'Résumé')
        ->addSubmit('Créer');
    $page->appendContent($form->toHTML());
} elseif ($action === 'edit') {
    // Logique pour l'édition d'une série
    // ...
} elseif ($action === 'delete') {
    // Logique pour la suppression d'une série
    // ...
}

$page->appendContent('</div>');
$page->appendContent("<footer>Dernière modification : <span id='date'></span></footer>");
$page->appendContent("<script>document.getElementById('date').innerText = new Date(document.lastModified).toLocaleString('fr-FR');</script>");

echo $page->toHTML();

