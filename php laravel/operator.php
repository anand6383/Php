<!DOCTYPE html>
<html>
<head>
    <title>Arithmetic Operations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: aquamarine;
            padding: 20px;
        }
        .box {
            background: aqua;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            margin: auto;
            box-shadow: 0 0 5px gray;
        }
        h2 {
            text-align: center;
            color: green;
        }
        p {
            margin: 8px 0;
            color: black;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Arithmetic Operations</h2>

        <?php
        $x=10;
        $y=20;

        $add=$x+$y;
        $diff=$x-$y;
        $mul=$x*$y;
        $div=$x/$y;

        echo "<p>variable 1: $x</p>";
        echo "<p>variable 2: $y</p>";
        echo "<p>Addition: $add</p>";
        echo "<p>Subtraction: $diff</p>";
        echo "<p>Multiplication: $mul</p>";
        echo "<p>Division: $div</p>";
        ?>
    </div>
</body>
</html>