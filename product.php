<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPD(Mini Laptop Pocket)</title>
</head>
<body>
    <h1>GPD(Mini Pocket Laptop)</h1>
    <h3>Info</h3>
     <?php
    class Product {
         public $name;
         public $Space;
         public $Quality;
        function showinfo() {
            echo "Name:" .$this->name ."<br>";
            echo "Space:" .$this->space ."<br>";
            echo "Quality:" .$this->quality;
        }
    }
    $product1 =new Product();
      $product1->name ="GPD(Mini Laptop)";
      $product1->space ="1TB";
      $product1->quality ="Good";
      $product1->showinfo();    
      ?>
</body>
</html>