


<?php
session_start();
if (isset($_SESSION['message'])) {
   echo "<b>" . $_SESSION['message'] . "</b>";
   unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <title>CRUD practice</title>
</head>
<body>
 

      <button class="btn btn-primary m-3"><a href="insert.php" class="text-white text-decoration-none">Add New Student <i class="fa-solid fa-plus fa-fade fs-5"></i></a></button>
      <button class="btn btn-danger float-end m-3" onclick="return confirm('Are you sure you want to logout?')"><a href="logout.php" class="text-white text-decoration-none">Logout <i class="fa-solid fa-right-from-bracket fa-fade"></i></a></button>
  
   <table class="table table-bordered" style="width: 80%; margin: 20px auto; text-align: center;">
      <tr class="table-primary" style="font-weight: bold;">
         <th>Name</th>
         <th>Email</th>
         <th>Age</th>
         <th>Class</th>
         <th>Languages</th>
         <th>Gender</th>
         <th>Hobbies</th>
         <th>Main-Image</th>
         <th>images</th>
         <th>Action</th>
      </tr>
      <?php
      $conn = mysqli_connect("localhost", "root", "", "xyz");
      $query = "SELECT * FROM students";
      $result = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($result)) {
         ?>
         <tr class="table-secondary">
            <td><?php echo $row['name'] ?? ''; ?></td>
            <td><?php echo $row['email'] ?? ''; ?></td>
            <td><?php echo $row['age'] ?? ''; ?></td>
            <td><?php echo $row['class'] ?? ''; ?></td>
            <td><?php echo $row['languages'] ?? ''; ?></td>
            <td><?php echo $row['gender'] ?? ''; ?></td>
            <td><?php echo $row['hobbies'] ?? ''; ?></td>
            <td><img src='pic/<?php echo $row['image'] ?? ''; ?>' width='30' height='30'></td>
            <td>
               <?php
               $query2 = "SELECT * FROM student_images WHERE student_id = " . ($row['id'] ?? 0);
               $result2 = mysqli_query($conn, $query2);
               while ($row2 = mysqli_fetch_assoc($result2)) {
                  echo "<img src='pic/" . $row2['image'] . "' width='30' height='30'> ";
               }
               ?>
            </td>
            

       

            <td>
                <a href='edit.php?id=<?php echo $row['id']; ?>' class="btn btn-success btn-sm">Edit</a> 
                <a href='delete.php?id=<?php echo $row['id']; ?>' onclick="return confirm('Plz Confirm to delete this record')" class="btn btn-danger btn-sm">Delete</a>
            </td>
      <?php } ?>
   </table>
</body>
</html>