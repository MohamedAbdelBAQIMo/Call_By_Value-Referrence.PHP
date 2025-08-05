<?php
//Calling By Value
function addOne(int $number):int{
 $number++;
 return $number;
}
//Calling Here By Value
$a = 10;
$New_Num = addOne($a);
echo "The Original Number: " . $a ."\n";
echo "The New Number: " . $New_Num ."\n";


//Calling By Refference  --> Inspired From Pointers C++ --> Refer To Address Of Variable At Memory
function addSum(int &$number, int&$number2):int{
    $number++;
    $number2++;
    return $number + $number2;
}
$a = 20;
$b = 40;
$Result = addSum($a, $b);
echo "Number_1 After Adding One: " . $a ."\n";
echo "Number_2 After Adding One: " . $b ."\n";
echo "The Result: " . $Result ."\n";
//The End OF The Lesson
//Thanks To God
//Mohamed Abdel Baqi
//Abdel Baqi Code Art
?>