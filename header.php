<?php 
 include("connection.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men and Women's online shoping </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- <link rel="stylesheet" href="fonticon.css"> -->
    <link rel="stylesheet" href="./More_brand.Css">
    <script src="./java.js"></script>
    <link rel="stylesheet" href="./bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="./jqery.js"></script>
    <script src="./website.js"></script>
</head>

<body class="">
    <header>
        EOSS Flat 50% off | |
        <a href="#"> SHOP NOW</a>
    </header>
    <div class="container-fluid mx-0 d-flex fb1_father " style="z-index: 2;">
        <div class="dangergaming">
            <button type="button" class="btn btn-border-outline-transparent" data-bs-toggle="offcanvas"
                data-bs-target="#offcan-second">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <div class="offcanvas offcanvas-start bg-danger mt-4" id="offcan-second">
            <div class="offcanvas-header">
                <!-- <h3>choice one</h3> -->
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <h1>hello</h1>
                <ul>
                    <li>
                        <a href="#">And</a>
                    </li>
                </ul>
                <ul>
                    <li>
                        <a href="#">Women</a>
                    </li>
                </ul>
                <ul>
                    <li>
                        <a href="#">Girls</a>
                    </li>
                </ul>
                <ul>
                    <li>
                        <a href="#">Blog</a>
                    </li>
                </ul>
                <ul>
                    <li>
                        <a href="#">Gifts</a>
                    </li>
                </ul>
                <ul>
                    <li>
                        <a href="#">Rise Reward</a>
                    </li>

                </ul>
                <a href="#">About</a>
                <a href="#" class="">Sale</a>
            </div>
        </div>
        <div class="mark bg-white py-4 hellobro">
            <a href="./index.php">And</a>
            <a href="./index.php">Women</a>
            <a href="#">Girls</a>
            <a href="#">Blog</a>
            <a href="./index.php">Gifts</a>
            <a href="#">About</a>
            <a href="#">Rise Reward</a>
            <a href="#" class="bg-danger">Sale</a>
        </div>
        <div class="offcanvas offcanvas-end" id="offcan-first">
            <div class="offcanvas-header">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <input type="text" placeholder="serach your favorit" class="form-control " id="canvas-btn-border">

            </div>
        </div>
        <div class="d-flex justify-content-center bg-white fb1_father_child2 ">
            <span>India INR <i class="fa-solid fa-caret-down"></i></span>
            <button type="button" class="btn btn-border-outline-transparent" data-bs-toggle="offcanvas"
                data-bs-target="#offcan-first">
                <a href="#" class="mx-2 "><i class="fa-solid fa-magnifying-glass"></i></a>
            </button>
            <span><i class="fa-solid fa-heart"></i></span>
            <span><a class="btn btn-primary" href="./register.php"><i class="fa-solid fa-user"></i></a></span>
        </div>
    </div>