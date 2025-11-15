<?php
$hostname = "localhost";
$user = "root";
$pass = "";
$db = "myprof";
$conn = new mysqli($hostname, $user, $pass, $db);
if ($conn->connect_error) {
    echo "oops! there is problem in data connection ";
}
$username = $_POST['fname'];
$contact = $_POST['fconactt'];
$email = $_POST['femail'];
$password = $_POST['fpassword'];

$createdb = "create table if not exist prof_user(name varchar(255),contact int(10),email varchar(255),pasword varchar(255));";
if ($conn->query($createdb) === true) {
    $insertdb = "insert into prof_user(name,contact,email,password)
    values('$username','$contact','$email','$password');";

    if ($conn->query($insertdb) === true) {
        echo "dta insertion successful";
    } else {
        echo "oops! data insertion failed";
    }
}
$conn->close();
?>