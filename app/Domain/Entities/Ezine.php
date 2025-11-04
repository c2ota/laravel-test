<?php

namespace App\Domain\Entities;

class Ezine
{
    public $id;
    public $title;
    public $content;
    public $send_date;
    public $links;

    public function __construct($id, $title, $content, $send_date, $links)
    {
        $this->id      = $id;
        $this->title   = $title;
        $this->content = $content;
        $this->send_date = $send_date;
        $this->links = $links;
    }
}
