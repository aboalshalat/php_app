<?php
$username = "username";
$password = "password";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST["username"];
    $input_password = $_POST["password"];

    if($input_password == $password && $input_username == $username) {
        header("Location: /HTML/index.php");
        exit;
    } else {
        header("Location: index.php?error=Falscher Benutzername oder Passwort.");
        exit;
    }
}
?>