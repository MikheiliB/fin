<?php
require "product.php";

class db{

    private $conn;

    public function __construct($host,$user,$pas,$dbname){
        $this->conn=new mysqli($host,$user,$pas,$dbname);
    }



    public function addProducts(product $product){
        $st=$this->conn->prepare("insert into product(name, description, img, price, brand) values (?,?,?,?,?)");
        $name=$product->getName();
        $desc=$product->getDesc();
        $imgpath=$product->getImgpath();
        $price=$product->getPrice();
        $brand=$product->getBrand();

        $st->bind_param("sssds", $name, $desc, $imgpath, $price, $brand);

        $st->execute();
        $st->close();
    }



    public function displayProducts(){
        $st = $this->conn->prepare("SELECT * FROM product");
        $st->execute();
        $res = $st->get_result();

        echo "<div class='products-container'>";

        while($r = $res->fetch_assoc()){
            echo "
                <div class='product-card'>
                    <img class='prod-image' src='".$r["img"]."' alt='product image'>
                    <h2>".$r["name"]."</h2>
                    <p>".$r["description"]."</p>
                    <p class='priceBrand'>
                        ფასი: ".$r["price"]."₾<br>
                        ბრენდი: ".$r["brand"]."
                    </p>
                    <button class='buy-btn' data-id='".$r["prodId"]."'>კალათაში დამატება</button>
                </div>
            ";
        }

        echo "</div>";

        $st->close();
    }


        public function displayAdmin(){
        $st = $this->conn->prepare("SELECT * FROM product");
        $st->execute();
        $res = $st->get_result();

        echo "<div class='products-container'>";

        while($r = $res->fetch_assoc()){
            echo "
                <div class='product-card'>
                    <img class='prod-image' src='".$r["img"]."' alt='product image'>
                    <h2>".$r["name"]."</h2>
                    <p>".$r["description"]."</p>
                    <p class='priceBrand'>
                        ფასი: ".$r["price"]."₾<br>
                        ბრენდი: ".$r["brand"]."
                    </p>
                    <button class='remove-btn' data-id='".$r["prodId"]."'>ბაზიდან ამოშლა</button>
                </div>
            ";
        }

        echo "</div>";

        $st->close();
    }

    public function deleteProduct($id) {
        $st = $this->conn->prepare("DELETE FROM product WHERE prodId = ?");
        $st->bind_param("i", $id);
        $st->execute();
        $st->close();
    }


    public function displayCart() {
        session_start();

        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<h2>კალათა ცარიელია 🛒</h2>";
            exit;
        }


        foreach ($_SESSION['cart'] as $id => $qty) {
            $st = $this->conn->prepare("SELECT * FROM product WHERE prodId = ?");
            $st->bind_param("i", $id);
            $st->execute();
            $res = $st->get_result();
            $product = $res->fetch_assoc();

            echo "<div class='products-container'>";

                echo "
                    <div class='product-card'>
                        <img class='prod-image' src='".$product["img"]."' alt='product image'>
                        <h3>{$product['name']}</h3>
                        <p class='priceBrand'>ფასი: {$product['price']}₾</p>
                        <p>რაოდენობა: {$qty}</p>
                        <button class='remove-btn' data-id='".$product["prodId"]."'>კალათიდან ამოშლა</button>
                    </div>
                ";

            echo "</div>";
        }
    

    }

}





  $db=new db("127.0.0.1","root","","products");


?>