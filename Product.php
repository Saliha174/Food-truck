<?php
require_once __DIR__ . "/config/Database.php";

class Product
{
    protected $name;
    protected $price;
    protected $category;
    protected $pdo;

    public function __construct($name, $price, $category)
    {
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        try {
            $database = new Database();
            $this->pdo = $database->getConnection();
        } catch (PDOException $e) {
            die("Erreur de connexion à la base : " . $e->getMessage());
        }
    }


    public function save()
    {

        $sql = 'INSERT INTO products(name, price, category) VALUES (?,?,?)';
        $prepare = $this->pdo->prepare($sql);
        $prepare->execute([$this->name, $this->price, $this->category]);
    }

    public function getAll()
    {
        // $products = [];
        $sql = 'SELECT * FROM products';
        $products = $this->pdo->query($sql);
        $produits = $products->fetchAll(PDO::FETCH_ASSOC);
        var_dump($produits);
        foreach ($produits as $produit) {
            echo "<ul>";
            echo '<li>' . $produit["name"] . '</li>';
            echo '<li>' . $produit["price"] . '</li>';
            echo '<li>' . $produit["category"] . '</li>';
            echo '</ul>';
        }
    }
}
//  new Product();
