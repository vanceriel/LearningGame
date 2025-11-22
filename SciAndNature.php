<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Quiz: Science and Nature</title>
</head>

<body>
    <h1>Quiz: Science and Nature</h1>

    <h2>Answer the true and false questions.</h2>
    <hr>


    <?php
    // question arrays for the questions and answers (might need to edit ans input to caps on/off)
    $questions = array(
        1 => array("qts" => "The Sun is a planet.", "option" => array("True", "False"), "ans" => "False"),
        2 => array("qts" => "Humans need oxygen to survive.", "option" => array("True", "False"), "ans" => "True"),
        3 => array("qts" => "Penguins can fly.", "option" => array("True", "False"), "ans" => "False"),
        4 => array("qts" => "Water freezes at 0°C (32°F).", "option" => array("True", "False"), "ans" => "True"),
        5 => array("qts" => "Bamboo is a type of tree.", "option" => array("True", "False"), "ans" => "False"), //type of grass
        6 => array("qts" => "The Earth orbits around the Moon.", "option" => array("True", "False"), "ans" => "False"),
        7 => array("qts" => "Some frogs can change color to blend with their surroundings.", "option" => array("True", "False"), "ans" => "True"),
        8 => array("qts" => "Lightning is hotter than the surface of the Sun.", "option" => array("True", "False"), "ans" => "True"),
        9 => array("qts" => "All spiders have eight legs.", "option" => array("True", "False"), "ans" => "True"),
        10 => array("qts" => "Plants make their own food using sunlight.", "option" => array("True", "False"), "ans" => "True")
    );

    // checks if the overall score has been set , if not, set to 0
    // Set other varibles to 0
    if (!isset($_SESSION["overall"]))
        $_SESSION["overall"] = 0;
        $_SESSION["score"] = 0;
        $_SESSION["correct"] = 0;
        $_SESSION["incorrect"] = 0;

    //Function to display qustion
    function displayQuestion($qtsPick)
    {
        $counter = 0;

        echo '<form id="myForm">';
        foreach ($qtsPick as $qtsNo => $value) {
            echo "<u>Question " . ($counter + 1) . "</u>: <i>" . $value["qts"] . "</i><br>";
            echo "<input type='radio' name='answer" . $counter . "' value='" . $value["option"][0] . "'>" . $value["option"][0] . "<br>";
            echo "<input type='radio' name='answer" . $counter . "' value='" . $value["option"][1] . "'>" . $value["option"][1] . "<br>";
            echo "<br><hr><br>";
            $counter++;
        }

        echo "<input button type='submit' name='submit' value='Submit'>";
    }
    
    //Function to randomise question
    function shuffleQuestion($questions)
    {
        $randPick = array_rand($questions, 3);
        shuffle($randPick);
        $i = 0;
        foreach ($randPick as $key) {
            $qtsPick[$i] = $questions[$key];
            $i++;
        }
        $_SESSION['qtsPick'] = $qtsPick;
        return $qtsPick;
    }
    $qtsPick = shuffleQuestion($questions);
    displayQuestion($qtsPick); // Display the question and options

    echo "</form>";
    echo '<div id="result"></div>';
    ?>

    <script>
    // JavaScript function to handle form submission
    document.getElementById("myForm").onsubmit = function (event) {
            event.preventDefault(); // Prevent the default form submission (page refresh)

            var form = event.target;
            var formData = new FormData(form);

            // Send the form data to the PHP script using AJAX
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "Result.php");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Display the result on the page
                        document.getElementById("result").innerHTML = xhr.responseText;
                    } else {
                        console.error("Error: " + xhr.status);
                    }
                }
            };
            xhr.send(formData);
            window.location.href = "Result.php";
        };
    </script>

</body>

</html>