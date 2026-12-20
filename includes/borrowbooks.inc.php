<?php
session_start();
require_once 'message.inc.php';
showMessageOn('borrowbooks.php');

// Ensure only admins can access this functionality
if (!isset($_SESSION['isAdmin']) || !$_SESSION['isAdmin']) {
    die("Unauthorized access.");
}

require_once '../classes/borrowbooks.classes.php';

if (isset($_POST['submit'])) {
    $barcode = $_POST['barcode'];
    $borrower_name = $_POST['borrower_name'];

    $borrow = new BorrowBooks();
    $borrow->borrowBook($barcode, $borrower_name);
}


