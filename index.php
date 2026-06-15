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
    <style>
        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .swiper-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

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
        <div class="mark bg-white py-4 hellobro" >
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
    <div class="">
        <a href="#">
            <img src="./Untitled.png" alt="" class="w-100">
        </a>
    </div>
    <!-- <div class="container">
        <div class="fb2_child1">
            <img src="./im/download (1).jpeg" alt="">
            <img src="./im/download (2).jpeg" alt="">
            <img src="./im/download.jpeg" alt="">
        </div>
    </div> -->
    <div class="container-fluid d-flex justify-content-center">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a href="#Clothing" class="nav-link active" data-bs-toggle="tab">Clothing</a>
            </li>
            <li class="nav-item">
                <a href="#Accessories" class="nav-link" data-bs-toggle="tab">Accessories</a>
            </li>
        </ul>
    </div>
    <div class="tab-content">
        <div id="Clothing" class="container tab-pane active">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/category 1 dress.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/category 2 tops.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/category 3 co-ord.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/category 4 bottoms new.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <!-- <img src="./im/category 2 tops.jpg" alt=""> -->
            </div>

        </div>
        <div id="Accessories" class="container tab-pane">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/New folder/bags desktop.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/New folder/footwear category desktop.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/New folder/jwellery desktop.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
                <div class="col-lg-3 col-6">
                    <a href="#">
                        <img src="./im/New folder/scarf desktop.jpg" class="w-100" alt="">
                    </a>
                    <p>
                        <a class="text-dark" href="#">Shop dress</a>
                    </p>
                </div>
            </div>
        </div>
        <div class="m-3">
            <div class="funyboy">
                <h6 class="px-5">Get The Look</h6>
                <div class="row">
                    <!-- <div> -->
                    <!-- <div class="row hellobaby"> -->
                    <div class="col-4 px-5">
                        <div class="d-flex flex-column">
                            <div class="row">
                                <div class="col-lg-6 my-3">
                                    <img src="./im/New folder (2)/AND-S24AJ172JKLV_PEACH-(6)NEW.jpg" class="w-100"
                                        alt="">
                                    <span>
                                        <a href="#" class="text-dark text-decoration-none">
                                            Modernist <br>
                                            Blazer</a>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 my-3">
                                    <img src="./im/New folder (2)/AND-S24AV075BTLV-WHITE-(3).jpg" class="w-100" alt="">
                                    <span class="">
                                        <a href="#" class="text-dark text-decoration-none">
                                            Modernist <br>
                                            Blazer</a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="">
                            <img src="./im/New folder (2)/and - get the look new 2.jpg" class="w-100" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="funyboy-2">
                <div class=" row">
                    <!-- <div> -->
                    <!-- <div class="row hellobaby"> -->
                    <h6>Get The Look</h6>
                    <div class="col-lg-6 col-12">
                        <img src="./im/New folder (2)/and - get the look new 2.jpg" class="w-100" alt="">
                    </div>
                    <div class="col-lg-2 col-4 my-3">
                        <img src="./im/New folder (2)/AND-S24AJ172JKLV_PEACH-(6)NEW.jpg" class="w-100" alt="">
                        <span>
                            <a href="#" class="text-dark text-decoration-none">
                                Modernist <br>
                                Blazer</a>
                        </span>
                    </div>
                    <div class="col-lg-2 col-4 my-3">
                        <img src="./im/New folder (2)/AND-S24AV075BTLV-WHITE-(3).jpg" class="w-100" alt="">
                        <span class="">
                            <a href="#" class="text-dark text-decoration-none">
                                Modernist <br>
                                Blazer</a>
                        </span>
                    </div>
                    <div class="col-4 my-3">
                        <img src="./im/AND-SS23ACCSB05MGNT-Magenta-Polyurethane-Ladies-Purse-L-3.jpg" class="w-100"
                            alt="">
                        <span class="">
                            <a href="#" class="text-dark text-decoration-none">
                                Modernist <br>
                                Blazer</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="p-4 my-4">

        <div class="row">

            <div class="col-lg-6">
                <img src="./im/New folder (2)/Trending Now Section 11.jpg" class="w-100" alt="">
            </div>
            <div class="col-lg-3">
                <div class="bigbaby">
                    <div class="mx-2 ">
                        <div>

                            <p>
                                Wekeend-Worthy 'Fits
                            </p>
                            <p>
                                <a href="#" class="text-dark">shop Now</a>
                            </p>
                        </div>

                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper ">
                                <div class="swiper-slide d-flex flex-column"><img
                                        src="./im/New folder (2)/AND-F24R216DRCSTN-POWDERBLUE-(1) 12.jpg" class="w-100"
                                        alt="">
                                    <a href="#" class="text-dark">Shoped Now
                                        <br><i class="fa-solid fa-indian-rupee-sign"></i>5,500
                                    </a>
                                </div>
                                <div class="swiper-slide d-flex flex-column"><img
                                        src="./im/New folder (2)/AND-S24AJ2533PKC-ROSE-(3)-copy 13.jpg" class="w-100"
                                        alt="">
                                    <a href="#" class="text-dark">Shoped Now
                                        <br><i class="fa-solid fa-indian-rupee-sign"></i>6,000
                                    </a>
                                </div>
                                <div class="swiper-slide d-flex flex-column"><img
                                        src="./im/New folder (2)/AND-F24V2572PLV-EMRALDGREEN--(4)-copy 14.jpg"
                                        class="w-100" alt="">
                                    <a href="#" class="text-dark">Shoped Now
                                        <br><i class="fa-solid fa-indian-rupee-sign"></i>6,500
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>

                        <!-- Swiper JS -->
                        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

                        <!-- Initialize Swiper -->
                        <script>
                            var swiper = new Swiper(".mySwiper", {
                                spaceBetween: 30,
                                centeredSlides: true,
                                autoplay: {
                                    delay: 2500,
                                    disableOnInteraction: false,
                                },
                                pagination: {
                                    el: ".swiper-pagination",
                                    clickable: true,
                                },
                                navigation: {
                                    nextEl: ".swiper-button-next",
                                    prevEl: ".swiper-button-prev",
                                },
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <h6 class="text-center">Explore Our Style Stories</h6>
        <div>
            <div class="swiper myswiper" id="nishant">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="d-flex">
                            <p class="m-1 d-flex flex-column"><img src="./im/New folder (2)/baby 13.jpg"
                                    class="w-100 m-1" alt="">
                                <a href="#" class="text-dark">Read More</a>
                            </p>
                            <p class="m-1 d-flex flex-column">
                                <img src="./im/New folder (2)/baby 12.jpg" class="w-100 m-1" alt="">
                                <a href="#" class="text-dark">Read More</a>
                            </p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="d-flex">
                            <p class="m-1 d-flex flex-column">
                                <img src="./im/New folder (2)/baby 14.jpg" class="w-100 m-1" alt="">
                                <a href="#" class="text-dark">Read More</a>
                            </p>
                            <p class="m-1 d-flex flex-column">
                                <img src="./im/New folder (2)/baby 15.jpg" class="w-100 m-1" alt="">
                                <a href="#" class="text-dark">Read More</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

            <!-- Swiper JS -->
            <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

            <!-- Initialize Swiper -->
            <script>
                var swiper = new Swiper("#nishant", {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    keyboard: {
                        enabled: true,
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                });
            </script>
        </div>
    </div>
    <div class="mycutiebaby mt-4">
        <a href="#" class="text-decoration-none">
            <img src="./im/2 (1).jpg" class="w-100 h-60" alt="">
        </a>
        <div class="munababy w-100 d-flex">
            <span>
                <p class="oyoyoyo"><i class="fa-solid fa-truck"></i>
                </p>
                <p cla>
                    free shipping</p>
                <p>on order of INR 1499 and</p>
            </span>
            <span>
                <p class="oyoyoyo"><i class="fa-solid fa-recycle"></i></p>
                <p>Easy Returns</p>
            </span>
            <span>
                <p class="oyoyoyo"><i class="fa-solid fa-money-check"></i></p>
                <p>secure payments</p>
            </span>
        </div>

    </div>
    <div class="container-fluid p-4 row">

        <div class="container-fluid monsterboy my-3 col-lg-8 col-8">
            <div class="d-flex myhonesty">
                <div class="d-flex monsterbaby2">
                    <p class="monsterbaby">Account</p>
                    <a href="#" class="text-dark m-1">My Account</a>
                    <a href="#" class="text-dark m-1">Check order</a>
                </div>
                <div>
                    <div class="monsterbaby2 mt-2 d-flex">
                        <p class="monsterbaby mb-1 mt-4">Products</p>
                        <a href="#" class="text-dark m-1">New in</a>
                        <a href="#" class="text-dark m-1">Accessories</a>
                        <a href="#" class="text-dark m-1">Rise Rewards</a>
                        <a href="#" class="text-dark m-1">Girls</a>
                        <a href="#" class="text-dark m-1">Women</a>
                        <!-- <a href="#" class="text-dark m-1">Contac Us</a> -->
                    </div>
                </div>
            </div>
            <div class="text-dark d-flex monsterbaby2">
                <p class="monsterbaby">company</p>
                <a href="#" class="text-dark m-1">About us</a>
                <a href="#" class="text-dark m-1">Awards & Recognitions</a>
                <a href="#" class="text-dark m-1">Brand profile</a>
                <a href="#" class="text-dark m-1">sitemap</a>
            </div>
            <div class="monsterbaby2 d-flex">
                <p class="monsterbaby">Help</p>
                <a href="#" class="text-dark m-1">FAQ</a>
                <a href="#" class="text-dark m-1">Check Gift Card Balance</a>
                <a href="#" class="text-dark m-1">Return & Exchange</a>
                <a href="#" class="text-dark m-1">Terms of Use</a>
                <a href="#" class="text-dark m-1">Privacy Policy</a>
                <a href="#" class="text-dark m-1">Store Pickup</a>
            </div>
            <div class="monsterbaby2 d-flex">
                <p class="monsterbaby">Useful links</p>
                <a href="#" class="text-dark m-1">Blog</a>
                <a href="#" class="text-dark m-1">Store Locator</a>
                <a href="#" class="text-dark m-1">Rise Rewards</a>
                <a href="#" class="text-dark m-1">Sustainability</a>
                <a href="#" class="text-dark m-1">Career</a>
                <a href="#" class="text-dark m-1">Contac Us</a>
            </div>
        </div>
        <div class="container-2 funyboy-2">
            <div class="d-flex myhonesty">
                <div class="d-flex monsterbaby2">
                    <p class="monsterbaby mb-0 mt-1">Account</p>
                    <a href="#" class="text-dark mb-1">My Account</a>
                    <a href="#" class="text-dark m-1">Check order</a>
                </div>
                <div>
                    <div class="monsterbaby2 d-flex">
                        <p class="monsterbaby mb-0 mt-1">Products</p>
                        <a href="#" class="text-dark m-1">New in</a>
                        <a href="#" class="text-dark m-1">Accessories</a>
                        <a href="#" class="text-dark m-1">Rise Rewards</a>
                        <a href="#" class="text-dark m-1">Girls</a>
                        <a href="#" class="text-dark m-1">Women</a>
                        <!-- <a href="#" class="text-dark m-1">Contac Us</a> -->
                    </div>
                </div>
            </div>
            <div class="text-dark d-flex monsterbaby2">
                <p class="monsterbaby mb-0 mt-1">company</p>
                <a href="#" class="text-dark mb-1">About us</a>
                <a href="#" class="text-dark m-1">Awards & Recognitions</a>
                <a href="#" class="text-dark m-1">Brand profile</a>
                <a href="#" class="text-dark m-1">sitemap</a>
            </div>
            <div class="monsterbaby2 d-flex">
                <p class="monsterbaby mb-0 mt-1">Help</p>
                <a href="#" class="text-dark mb-1">FAQ</a>
                <a href="#" class="text-dark m-1">Check Gift Card Balance</a>
                <a href="#" class="text-dark m-1">Return & Exchange</a>
                <a href="#" class="text-dark m-1">Terms of Use</a>
                <a href="#" class="text-dark m-1">Privacy Policy</a>
                <a href="#" class="text-dark m-1">Store Pickup</a>
            </div>
            <div class="monsterbaby2 d-flex">
                <p class="monsterbaby mt-1 mb-0">Useful links</p>
                <a href="#" class="text-dark mb-1">Blog</a>
                <a href="#" class="text-dark m-1">Store Locator</a>
                <a href="#" class="text-dark m-1">Rise Rewards</a>
                <a href="#" class="text-dark m-1">Sustainability</a>
                <a href="#" class="text-dark m-1">Career</a>
                <a href="#" class="text-dark m-1">Contac Us</a>
            </div>
        </div>
        <div class="col-lg-4 p-2">
            <h6 class="text-center">Let's Keep the conversation going!</h6>
            <input type="text" placeholder="Enter Email Addres" name="" id="" class="form-control">
            <a href="#" class="text-decoration-none">
                <h6 class="text-center bg-dark mt-4 text-white p-4 rounded-pill">Sign up for our newsletter</h6>
            </a>
        </div>

    </div>
    <!-- <div class=" honestybaby bg-dark p-4">
        <span class="text-white fs-3"><i class="fa-brands fa-instagram"></i></span>
    </div>  -->
    <div>

        <div class="honestybaby container-2 bg-dark">
            <div class="px-5">
                <div class="d-flex villanboy">
                    <!-- <div> -->

                    <!-- </div> -->
                    <div class="col-lg-5">
                        <div class="villanboy d-flex justify-content-start p-2">
                            <span class="bg-white p-2 m-1 rounded-circle d-flex align-items-center">
                                <a href="#" class="text-decoration-none"><i
                                        class="fa-brands fa-instagram text-dark fs-4"></i></a>
                            </span>
                            <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                                <a href="#" class="text-decoration-none"><i
                                        class="fa-brands fa-instagram text-dark fs-4"></i></a>
                            </span>
                            <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                                <a href="#" class="text-decoration-none"><i
                                        class="fa-brands fa-instagram text-dark fs-4"></i></a>
                            </span>
                            <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                                <a href="#" class="text-decoration-none"><i
                                        class="fa-brands fa-instagram text-dark fs-4"></i></a>
                            </span>
                            <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                                <a href="#" class="text-decoration-none"><i
                                        class="fa-brands fa-instagram text-dark fs-4"></i></a>
                            </span>
                        </div>
                    </div>
                    <div class="col-lg-7 text-end">
                        <div class=" text-end">
                            <p class="text-secondary">© 2024 Ochre and Black Private Limited.
                                <br>
                                This site is protected by reCAPTCHA and the Google <span><a href="#" class="text-white"> Privacy Policy </a></span>and <span><a href="#" class="text-white">Tearms of Use</a></span> apply.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="funyboy-2 container-2 bg-dark">
            <!-- <div class=""> -->
            <div class="d-flex flex-column villanboy">
                <!-- <div> -->

                <!-- </div> -->
                <div class="">
                    <div class="villanboy d-flex justify-content-start p-2">
                        <span class="bg-white p-2 m-1 rounded-circle d-flex align-items-center">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-brands fa-instagram text-dark fs-4"></i></a>
                        </span>
                        <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-brands fa-instagram text-dark fs-4"></i></a>
                        </span>
                        <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-brands fa-instagram text-dark fs-4"></i></a>
                        </span>
                        <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-brands fa-instagram text-dark fs-4"></i></a>
                        </span>
                        <span class="bg-white m-1 p-2 rounded-circle d-flex align-items-center">
                            <a href="#" class="text-decoration-none"><i
                                    class="fa-brands fa-instagram text-dark fs-4"></i></a>
                        </span>
                    </div>
                </div>
                <div class=" d-flex justify-content-end">
                    <div class="d-flex justify-content-end">
                        <p class="text-white">© 2024 Ochre and Black Private Limited.
                            <br>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- </div> -->
    </div>
    <div class="container-2 px-5 pt-3 pb-4 baby-battle text-white">
        <span class="h5">SHOPE BY POPULER SEARCHES</span>
        <div class="my-1">
            <span class="h6 mx-1">Women</span>
            <span><a href="#" class="a-d">Dresses/jumpsuits |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Co-ord sets |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>

        </div>
        <div class="my-1">
            <span class="h6 mx-1">collections</span>
            <span><a href="#" class="a-d">Dresses/jumpsuits |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Co-ord sets |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>

        </div>
        <div class="my-1">
            <span class="h6 mx-1">Accessories </span>
            <span><a href="#" class="a-d">Dresses/jumpsuits |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Co-ord sets |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>

        </div>
        <div class="my-1">
            <span class="h6 mx-1">Gift Cards</span>
            <span><a href="#" class="a-d">Dresses/jumpsuits |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Co-ord sets |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>
            <span><a href="#" class="a-d">Tops/Shirts |</a></span>

        </div>
    </div>
</body>

</html>