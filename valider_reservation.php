<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);


$conn = new mysqli(
  "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);
if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

// Vérif session
if(!isset($_SESSION['id_client'])){
    header("Location: acceuil.html");
    exit();
}

// Vérif POST
if(!isset($_POST['id_chambre'], $_POST['date_arrivee'], $_POST['date_depart'], $_POST['nb_personnes'])){
    die("❌ Données manquantes");
}

// Récupération
$id_client = $_SESSION['id_client'];
$id_chambre = $_POST['id_chambre'];
$date_arrivee = $_POST['date_arrivee'];
$date_depart = $_POST['date_depart'];
$nb_personnes = $_POST['nb_personnes'];

// Vérification des dates
if($date_depart <= $date_arrivee){
    die("❌ Dates invalides");
}

// Préparation requête
$stmt = $conn->prepare("
    INSERT INTO reservation 
    (id_client, id_chambre, date_arrivee, date_depart, nb_personnes)
    VALUES (?, ?, ?, ?, ?)
");

// Vérif prepare
if(!$stmt){
    die("Erreur SQL : " . $conn->error);
}

// Bind
$stmt->bind_param("iissi", $id_client, $id_chambre, $date_arrivee, $date_depart, $nb_personnes);

// Exécution
if($stmt->execute()){
    echo "<h2>✅ Réservation réussie !</h2>";
    header("Refresh:1; url=reservation.php");
} else {
    echo "Erreur : " . $stmt->error;
}

$stmt->close();
$conn->close();
?>