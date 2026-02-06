<?php
session_start();

if (!isset($_POST['prodId'])) {
    exit;
}

$id = (int)$_POST['prodId'];

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

echo "OK";

?>