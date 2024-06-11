<?php
declare(strict_types=1);

use Database\MyPdo;

$id = htmlspecialchars($_GET['tvShowId']);


MyPDO::setConfiguration('mysql:host=mysql;dbname=bles0003_tvshow;charset=utf8', 'bles0003', 'bles0003');
$tvShow = MyPDO::getInstance()->prepare("DELETE FROM tvshow WHERE id = {$id}");

$page = new \Html\WebPage();
$redirection = <<< HTML
<meta http-equiv="refresh" content="5;URL=index.php">
HTML;
$page->appendToHead($redirection);
echo $page->toHTML();