<?php

function primenumber($num) {
    if ($num <= 1) {
        return false;

    }

    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            return false; 
        }

    }

    return true; 
}




$number = 69;

if (primenumber($number)) {
    echo $number . " Is a prime number .";
}  else {
    echo $number . " Is not a prime number .";
} 



?>

