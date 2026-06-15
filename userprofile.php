<?php
include('connection.php');
// include( 'header.php' );
if (isset($_SESSION['UserLoginNo'])) {
    $LoginPerson = $_SESSION['UserLoginNo'];
    echo $LoginPerson;
} else {
    echo 'NO user present';
}

?>

<!doctype html>
<html lang='en'>

<head>
    <title>User profile</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js' integrity='sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM' crossorigin='anonymous'></script>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'
        integrity='sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN' crossorigin='anonymous' />
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css'
        integrity='sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=='
        crossorigin='anonymous' referrerpolicy='no-referrer' />
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css'
        integrity='sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=='
        crossorigin='anonymous' referrerpolicy='no-referrer' />
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
    <!-- <link rel = 'stylesheet' href = 'fonticon.css'> -->
    <link rel='stylesheet' href='./More_brand.Css'>
    <script src='./java.js'></script>
    <link rel='stylesheet' href='bootstrap.css'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css' />
    <link rel='stylesheet' href='bootstrap.css'>
    <link rel='stylesheet' href='More_brand.Css'>
    <script src='https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js'></script>
    <script src='website.js'></script>
    <!-- <script src = 'jqery.js'></script> -->
    <script src='./java.js'></script>
</head>

<body>
    <!-- <script src = 'java.js'></script>
<script src = 'jqery.js'></script> -->
    <!-- <script src = 'website.js'></script> -->
    <div class='container'>
        <header>
            <span>
                <a href='./index.php'>Home</a>
            </span>
            <span>
                <a href='./register.php'>User</a>
            </span>
            <span>
                <a href='./userprofile.php'>User Profile</a>
            </span>
        </header>
    </div>
    <div class='container mt-4 d-flex'>
        <div class='card' style='height: 450px; width: 300px;'>
            <p class='card-footer text-center'>
                <img src='./images/animal-care-2.jpg' height='200px' alt='no img found'>
            </p>
            <p class='card-body'>
            <p class='fw-bold text-center'>User Name</p>
            <p class='text-center'>Full Stack Developer</p>
            <p class='text-center'>Adderess</p>
            <span class='text-center d-flex justify-content-center'>
                <a href='adduser.php' class='mx-1 btn border-success btn-primary' data-bs-toggle='tooltip' data-bs-placement='bottom'
                    title='Add User Profile'><i class='fa-solid fa-user-plus'></i>
                </a>
                <form action='' method='post'>
                    <button type='submit' class='mx-1 btn border-danger btn-dark' name='logout' data-bs-toggle='tooltip' title='Logout'><i

                            class='fa-solid fa-left-long'></i></button>
                </form>
                <script>
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl)
                    })
                </script>
                <?php
                if (isset($_POST['logout'])) {
                    echo 'yes';
                    session_unset();
                    $LoginPerson = $_SESSION['UserLoginNo'];
                    echo $LoginPerson;
                    header('location:index.php');
                } else {
                    // echo 'no logout';
                    // echo 'No logout';
                }

                ?>
            </span>
            </p>
        </div>
        <div class='card'>
            <p class='card-footer'>
            <div class='d-flex justify-content-evenly'>
                <p class='fw-bold text-center'>Name</p>
                <!-- <hr style = 'width: max-content; color: black;'> -->
                <p>Person</p>
            </div>
            <hr>
            <div class='d-flex justify-content-evenly'>
                <p class='fw-bold text-center'>Mobile</p>
                <p>+91 _ _ _ _ _ _ _ _ _ _</p>
            </div>
            <hr>
            <div class='d-flex justify-content-evenly'>
                <p class='fw-bold text-center'>E-mail</p>
                <p>Person@gamil.com</p>
            </div>
            <hr>
            <div class='d-flex justify-content-evenly'>
                <p class='fw-bold text-center'>Mobile Number</p>
                <p>( 091 ) _ _ _ _ _ _ _ _ _ _</p>
            </div>
            </p>
        </div>

        </p>
    </div>
    <!-- <script src = 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js'
integrity = 'sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r'
crossorigin = 'anonymous'></script>

<script src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js'
integrity = 'sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+'
crossorigin = 'anonymous'></script> -->
</body>

</html>