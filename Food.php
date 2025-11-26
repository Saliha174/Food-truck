<?php

require_once __DIR__ . "/Product.php";

class Food extends Product
{
    public $calories;

    public function __construct($name, $price, $calories)
    {
        parent::__construct($name, $price, 'Food');
        $this->calories = $calories;
        // !$this->category = "Food"; c etait faux!!!
    }

    public function save()
    {
        $sql = 'INSERT INTO products (name, price, category, calories) VALUES (?, ?, ?, ?)';
        $food = $this->pdo->prepare($sql);
        $food->execute([
            $this->name,
            $this->price,
            $this->category,
            $this->calories
        ]);
    }
    public function getAll()
    {
        parent::getAll();
    }
}
