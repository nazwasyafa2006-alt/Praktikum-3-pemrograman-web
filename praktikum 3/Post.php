<!DOCTYPE html>
<html>
<head>
    <title>From Sederhana</title>
</head>
<body>
     <h2>From Input</h2>
    <form method="post" action="">
        Nama: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <input type="submit" value="kirim">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST" ) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        echo "<h3>Data yang Dikirim:</h3>";
        echo "nama: " . $name . "<br>";
        echo "Email: " .$email;
    }
?>
</body>
</html>
