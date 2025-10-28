
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
</body>
</html>
<?php
function krijgAlles() {
    
    $host = "localhost";
    $user = "root";
    $pass = "root";
    $database = "voetball";

    try {
        // verbind met de database
        $conn = new mysqli($host, $user, $pass, $database);
        if ($conn->connect_error) {
            throw new Exception("Connectie ging fout: " . $conn->connect_error);
        }

        // haal alle spelers van de database
        $query = "SELECT * FROM spelers";
        $statement = $conn->prepare($query);
        if (!$statement->execute()) {
            throw new Exception($conn->error);
        }

        // koppel de resultaten aan variabelen
        $statement->bind_result($spelerId, $naam, $positie, $shirtNummer);

        // toon tabel met spelergegevens
        echo"
        <h1></h1>
        <table>
            <tr>
                <th>Naam</th>
                <th>Positie</th>
                <th>Shirt nummer</th>
            </tr>";

        // laat alle speler gegevens in de tabel zien
        while ($statement->fetch()) {
            echo "<tr>
                <td>$naam</td>
                <td>$positie</td>
                <td>$shirtNummer</td>
            </tr>";
        }

        echo "</table>";
    } catch (Exception $e) {
        // foutmelding als iets fout gaat
        echo "<p>Error: " . $e->getMessage() . "</p>";
    } 
    finally {
       

        // sluit statement en connectie af
        if (isset($gebruikerStatement)) $gebruikerStatement->close();
         if (isset($statement)) $statement->close();
          if (isset($conn)) $conn->close();
    }
}


krijgAlles();
?>