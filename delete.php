


<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "xyz");
session_start();
$id = $_GET['id'];

// Delete main image
$query = "SELECT * FROM students WHERE id = $id";
$result =  mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$img = $row['image'];
if(file_exists("pic/".$img)){
    unlink("pic/".$img);
}
// Delete additional images
$query2 = "SELECT * FROM student_images WHERE student_id = $id";
$result2 = mysqli_query($conn, $query2);
while ($row2 = mysqli_fetch_assoc($result2)) {
    $img2 = $row2['image'];
    if(file_exists("pic/".$img2)){
        unlink("pic/".$img2);
    }
}
// Delete records from database
$query3 = "DELETE FROM student_images WHERE student_id = $id";
mysqli_query($conn, $query3);

$query4 = "DELETE FROM students WHERE id = $id";
mysqli_query($conn, $query4);

$_SESSION['message'] = "Student deleted successfully!";
header("Location: index.php");
exit();
?>