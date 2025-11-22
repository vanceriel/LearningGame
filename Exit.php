<?php
session_start()

?>

<!DOCTYPE html>
<html>
<title>Exit</title>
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
    <h1>Summary</h1>
    <hr style="height:2px;border-width:0;color:gray;background-color:gray">
</header>

<body>
    <h3>
        Nickname:
        <?php echo $_SESSION['nickName']; ?>
    </h3>
    <strong>Overall score for the attempt: </strong>
    <?php echo $_SESSION['overall']; ?>

    <br>
    <hr>
    <?php
    // Update leaderboard before destroying session
    $nickname = $_SESSION['nickName'];
    $finalScore = $_SESSION['overall'];
    $topic = $_SESSION['topic']; ?>
    
	<?php
    // Redirect to leaderboard with score data
    echo "<script>
	window.setTimeout(function(){
        window.location.href = 'Leaderboard.php?name=" . urlencode($nickname) . 
       "&score=" . urlencode($finalScore) . 
	"&topic=" . urlencode($topic) . "';}, 5000);
    </script>";
    
    ?>

    <button class="button" onclick="changePage('LearningGame')">
        <label>New Attempt</label></button>
    
    <?php 
    // Destroy session after ensuring data is sent
    session_destroy(); ?>

    <script>
        function changePage(pageName) {
            window.location.replace(pageName + ".php");
        }

    </script>
</body>

</html>