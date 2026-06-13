<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            font-family:Arial, sans-serf;
            max-width:600px;
        }
        h1{
            color:#333;
        }
    </style>
</head>
<body>
    <div class="result">
        <h1>成績判定システム</h1>
        <h2>[個別成績]</h2>

        <?php
        $students = [
            ["name" => "田中太郎", "score" => 85],
            ["name" => "佐藤花子", "score" => 92],
            ["name" => "鈴木一郎", "score" => 78],
            ["name" => "高橋美咲", "score" => 65],
            ["name" => "伊藤健太", "score" => 58],
        ];

        function evaluateScore($score) {
            if($score >= 90){
                $evaluation = "A";
            }elseif($score >= 80){
                $evaluation = "B";
            }elseif($score >= 70){
                $evaluation = "C";
            }elseif($score >= 60){
                $evaluation = "D";
            }else{
                $evaluation = "F";
            }
            return ['evaluation' => $evaluation];
        }

        foreach ($students as $student){
            $result = evaluateScore($student['score']);
            echo $student['name'] . ": " . $student['score'] . "点 - " . $result['evaluation'] . "<br>";
        }
        ?>

        <h2>[統計情報]</h2>

        <?php
        $scores = [85,92,78,65,58];

        $passCount = 0;
        $failCount = 0;
        $totalScore = 0;

        foreach ($scores as $score){
            $totalScore += $score;

            if ($score >= 60){
                $passCount++;
            }else{
                $failCount++;
            }
        }

        $average = $totalScore / count($scores);

        echo "合格者数: " . $passCount . "人<br>";
        echo "不合格者数: " . $failCount . "人<br>";
        echo "平均点: " . $average . "点";
        ?>

        
    </div>
</body>
</html>