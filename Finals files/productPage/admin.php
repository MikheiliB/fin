
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="cartStyle.css">
    <script src="admin_remove.js"></script>
</head>
<body>
    <?php
    require "db.php";


    if($_SERVER["REQUEST_METHOD"]=="POST"){

    if(isset($_POST["name"]) &&  isset($_POST["description"]) && isset($_POST["price"]) && isset($_POST["brand"])){
        $newfile="images/";

                    if(isset($_FILES["file"])){

                    $file=$_FILES["file"]["tmp_name"];
                    $newfile.=$_FILES["file"]["name"];

                    if(move_uploaded_file($file,$newfile)){
                        echo "სურათი აიტვირთა წარმატებით";
                    }
                    else{

                        echo "სურათი ვერ აიტვირთა";
                    }


                    }

            $product=new product(null,$_POST["name"],$_POST["description"],$newfile,$_POST["price"],$_POST["brand"]);
            $db->addProducts($product);

    }

    }



    ?>








    <div class="admin">
        <h1>Admin Panel</h1>
        <section class="panel">
            <form action="" method="POST" enctype="multipart/form-data">
            <label for="name">პროდუქტის სახელი</label>
            <input type="text" name="name" id="name" placeholder="დასახელება"/>
            <br>
            <br>
            <label for="desc">აღწერა:</label>
            <br>
            <textarea type="text" name="description" id="desc" rows="5"></textarea>
            <br>
            <br>
            <label for="image">პროდუქტის სურათი</label>
            <input type="file" id="image" name="file">
            <br>
            <br>
            <label for="price">პროდუქტის ფასი</label>
            <input type="text" name="price" id="price" placeholder="ფასი"/>
            <br>
            <br>
            <label for="brand">ბრენდის სახელი</label>
            <input type="text" name="brand" id="brand" placeholder="ბრენდი"/>
            <br>
            <br>
            <input type="submit" value="პროდუქტის დამატება"/>
            <br>
            <a href="display.php">პროდუქტების გვერდზე გადასვლა</a>
            </form>
        </section>
    </div>

        <div class="display">
            
                <?php
                    $db->displayAdmin();
                ?>
            
        </div>


</body>
</html>