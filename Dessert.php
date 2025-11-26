<?php
require_once __DIR__ . "/Food.php";

class Dessert extends Food
{
    public $sweetnessLevel;
    public $categorie;

    public function __construct($name, $price, $categorie, $calories)
    {
        parent::__construct($name, $price, $calories);
        $this->categorie = 'DESSERT';
        $this->calories = $calories * 0.8;
    }

    public function save()
    {
        parent::save();
    }

    public function getAll()
    {
        parent::getAll();
    }
}
