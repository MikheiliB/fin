<?php
require "db.php";

if (!isset($_POST['prodId'])) {
    exit;
}

$db->deleteProduct((int)$_POST['prodId']);
echo "OK";

?>