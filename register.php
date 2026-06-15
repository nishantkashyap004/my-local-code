

<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- <link rel="stylesheet" href="fonticon.css"> -->
    <link rel="stylesheet" href="./More_brand.Css">
    <script src="./java.js"></script>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="More_brand.Css">
    <script src='website.js'></script>
    <script src="jqery.js"></script>
    <script src="./java.js"></script>
    <!-- srciptlink? -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>
    <?php
    include("header.php");
    ?>

    <div class="container">

            <div class="form-floating mb-3 mt-3">
                <input type="tel" maxlength="10" class="form-control" placeholder="Enter mobile" id="phone" name="phone">
                <label for="phone">Phone <span class="text-danger">*</span></label>
            </div>
            <div class="form-floating mb-3 mt-3">
                <input type="password" class="form-control" placeholder="Enter password" id="pwd" name="psw">
                <label for="pwd">Password<span class="text-danger">*</span></label>
            </div>
            <div class="form-floating mb-3 mt-3">
                <input type="password" class="form-control" placeholder="Conform password" id="conpwd" name="conpwd">
                <label for="conpwd">Conform Password<span class="text-danger">*</span></label>
            </div>
            
            <button class="btn btn-primary" onclick="register()" name="">Next</button>
            <a href="login.php" class="btn btn-success">Login</a>
    </div>

    <!-- Bootstrap JavaScript Libraries -->
    <script 
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>