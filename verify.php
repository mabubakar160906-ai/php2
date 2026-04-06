<?php
function checkVotingAge(){
    $fullName = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];
    $currentYear = 2026;
    $age = $currentYear - $birthYear;

    if($age>=18){
        echo "<h1 style='color:green;text-align: center;margin-top: 50px;'>verification successful,$fullName</h1>";
    }
    else
        {
         echo "<h1 style='color:red;text-align: center;margin-top: 50px;'>Acess Denied: under 18 ,$fullName</h1>";
        }
}
checkVotingAge();
?>