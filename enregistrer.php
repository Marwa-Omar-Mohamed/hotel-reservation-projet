
<?php

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

if (isset($_POST['nom_cli'], $_POST['email'], $_POST['pass'], $_POST['tel'], $_POST['ville'], $_POST['date_naissance'])) {

    $nom            = $_POST['nom_cli'];
    $email          = $_POST['email'];
    $pass           = $_POST['pass'];
    $tel            = $_POST['tel'];
    $ville          = $_POST['ville'];
    $date_naissance = $_POST['date_naissance'];

    $stmt = $conn->prepare("SELECT id_client FROM client WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "❌ Email déjà utilisé";
        exit();
    }
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO client (nom, email, pass, telephone, adresse, date_naissance) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nom, $email, $pass, $tel, $ville, $date_naissance);

    if ($stmt->execute()) {
        header("Location: acceuil.html");
        exit();
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
