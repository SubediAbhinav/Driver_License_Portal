<?php
include 'db_connect.php';
$result = mysqli_query($conn, "SELECT * FROM exams");
while ($row = mysqli_fetch_assoc($result)) {
    echo "Exam Type: " . $row["exam_type"] . " | Date: " . $row["exam_date"] . "<br>";
}
?>