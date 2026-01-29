<?php
// ====== ข้อมูลนักศึกษา ======
$university = "มหาวิทยาลัยราชภัฏอุดรธานี";
$faculty = "คณะวิทยาศาสตร์";
$major = "สาขาวิทยาการคอมพิวเตอร์";

$student_name = "ชื่อ-นามสกุล นักศึกษา";
$student_id = "รหัสนักศึกษา";
$intro = "สวัสดีครับ นี่คือการบ้านวิชา PHP เรื่อง Loop";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>HW01 PHP Loop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>HW01 : PHP Loop</h1>

    <!-- ข้อมูลนักศึกษา -->
    <div class="card">
        <h2>ข้อมูลนักศึกษา</h2>
        <p><b>มหาวิทยาลัย:</b> <?= $university ?></p>
        <p><b>คณะ:</b> <?= $faculty ?></p>
        <p><b>สาขา:</b> <?= $major ?></p>
        <p><b>ชื่อ-นามสกุล:</b> <?= $student_name ?></p>
        <p><b>รหัสนักศึกษา:</b> <?= $student_id ?></p>
        <p><?= $intro ?></p>
    </div>

    <!-- Loop: For -->
    <div class="card">
        <h2>Loop : for</h2>
        <pre>
<?php
for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "\n";
}
?>
        </pre>
    </div>

    <!-- Loop: While -->
    <div class="card">
        <h2>Loop : while</h2>
        <pre>
<?php
$i = 1;
while ($i <= 3) {
    for ($j = 1; $j <= 4; $j++) {
        echo $i . " ";
    }
    echo "\n";
    $i++;
}
?>
        </pre>
    </div>

    <!-- Loop: Do While -->
    <div class="card">
        <h2>Loop : do while</h2>
        <pre>
<?php
$i = 3;
do {
    for ($j = 1; $j <= $i; $j++) {
        echo $i . " ";
    }
    echo "\n";
    $i--;
} while ($i >= 1);
?>
        </pre>
    </div>

    <!-- รูปแบบผสม -->
    <div class="card">
        <h2>Loop : แบบผสม</h2>
        <pre>
<?php
echo "*****\n";
for ($i = 1; $i <= 3; $i++) {
    echo "* ";
    for ($j = 1; $j <= 4; $j++) {
        echo $i;
    }
    echo " *\n";
}
echo "*****\n";
?>
        </pre>
    </div>

</div>

</body>
</html>
