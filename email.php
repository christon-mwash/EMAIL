<!DOCTYPE html>
<html>
<body>

<form method="POST" action="">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit">Submit</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    // Validate inputs
    if (empty($name) || empty($email)) {
        echo "<p style='color:red;'>All fields are required!</p>";
    } else {

        // Display submitted data
        echo "<h3>Submitted Data:</h3>";
        echo "Name: $name <br>";
        echo "Email: $email <br>";

        // Save to text file
        $file = "userdata.txt";
        $data = "Name: $name, Email: $email" . PHP_EOL;

        file_put_contents($file, $data, FILE_APPEND);

        echo "<p style='color:green;'>Data saved to userdata.txt</p>";
    }
}
?>

</body>
</html>
