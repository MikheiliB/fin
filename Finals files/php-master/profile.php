


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>


.imstyle{

        width: 150px;
        height: 120px;
        border-radius: 2px;
      }

</style>
</head>
<body>


<?php  

require "db.php";



//useris ganaxleba
if($_SERVER["REQUEST_METHOD"]=="POST")
{
     if(isset($_POST["name"]) &&  isset($_POST["lastname"]) && isset($_POST["tel"]))
     {
         
        if($_FILES["file"]["size"]>0 )
        {
            $file=$_FILES["file"]["tmp_name"];
                  $newfile="img/".$_FILES["file"]["name"];

                  if(move_uploaded_file($file,$newfile))
                  {
                    echo "ფაილი აიტვირთა წარმატებით";
                  }  
                  else
                  {

                    echo "ფაილი ვერ აიტვირთა";
                  }


            
            
             $user=new user((int)$_COOKIE["userid"],$_POST["name"],$_POST["lastname"],$_POST["tel"],null,null,$newfile);
              $db->editUser($user);

        }
        else
            {
            echo "ფაილი არ არსებობს";
        $user=new user((int)$_COOKIE["userid"],$_POST["name"],$_POST["lastname"],$_POST["tel"],null,null,null);
        $db->editUser($user);
            }
      
 


     }
  

     //პროდუქციის დამატება

    



if($_SERVER["REQUEST_METHOD"]=="POST")
{

  if(isset($_POST["productname"]) &&  isset($_POST["stock"]) && isset($_POST["price"]))
  {
    $newfile="prod/";

                 if(isset($_FILES["file"]))
                 {

                  $file=$_FILES["file"]["tmp_name"];
                  $newfile.=$_FILES["file"]["name"];

                  if(move_uploaded_file($file,$newfile))
                  {
                    echo "ფაილი აიტვირთა წარმატებით";
                  }
                  else
                  {

                    echo "ფაილი ვერ აიტვირთა";
                  }


                 }

        $product=new product(null,$_POST["productname"],$_POST["stock"],$_POST["price"],$newfile);
        $db->addProduct($product);

  }

}



}






?>




  <form action="" method="POST" enctype="multipart/form-data">
  <input type="text" name="productname" placeholder="დასახელება"/>
  <input type="text" name="stock" placeholder="რაოდენობა"/>
  <input type="text" name="price" placeholder="ფასი"/>
  <input type="file"  name="file">
  <input type="submit" value="პროდუქტის დამატება"/>


  <a href="profile.php?i=logout"> გასვლა </a>
  <a href="editprofile.php"> რედქტირება </a>
  <?php 
  
  if(isset($_GET["i"]))
{   
    
    //session_destroy();
    //unset($_SESSION["userid"]);

    setcookie("userid","",time()-360);

    header("location:login.php");

}
if(isset($_COOKIE["userid"]))
{
      
        $db->getProfile((int)$_COOKIE["userid"]);
      
}
else
{

    header("location:login.php");
}


  $db->getProduct();
      




  ?>
</body>
</html>
