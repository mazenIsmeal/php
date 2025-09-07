<?php

$name = 'mazen';

echo $name;
echo '<br>';
var_dump($name); // عامل زي type of in js بيعرفني نوع المتغير ده ايه


define('status', false); // جملة ثابت

echo '<br>';

if (status) { // => (status === true) => ده معني اللي انا كاتبوا
    echo 'new user';
} else {
    echo 'this user not found in database';
}
echo '<br>';


// ______________ if ________________

$type = 25;

// test to if statement
if($type == 1) {
    echo 'حسابك ادمن';
} elseif ($type == 2) {
    echo 'حسابك عميل';
} else {
    echo 'حسابك غير معروف';
}

echo '<br>';

// Array
// index in array
// index in array start in => 0
$arr = array('mazen', 'ashraf', 'ismeal', 'ail');
echo $arr['1'];

echo '<br>';

// Associative array => الاندكس بتاعه بالاسم مش بارقم 
$assoc = array('mazen' => 20, 'ashraf' => 30, 'ismeal' => 50, 'ail' => 60);
echo $assoc['mazen'];

echo '<br>';

// Multi Array
$multiArr = array(
    array('mazen', 'cairo', 24),
    array('ashraf', 'alx', 40),
    array('ismeal', 'mancrh', 24)
);

echo 'name: ' . $multiArr['1']['0'];
echo '<br>';
echo 'city: ' . $multiArr['1']['1'];
echo '<br>';
echo 'age: ' . $multiArr['1']['2'];

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    
    <select class="form-select" aria-label="Default select example">
        <option selected>Open this select menu</option>
        <?php
            // <!-- While loop for php -->
            // $i = 1950;
            // while($i <= date('Y')) {
            //     echo "<option value=''>".$i."</option>";
            //     $i++;
            // }

            // for Loop for php
            // for($i=1950;$i <= date('Y'); $i++) {
            //     echo "<option value=''>".$i."</option>";
            // }

            // foreach for php
            // step 1 (array)
            $arr = array('القاهرة', 'الاسكندرية', 'المنيا', 'الاسماعلية', 'بور سعيد');

            // step 2
            // foreach
            foreach($arr as $newArr) {
                echo "<option>".$newArr."</option>";
            }

        ?>

    </select>

</body>
</html>