<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
        }
        .leaderboard-container {
            text-align: center;
            width: 100%;
        }
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 0 auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="leaderboard-container">
        <h2>Leaderboard</h2>
        <button onclick="sortTableByName()">Sort by Name</button>
        <button onclick="sortTableByScore()">Sort by Score</button>

        <?php
        $scoreboardFile = 'leaderboard.txt';

         // Accumulate scores for existing users
         $scores = [];
         $userFound = false; 

        // Ensure leaderboard file exists and is writable
        if (!file_exists($scoreboardFile)) {
            touch($scoreboardFile);
            chmod($scoreboardFile, 0666);
        }

        // Get new score data from URL parameters
        $newName = isset($_GET['name']) ? $_GET['name'] : '';
        $newScore = isset($_GET['score']) ? intval($_GET['score']) : 0;
        $newTopic = isset($_GET['topic']) ? $_GET['topic'] : '';
        
        // Read existing scores
        if (file_exists($scoreboardFile)) {
        $lines = file($scoreboardFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
            foreach ($lines as $line) {
                // Ensure line has at least 3 parts: name, score, topic
                $scoreData = explode(': ', $line);
                if (count($scoreData) >= 3) {

                    
                    $existingName = trim($scoreData[0]);
                    $existingScore = intval(trim($scoreData[1]));
                    $existingTopic = trim($scoreData[2]);
                    

                    
                    // Update score if user exists
                    if ($existingName === $newName) {
                        $scores[] = [
                            'name' => $existingName, 
                            'score' => $existingScore + $newScore, 
                            'topic' => $newTopic 
                        ];
                        $userFound = true; 
                    } 
                    else {
                        $scores[] = [
                            'name' => $existingName, 
                            'score' => $existingScore, 
                            'topic' => $existingTopic
                        ];
                    }
                    
                }
            }
        }

        // Add new user if not updated
        if (!$userFound) { 
            $scores[] = [
                'name' => $newName, 
                'score' => $newScore, 
                'topic' => $newTopic 
            ];
        }

        // Write updated scores back to file
        $outputLines = [];
        foreach ($scores as $score) {
            $outputLines[] = $score['name'] . ' : ' . $score['score'] . ' : ' . $score['topic'];
        }
        file_put_contents($scoreboardFile, implode(PHP_EOL, $outputLines) . PHP_EOL);

        // Sorting functions
        function sortByName($a, $b) {
            return strcmp($a['name'], $b['name']);
        }

        function sortByScore($a, $b) {
            return $b['score'] - $a['score'];
        }

        // Apply sorting
        if (!empty($scores)) {
            if (isset($_GET['sort'])) {
                switch ($_GET['sort']) {
                    case 'name':
                        usort($scores, 'sortByName');
                        break;
                    case 'score':
                        usort($scores, 'sortByScore');
                        break;
                }
            } else {
                usort($scores, 'sortByName');
            }

            // Display leaderboard
            echo "<table><tr><th>Name</th><th>Score</th><th>Topic</th></tr>"; 
            foreach ($scores as $scoreEntry) {
                echo "<tr><td>" . htmlspecialchars($scoreEntry['name']) . "</td>
                          <td>" . $scoreEntry['score'] . "</td>
                          <td>" . htmlspecialchars($scoreEntry['topic']) . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No scores available.</p>";
        }
        ?>

        <form method="post" action="LearningGame.php">
            <input type="submit" value="Return to Quiz">
        </form>
    </div>

    

    <script>
        function sortTableByName() {
            window.location.href = "Leaderboard.php?sort=name";
        }

        function sortTableByScore() {
            window.location.href = "Leaderboard.php?sort=score";
        }

    </script>
</body>
</html>