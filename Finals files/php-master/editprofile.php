<?php  

require "db.php";
if(isset($_GET["i"]))
{   
    
    //session_destroy();
    //unset($_SESSION["userid"]);
        
        setcookie("userid","",time()-360);

       header("location:login.php");

}
if(isset($_COOKIE["userid"]))
{
        $db->getProfileedit((int)$_COOKIE["userid"]);
      
}
else
{

    header("location:login.php");
}



?>


<a href="profile.php?i=logout"> გასვლა </a>