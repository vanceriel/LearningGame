<?php
session_start();
        // Handle form submissions before any HTML output
        if (isset($_POST['loe'])) {
            if ($_POST['loe'] == "Leaderboard") {
                header("Location: Exit.php");
                exit();
            } else if ($_POST['loe'] == "Exit") {
                header("Location: Exit.php");
                exit();
            }
        }
    
        if (isset($_GET['submit'])) {
            $topic = $_GET['topics'];
            if ($topic == "Math") {
                header("Location: Math.php");
                exit();
            } else if ($topic == "SciAndNature") {
                header("Location: SciAndNature.php");
                exit();
            }
        }

?>

<!DOCTYPE html>
<html>
<title>Result</title>
<header>
    <style>
        .button {
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
        }

        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        td {
            text-align: center;
        }
    </style>
    <h1>Quiz Results</h1>
    <hr style="height:2px;border-width:0;color:gray;background-color:gray">
</header>

<body>
    <?php
    // Check if the form has been submitted
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Process the form data (e.g., save to a database or perform other actions)
        function checkAnswer()
        {
            $counter = 0;
            $qtsPick = $_SESSION['qtsPick'];

            foreach ($qtsPick as $qtsNo => $value) {
                $answer = "answer" . $counter;
                if (!isset($_POST[$answer])) {
                    $_SESSION["incorrect"]++;
                } else if ($_POST[$answer] == $value["ans"]) {
                    $_SESSION["correct"]++;
                } else {
                    $_SESSION["incorrect"]++;
                }
                $counter++;
            }
        }

        function calculateScore()
        {
            $_SESSION["score"] = ($_SESSION["correct"] * 3) - ($_SESSION["incorrect"] * 2);
            $_SESSION["overall"] += $_SESSION["score"];
        }

        // Return the response (e.g., a success message)
        echo "Form submitted successfully!";
        checkAnswer();
        calculateScore();
    }
    
    ?>

    <table style="width:20%">
        <tr>
            <th>Summary</th>
            <th>Points Gathered</th>
        </tr>
        <tr>
            <td>Correct Answers</td>
            <td><?php echo $_SESSION['correct']; ?></td>
        </tr>
        <tr>
            <td>Incorrect Answers</td>
            <td><?php echo $_SESSION['incorrect']; ?></td>
        </tr>
        <tr>
            <td>Current Score</td>
            <td><?php echo $_SESSION['score']; ?></td>
        </tr>
        <tr>
            <td>Overall Score</td>
            <td><?php echo $_SESSION['overall']; ?></td>
        </tr>
    </table>

    <br>

    <form method="post">
        <input type="submit" name="loe" value="Leaderboard">
        <strong> || </strong>
        <input type="submit" name="loe" value="Exit">
    </form>

    <br>
    <hr style="width:25%;text-align:left;margin-left:0">

    <h2>Start a new quiz?</h2>
    <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <strong>Quiz Topic: </strong>
        <input type="radio" name="topics" value="SciAndNature" required>Science and Nature
        <input type="radio" name="topics" value="Math">Math
        <br><br>
        <input type="submit" name="submit" value="Submit">
    </form>

</body>
</html>