<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "pia";

// Connect to database
$con = mysqli_connect($server, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $message = $_POST["message"];

    $sql = "INSERT INTO trip (name, age, phone, email, adress, notes)
            VALUES ('$name', '$age', '$phone', '$email', '$address', '$message')";

    if (mysqli_query($con, $sql)) {
        echo "<script>
                alert('Booking submitted successfully!');
                window.location.href = 'form.html';
              </script>";
        exit(); // Stop further PHP code to prevent reloading form
    } else {
        echo "<script>
                alert('Error: " . mysqli_error($con) . "');
              </script>";
    }

    mysqli_close($con);
}
?>