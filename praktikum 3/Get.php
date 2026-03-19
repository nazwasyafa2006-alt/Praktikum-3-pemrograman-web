<!DOCTYPE html>
<html>
<head>
    <title>From Sederhana</title>
</head>
<body>
     <h2>From Input</h2>
    <form method="get" action="">
        Nama: <input type="text" name="name" required><br><br>
        Email: <input type="text" name="email" required><br><br>
        <input type="submit" value="kirim">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['email'])){
        $name = htmlspecialchars($_GET['name']);
        $email = htmlspecialchars($_GET['email']);
        echo "<h3>Hasil Input:</h3>";
        echo "nama: " . $name . "<br>";
        echo "Email: " .$email;
    }
?>
</body>
</html>
