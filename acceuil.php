<?php  

session_start();  

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);  

if ($conn->connect_error) {  
    die("Erreur connexion : " . $conn->connect_error);  
}  

if (isset($_POST['email'], $_POST['pass'])) {  
    $email = $_POST['email'];  
    $pass = $_POST['pass'];  

    $stmt = $conn->prepare("SELECT id_client, nom, pass FROM client WHERE email=?");  
    $stmt->bind_param("s", $email);  
    $stmt->execute();  
    $result = $stmt->get_result();  

    if ($result->num_rows > 0) {  
        $user = $result->fetch_assoc();  

        if ($pass == $user['pass']) {  
            $_SESSION['id_client'] = $user['id_client'];  
            $_SESSION['nom'] = $user['nom'];  
            header("Location: dashboard.php");  
            exit();  
        } else {  
            echo "<h2>Mot de passe incorrect ❌</h2>";  
        }  
    } else {  
        echo "<h2>Email non trouvé ❌</h2>";  
    }  
}
?>

