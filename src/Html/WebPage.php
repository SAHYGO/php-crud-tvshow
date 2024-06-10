<?php
declare(strict_types=1);


namespace Html;
class WebPage
{
    private string $head;
    private string $title;
    private string $body;

    public function __construct(string $title = "")
    {
        $this->head = "";
        $this->title = $title;
        $this->body = "";
    }

    public function getHead(): string
    {
        return $this->head;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function appendToHead(string $content): void
    {
        $this->head .= $content;
    }

    public function appendCss(string $css): void
    {
        $this->head .= "<style>$css</style>\n";
    }

    public function appendCssUrl(string $url): void
    {
        $this->head .= "<link rel=\"stylesheet\" media=\"screen\" href=\"$url\">\n";
    }

    public function appendJs(string $js): void
    {
        $this->head .= "<script>" . "\n" . "$js" . "\n" . "</script>";
    }

    public function appendJsUrl(string $urlJs): void
    {
        $this->head .= "<script src=" . "$urlJs></script>\n";
    }

    public function appendContent(string $content): void
    {
        $this->body .= $content;
    }

    public function toHTML(): string
    {
        $html = "<!doctype html>" . "\n" . "<html lang=\"fr\">" . "\n" . "<meta charset=\"utf-8\">" . "\n" . "<title>$this->title</title>" . "\n" . "<head>" . "\n" . "$this->head" . "\n" . "</head>" . "\n" . "<body>" . "\n" . "$this->body" . "\n" . "</body>" . "\n" . "</html>";
        return $html;
    }

    public function escapeString(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES);
    }

    public function getLastString(): string
    {
        return "?";
    }
}
