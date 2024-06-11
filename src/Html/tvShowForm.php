<?php

namespace Html;
use Entity\tvShow;
use Html\StringEscaper;

class tvShowForm
{

    private ?tvShow $tvShow;

    use StringEscaper;

    /**
     * @param tvShow|null $tvShow
     */
    public function __construct(?tvShow $tvShow = null)
    {
        $this->tvShow = $tvShow;
    }

    public function getTvShow(): ?tvShow
    {
        return $this->tvShow;
    }


    public function getHtmlForm(string $action): string
    {
        $tvShow = $this->getTvShow();
        $tvShowName = $tvShow?->getName();
        if ($tvShowName) {
            $tvShowName = $this->escapeString($tvShowName);
        }
        $form = <<<HTML
    <form method="post" action={$action}>
        <input type="hidden" name="id" value="{$tvShow?->getId()}" />
        <label>Nom
            <input type="text" name="name" value="{$tvShowName}" required />
        </label>
        <button type="submit" value="submit">Enregistrer</button>
    </form>
HTML;

        return $form;
    }


    public function setEntityFromQueryString(): void
    {
        $id = null;
        if (isset($_POST['id']) && ctype_digit($_POST['id'])) {
            $id = (int)$_POST['id'];
        }

        if (empty($_POST['name'])) {
            throw new ParameterException("Le nom de l'artiste est requis.");
        }

        $this->tvShow = (new \Entity\tvShow)->create($this->stripTagsAndTrim($_POST['name']), $id);
    }
}