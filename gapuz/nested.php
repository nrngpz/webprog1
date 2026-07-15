<?php
$score = 75;
$attendance = 90;

if ($score >= 80) {
    if ($attendance >= 85) {
        echo "Passed with honors";
    } 
    else {
        echo "Passed but needs to improve attendance";
    }
}    

else {
    echo "Failed";
}
?>