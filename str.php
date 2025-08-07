<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php in Working</title>
</head>
<body>
    <h1>My Name Is Wasif Ali</h1>
    <?php
    // here i will telling you about the variables
    $variable1 = 4;
    echo $variable1;
    echo "</br>";
    
    $variable2 = 2;
    echo $variable2;
    echo "</br>";

    echo "The addition of two variables is " . ($variable1 + $variable2);

    echo "</br>";

    //Now i will tell you about data types
    //strings
    //integer
    //boolean
    //array
    //object
    //null
    //float

    //to get the data type use a function which tell youor identify the data type

     var_dump(4);

    echo "</br>";
     var_dump("wasif");

    echo "</br>";

     var_dump(null);

    echo "</br>";

     var_dump(false);

         echo "</br>";

    var_dump([1,4,32]);

    echo "</br>";

    //Now i will tell you about if else statement

     $age = 73;

    if ($age>18) {
    echo "You can go to the party";
    }else if($age==7){
        echo "Your age is 7";
    }
    else {
    echo "You can not go to the party";
        
    };


    //Now i will tell you about the Loops 

    //while loop

    $number = 1;

    while ($number <= 10) {
        echo "the number is :$number </br>";
        $number++;  
    };

    //Do While loop

        
        $a = 1;

        do {
            echo "Number is: $a <br>";
            $a++;
        } while ($a <= 5);

    //For Loop

    $b;
    for ($b=1; $b<=10; $b++) { 
        echo "the value of b is $b </br>";
    };

    //ForEach Loop

    $arr = array("Java","Python","DotNet");
    foreach ($arr as $lang) {
        echo "$lang</br>";
    };

    function print_numb($number){
        echo "</br> your number is ";
        echo $number;
    };
    print_numb(23);

    ?>
</body>
</html>
