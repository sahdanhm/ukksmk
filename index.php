<?php
error_reporting(0);
session_start();
require_once "config/connection.php";
require_once "config/sql.php";
$ocategory = new Category();
$omember = new Member();
$obook = new Book();
$olibrarian = new Librarian();
$oborrow = new Borrow();
$oreturn = new ReturnBook();
$opublisher = new Publisher();
$otool = new Tools();
$ocart = new Cart();
date_default_timezone_set('Asia/Jakarta');

include "layout/navbar.php";
if (isset($_GET["page"])) {
    switch ($_GET["page"]) {

        case "book-detail":
            include "public/books/book-detail.php";
            break;
        case "books":
            include "public/books/books.php";
            break;
        case "login":
            include "public/log/login.php";
            break;
        case "register":
            include "public/log/register-form.php";
            break;
        case "contact-form":
            include "public/contact.php";
            break;
        case "cart":
            include "cart/index.php";
            break;
        case "profile":
            include "public/profile.php";
            break;
        case "company-profile":
            include "public/company-profile.php";
            break;
        case "transactions":
            include "public/transactions.php";
            break;

        default:
            include "public/home.php";
    }
} else {
    include "public/home.php";
}


include "layout/footer.php";
