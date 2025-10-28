<?php 
// Checkt of het formulier is verstuurd
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    try {
        // Database connectie gegevens
        $servername = "localhost";
        $username = "root";
        $password = "root"; 
        $dbname = "voetball"; 
    
        // Maak verbinding
        $conn = new mysqli($servername, $username, $password, $dbname);
    
        // Check verbinding
        if ($conn->connect_error) {
            die("Connection failed: ". $conn->connect_error);
        }

        // Haal data uit het formulier
        $naam = $_POST["naam"];
        $positie = $_POST["positie"];
        $shirtnummer = $_POST["shirtnummer"];
        
        // Check of velden leeg zijn
        if (empty($naam) || empty($positie) || empty($shirtnummer)) {
            throw new Exception("Alle velden moeten ingevuld zijn.");
        }
    
        // Maak een prepared statement
        $query = "INSERT INTO spelers (naam, positie, shirtnummer) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
    
        // Bind de variabelen 
        $stmt->bind_param("ssi", $naam, $positie, $shirtnummer);
    
        // Voer de query uit
        $stmt->execute();
    
        // Stuur terug naar de data pagina
        header("Location: Data.php");
        exit;
    }
    catch(Exception $e) {
        // Vang eventuele fouten op
        echo "Fout bij invoeren: ". $e->getMessage();
    }
    finally {
        // Sluit alles netjes af
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wireframe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="NavigatieBalk">
            <div class="Logo"></div>
             <a class="navitem" href="index.php">Home</a>
            <a class="navitem" href="Registreer.php">Registreer</a>
            <a class="navitem" href="Data.php">Data</a> 
        </div>
    </nav>
    <div class="Registreer">
        <form method="POST">
            <h2>Gegevens</h2>
            <label for="naam">Naam:</label>
            <input type="text" id="naam" name="naam"><br>

            <label for="positie">Positie:</label>
            <input type="text" id="positie" name="positie"><br>

            <label for="shirtnummer">Shirt nummer:</label>
            <input type="text" id="shirtnummer" name="shirtnummer"><br>

            <button type="submit">Verstuur</button>
        </form>
    </div>
</body>
</html>
