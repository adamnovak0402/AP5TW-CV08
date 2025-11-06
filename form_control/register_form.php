<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // validace vstupů

    if($_POST["password"] ==! $_POST["password_again"]){
        echo "Hesla nejsou shodná";
        die("Passwords not same");
    }

    $hash = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $servername = "localhost";
    $username = "a_novak";
    $password = "";
    $dbname = "a_novak";
    $port = 3308;

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;port=$port", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO users (firstname, lastname, email, password) VALUES (:jmeno, :prijmeni, :email, :heslo)";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':jmeno', $_POST["firstname"], PDO::PARAM_STR);
        $stmt->bindValue(':prijmeni', $_POST["lastname"], PDO::PARAM_STR);
        $stmt->bindValue(':email', $_POST["email"], PDO::PARAM_STR);
        $stmt->bindValue(':heslo', $hash, PDO::PARAM_STR);
        $stmt->execute();
        echo "Uživatel vytvořen";
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
