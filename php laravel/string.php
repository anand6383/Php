<!DOCTYPE html>
<head><title>String</title>
<style>
    body{
        background-color: aqua;
        text-align: center;
    }
    p{
        color:black;
        border: 1px solid black;
        border-radius: 20px;
    }
</style>
</head>
<body>
    <div>
        <p> 
            <?php 
            $x="welcome to";
            echo "$x php class";
         ?>
             </p>

            <p>
                <?php
                $y="welcome to php Learning part";
                $x="laravel is php framework";
                $Z="THE STRING IS CHANGE LOWERCASE";
               echo "The String Length is: " . strlen( $y) . "<br>";
                echo "Welcome letter Length is:" .strlen(string: "welcome") ."<br>";
                echo  "Welcome to php Learning part. word count is:";
                echo str_word_count(string:$y) ."<br>";
              
               
                echo str_word_count(string: "hello");
                echo "strops: search for a specific text:";
            echo strpos(haystack: "hello world", needle: "world") . "<br>";
            echo strpos(haystack: $y, needle:"session") . "<br>";
            echo "converting the string to uppercase:";
            echo strtoupper(string: $y) . "<br>";
            echo "converting the string to lowercase:";
            echo strtolower(string: $Z) . "<br>";
            echo strtolower(string: "CHANGE THE TEXT LOWERCASE") . "<br>";
            echo str_replace(search:"welcome", replace:"Good afternoon", subject:$y)."<br>";
            echo "reverse a string:" . "<br>";
            echo strrev(string: "Hello World") . "<br>";
            echo "to Trim white spaces:" . "<br>";
            echo trim(string: $y);
            echo "explode: to Convert string into array:" . "<br>";
            $z=explode(separator: " ", string: $y);
            print_r($z);    
            echo "string concatenation" . "<br>";
            echo $y . " " . $x;
            ?>

           
        </p>
    </div>
</body>
</html>