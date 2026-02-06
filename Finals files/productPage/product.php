<?php

class product{
    private ?int $prodId;
    private string $name;
    private string $desc;
    private string $imgpath;
    private int $price;
    private string $brand;

    public function __construct(?int $prodId, string $name, string $desc, string $imgpath, int $price, string $brand){
        $this->prodId=$prodId;
        $this->name=$name;
        $this->desc=$desc;
        $this->imgpath=$imgpath;
        $this->price=$price;
        $this->brand=$brand;
    }

    public function getProdId(){
        return $this->prodId;
    }

    public function getName(){
        return $this->name;
    }

    public function getDesc(){
        return $this->desc;
    }

    public function getImgpath(){
        return $this->imgpath;
    }

    public function getPrice(){
        return $this->price;
    }

    public function getBrand(){
        return $this->brand;
    }

    public function setProdId($id){
        $this->prodId=$id;
    }
    
    public function setName($name){
        $this->name=$name;
    }

    public function setDesc($desc){
        $this->desc=$desc;
    }

    public function setImgpath($imgpath){
        $this->imgpath=$imgpath;
    }

    public function setPrice($price){
        $this->price=$price;
    }

    public function setBrand($brand){
        $this->brand=$brand;
    }



}




?>