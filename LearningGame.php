<?php session_start();
// Initialize session variables
if(!isset($_SESSION['overall'])) {
    $_SESSION['overall'] = 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Game</title>
</head>

<body>
    <h2>Learning Game</h2>
    <hr><br>

    <?php
    // Only process form data if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if(isset($_POST["name"]) && isset($_POST["topics"])) {
            $_SESSION["nickName"] = userInput($_POST["name"]);
            $_SESSION["topic"] = userInput($_POST["topics"]);
        }
    }

    // function for user input
    function userInput($data)
    {
        $data = trim($data); // removes whitespaces from the beginning and end of input string.
        $data = stripslashes($data); // removes backslashes () in input string.
        $data = htmlspecialchars($data); // replaces special characters in input string with their HTML entity representation.
        return $data;
    }
    
    ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <strong>Nickname: </strong>
        <input type="text" name="name" required>
        <br><br>
        <strong>Quiz Topic: </strong>
        <input type="radio" name="topics" value="SciAndNature" required>Science and Nature
        <input type="radio" name="topics" value="Math">Math
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    
    <?php
    

    if (isset($_POST['submit'])) {
        $topic = $_POST['topics'];
        
        if ($topic == "SciAndNature") {
            header("Location: SciAndNature.php");
            exit();
        } else if ($topic == "Math") {
            header("Location: Math.php");
            exit();
        }
    }
    ?>
    
</body>

</html>