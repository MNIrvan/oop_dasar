<?php 

class Produk {

public $judul = "Judul Produk", 
       $penulis = "Penulis Produk",
       $penerbit = "Penerbit Produk",
       $harga = 0;

       public function getLabel() {
        return "$this->penulis, $this->penerbit";
       }
}

// $produk1 = new Produk();
// $produk1->judul = "Naruto";
// var_dump($produk1);


// $produk2 = new Produk();
// $produk2->judul = "Minecraft";
// var_dump($produk2);

$produk3 = new Produk();
$produk3->judul = "Naruto";
$produk3->penulis = "Masashi Kishimoto";
$produk3->penerbit = "Shonen Jump";
$produk3->harga = 30000;

$produk4 = new Produk();
$produk4->judul = "Minecraft";
$produk4->penulis = "Mojang";
$produk4->penerbit = "Mojang Studios";
$produk4->harga = 109000;

echo "Komik : " . $produk3->getLabel();
echo "<br>";
echo "Game : " . $produk4->getLabel(); 
?>