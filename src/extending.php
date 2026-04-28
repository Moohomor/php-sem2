<?php
class Post

{

    private $title;

    private $text;

 

    public function __construct(string $title, string $text)

    {

        $this->title = $title;

        $this->text = $text;

    }

 

    public function getTitle()

    {

        return $this->title;

    }

 

    public function setTitle($title): void

    {

        $this->title = $title;

    }

 

    public function getText()

    {

        return $this->text;

    }

 

    public function setText($text): void

    {

        $this->text = $text;

    }

}

 

class Lesson extends Post

{

    private $homework;
    private $price;

 

    public function __construct(string $title, string $text, string $homework, int $price)

    {

        parent::__construct($title, $text);

        $this->homework = $homework;
        $this->price = $price;

    }

 

    public function getHomework(): string

    {

        return $this->homework;

    }

 

    public function setHomework(string $homework): void

    {

        $this->homework = $homework;

    }

    public function getPrice(): int

    {

        return $this->price;

    }

    public function setPrice(int $price): void

    {

        $this->price = $price;

    }
}

 

$lesson = new Lesson('Урок о наследовании в PHP', 'Лол, кек, чебурек', 'Ложитесь спать, утро вечера мудренее', 9990);

var_dump($lesson);