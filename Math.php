<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Quiz: Math</title>
</head>

<body>
    <h1>Quiz: Math</h1>

    <h2>Answer the arithmetic questions.</h2>
    <hr>


    <?php
    // question arrays for the questions and answers
    $questions = array(
        1 => array("qts" => "8 + 5", "ans" => "13"),
        2 => array("qts" => "12 - 4", "ans" => "8"),
        3 => array("qts" => "3 × 6", "ans" => "18"),
        4 => array("qts" => "20 ÷ 4", "ans" => "5"),
        5 => array("qts" => "9 + 7", "ans" => "16"),
        6 => array("qts" => "15 - 9", "ans" => "6"),
        7 => array("qts" => "4 × 5", "ans" => "20"),
        8 => array("qts" => "18 ÷ 3", "ans" => "6"),
        9 => array("qts" => "6 + 11", "ans" => "17"),
        10 => array("qts" => "14 - 6", "ans" => "8")
    
        /* lol hard qns
        1 => array("qts" => "71 + 29", "ans" => "100"),
        2 => array("qts" => "89 - 36", "ans" => "53"),
        3 => array("qts" => "15 × 8", "ans" => "120"),
        4 => array("qts" => "144 ÷ 12", "ans" => "12"),
        5 => array("qts" => "56 + 19", "ans" => "75"),
        6 => array("qts" => "102 - 58", "ans" => "44"),
        7 => array("qts" => "9 × 13", "ans" => "117"),
        8 => array("qts" => "225 ÷ 15", "ans" => "15"),
        9 => array("qts" => "34 + 76", "ans" => "110"),
        10 => array("qts" => "81 - 29", "ans" => "52")
    */
    );

    // checks if the overall score has been set , if not, set to 0
    // Set other varibles to 0
    if (!isset($_SESSION["overall"]))
        $_SESSION["overall"] = 0;
        $_SESSION["score"] = 0;
        $_SESSION["correct"] = 0;
        $_SESSION["incorrect"] = 0;

    //Function to display question
    function displayQuestion($qtsPick)
    {
        $counter = 0;

        echo '<form id="myForm">';
        foreach ($qtsPick as $qtsNo => $value) {
            echo "<u>Question " . ($counter + 1) . "</u>: <i>" . $value["qts"] . "</i><br>";
            echo "<input type='number' name='answer" . $counter . "' required><br>";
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