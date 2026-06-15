<?php 
include("connection.php");
session_start();
if (isset($_SESSION['UserLoginNo'])) {
    $LoginPerson = $_SESSION['UserLoginNo'];
    echo $LoginPerson;
} else {
    echo 'NO user present';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./bootstrap.css">
    <script src='https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>
    <script src="./jqery.js"></script>
    <script src="java.js"></script>
</head>
<body>
    <h1 class="text-center text-success">User Add</h1>
    <div class="container">
        <form action="" method="post">
            <div class="my-2">
                <input type="file" class="form-control" id="image" name="image" required>
            </div>
            <div class="my-2">
                <label class="form-lable" for="fullname">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="fullname" id="fullname" placeholder="Enter fullname" class="form-control">
            </div>
            <div class="my-2">
                <label for="phone" class="form-lable">phone <span class="text-danger">*</span></label>
                <input type="tel" maxlength="10" name="" id="phone" placeholder="Enter phone" class="form-control">
                <input type="tel" class="form-control" name="phone" id="" placeholder="Enter phone" maxlength="10"> 
            </div>
            <div class="my-2">
                <label for="email" class="forn-lable">Eail Id <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" placeholder="Enter email" class="form-control" required>
            </div>
            <div class="my-2">

            </div>
        </form>
    </div>
</body>
</html>