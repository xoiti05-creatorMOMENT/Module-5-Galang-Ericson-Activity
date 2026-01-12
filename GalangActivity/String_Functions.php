<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset="UTF-8">
    <title>Galang Strings</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #964141;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .sweet {
            width: 100%;
            display: flex;
            justify-content: center;
        }
        .choco {
            background-color: rgba(88, 37, 33);
            max-width: 1000px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
        }
        .front {
            width: 100%;
            height: 150px;
            background: url('images/images1.jpg') no-repeat center center;
            background-size: cover;
        }
        h2 {
            color: #EDE6D6
            text-align: center;
            margin: 20px 20px 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 35px;
        }
        th, td {
            border: 2px solid  #fdf7e7;
            padding: 10px;
            text-align: right;
        }
        th {
            background-color: #d2696e;
            color: black;
        }
        tr:nth-child(even) {
            background-color: #fdf7e7;
        }
    </style>
</head>
<body>

<div class="sweet">
    <div class="choco">
        <div class="front"></div>
        <h2> Chocolate PHP </h2>
        <table>
            <tr><th>Category</th><th>Function</th><th>Result</th></tr>  
            <?php
              $school = "HOLY ANGEL UNIVERSITY";
              echo "<tr><td rowspan='3'>Changing Case</td><td>Lowercase</td><td>" . strtolower($school) . "</td></tr>";
              echo "<tr><td>Uppercase</td><td>" . strtoupper($school) . "</td></tr>";
              echo "<tr><td>Words</td><td>" . ucwords(strtolower($school)) . "</td></tr>";

              $name = "Ericson Galang";
              echo "<tr><td rowspan='2'>Counting</td><td>Number Of Characters</td><td>" . strlen($name) . " characters</td></tr>";
              echo "<tr><td>Number Of Words</td><td>" . str_word_count($name) . " words</td></tr>";


              $cool = "Hi World!";
              echo "<tr><td rowspan='6'>Trim & Replace</td><td>Remove whitespaces from left</td><td>'" . ltrim($cool) . "'</td></tr>";
              echo "<tr><td>Remove whitespaces from right</td><td>'" . rtrim($cool) . "'</td></tr>";
              echo "<tr><td>Remove whitespaces from left and right</td><td>'" . trim($cool) . "'</td></tr>";
              echo "<tr><td>String replace</td><td>" . str_replace("World", "PHP", $cool) . "</td></tr>";
              echo "<tr><td>String ireplace</td><td>" . str_ireplace("hello", "Hi", $cool) . "</td></tr>";
              echo "<tr><td>String Repeat</td><td>" . str_repeat("🍫", 5) . "</td></tr>";

              echo "<tr><td rowspan='10'>Other Functions</td><td>String Reverse</td><td>" . strrev("Coding") . "</td></tr>";
              echo "<tr><td>String Shuffle</td><td>" . str_shuffle("Candy") . "</td></tr>";
              echo "<tr><td>String Split</td><td>" . implode(", ", str_split("Angel")) . "</td></tr>";
              echo "<tr><td>Substring</td><td>" . substr("University", 0, 5) . "</td></tr>";
              echo "<tr><td>Position of substring</td><td>" . strpos("Hello PHP", "PHP") . "</td></tr>";
              echo "<tr><td>Contains substring</td><td>" . (str_contains("Learn PHP", "PHP") ? "Yes" : "No") . "</td></tr>";
              echo "<tr><td>String starts with</td><td>" . (str_starts_with("Hello World", "Hello") ? "Yes" : "No") . "</td></tr>";
              echo "<tr><td>String ends with</td><td>" . (str_ends_with("index.php", ".php") ? "Yes" : "No") . "</td></tr>";
              echo "<tr><td>Similar Text</td><td>" . similar_text("cat", "cut", $percent) . " chars, " . round($percent, 2) . "%</td></tr>";
              echo "<tr><td>Levenshtein</td><td>" . levenshtein("kitten", "sitting") . "</td></tr>";
          ?>
        </table>
    </div>
</div>
</body>
</html>
