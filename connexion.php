
<?php
$conn = new mysqli(
  "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);

if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}
?>