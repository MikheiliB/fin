<?php

class product
{
    private ?int $productId;
    private string $name;
    private  float $stock;
    private float $price;
    private ?string $imgpath;

    public function __construct(?int $productId,string $name,float $stock, float $price, ?string $imgpath)
    {
 
       $this->productId=$productId;
       $this->name=$name;
       $this->stock=$stock;
       $this->price=$price;
       $this->imgpath=$imgpath;

    }

    public function getProductId()
    {

        return $this->productId;

        
    }

    public function getImgpath()
    {

        return $this->imgpath;

        
    }

    public function setImgpath(string $imgpath)
    {

        $this->imgpath=$imgpath;

        
    }


    public function setProductId($id)
    {

        $this->productId=$id;

        
    }

    public function getName()
    {

        return $this->name;

        
    }

    public function getPrice()
    {

        return $this->price;

        
    }

    
    public function getStock()
    {

        return $this->stock;

        
    }

    

    



    public function setName($Name)
    {

        $this->name=$Name;

        
    }

    public function setPrice($price)
    {

        $this->price=$price;

        
    }

    
    public function setStock($stock)
    {

        $this->stock=$stock;

        
    }
    
}


?>