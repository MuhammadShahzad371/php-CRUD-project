


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Insert Student</title>
</head>
<button class="btn btn-primary m-3"><a href="index.php" class="text-white text-decoration-none"> <i class="fa-solid fa-arrow-left fa-fade"></i> Back to Home </a></button>
<body>
    <form action="insert.php" method="post" class="container mt-5" style="max-width: 500px;" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" class="form-control" id="age" name="age" required>
        </div>

        <div class="mb-3">
            <label for="class" class="form-label">Class</label>
            <input type="text" class="form-control" id="class" name="class" required>
        </div>

        <div class="mb-3">
            <label for="languages" class="form-label">Languages</label>
            <select name="languages" id="languages" class="form-control" required>
                <option value="">Select Languages</option>
                <option value="english">English</option>
                <option value="urdu">Urdu</option>
                <option value="hindi">Hindi</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <input type="radio" name="gender" id="male" value="male">
            <label for="male">Male</label>
            <input type="radio" name="gender" id="female" value="female">
            <label for="female">Female</label>
            <input type="radio" name="gender" id="other" value="other">
            <label for="other">Other</label>

        </div>

        <div class="mb-3">
            <label for="hobbies" class="form-label">Hobbies</label>
            <input type="checkbox" name="hobbies[]" id="reading" value="reading"> <label for="reading">Reading</label>
            <input type="checkbox" name="hobbies[]" id="writing" value="writing"><label for="writing">Writing</label>
            <input type="checkbox" name="hobbies[]" id="playing" value="playing"><label for="playing">Playing</label>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp,.avif" required>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label">Additional Images</label>
            <input type="file" class="form-control" id="images" name="images[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.avif" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Submit</button>

    </form>
</body>
</html>

<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "xyz");
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $class = $_POST['class'];
    $languages = isset($_POST['languages']) ? $_POST['languages'] : "";
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "";

 // Image upload handling   
    $image = $_FILES['image']['name'];
    $tmpimage = $_FILES['image']['tmp_name'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $imgname = pathinfo($image, PATHINFO_FILENAME);
    date_default_timezone_set("Asia/Karachi");
    $newname = $imgname . "_" . date("y-m-d-h-i-s.A") . "_" . rand(1000,9999) . "." . $ext;
    $allowed_ext = ["jpg", "jpeg", "png", "gif", "avif", "webp"];

    if($_FILES['image']['size'] > 2000000) {
        echo "Image size exceeds 2MB limit.";
        exit();
    }
    if (!in_array($ext, $allowed_ext)) {
        echo "Invalid file type.";
        exit();
    }
    $query = "INSERT INTO students (name, email, age, class, languages, gender, hobbies, image) 
          VALUES ('$name', '$email', '$age', '$class', '$languages', '$gender', '$hobbies', '$newname')";
    if(mysqli_query($conn, $query)) {
        move_uploaded_file($tmpimage, "pic/" . $newname);


        $last_id = mysqli_insert_id($conn);   // last inserted record ki id
// Multiple images ke liye loop
        if (isset($_FILES['images'])) {
            $images = $_FILES['images'];

            for ($i = 0; $i < count($images['name']); $i++) {
                $img_name = $images['name'][$i];
                $img_tmp = $images['tmp_name'][$i];
                $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
                $img_name = pathinfo($img_name, PATHINFO_FILENAME);
                $new_name = $img_name . "_" . date("y-m-d-h-i-s.A") . "_" . rand(1000,9999) . "." . $img_ext;
                
                if($_FILES['images']['size'][$i] > 2000000) {
                    echo "Image size exceeds 2MB limit for file: " . $img_name;
                    continue;
                }
                
                if (!in_array($img_ext, $allowed_ext)) {
                    echo "Invalid file type for image: " . $img_name;
                    continue;
                }
                $img_query = "INSERT INTO student_images (student_id, image) VALUES ('$last_id', '$new_name')";
                if (mysqli_query($conn, $img_query)) {
                    move_uploaded_file($img_tmp, "pic/" . $new_name);
                } else {
                    echo "Error inserting image record: " . mysqli_error($conn); 
                }
            }
        }
        $_SESSION['message'] = "Record inserted successfully.";
        header("Location: index.php");
    } else {
        echo "Error inserting record: " . mysqli_error($conn);
    }
}
?>