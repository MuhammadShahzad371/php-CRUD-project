<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "xyz");
$id = $_GET['id'];

// Handle delete image
if(isset($_POST['delete_img'])){
    $img_id = $_POST['img_id'];
    $q = "SELECT image FROM student_images WHERE id=$img_id AND student_id=$id";
    $r = mysqli_query($conn, $q);
    $row_img = mysqli_fetch_assoc($r);
    
    if($row_img){
        $file_path = "pic/".$row_img['image'];
        if(file_exists($file_path)){
            unlink($file_path);
        }
        mysqli_query($conn, "DELETE FROM student_images WHERE id=$img_id");
    }
}


$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<?php
if(isset($_POST['submit'])){
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $age = isset($_POST['age']) ? $_POST['age'] : '';
    $class = isset($_POST['class']) ? $_POST['class'] : '';
    $languages = isset($_POST['languages']) ? $_POST['languages'] : "";
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "";

    // Single Image Update
    if(!empty($_FILES['image']['name'])){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $base = pathinfo($image, PATHINFO_FILENAME);

        $allowed = ["jpg","jpeg","png","gif","webp","avif"];

        if(file_exists("pic/".$row['image'])){
            unlink("pic/".$row['image']);
        }

        $new_image = $base."_".time().".".$ext;

        if(move_uploaded_file($tmp,"pic/".$new_image)){
            mysqli_query($conn,
            "UPDATE students SET name='$name',
            email='$email', age='$age', class='$class', languages='$languages', gender='$gender', hobbies='$hobbies', image='$new_image' WHERE id=$id");
        }
    } else {
        mysqli_query($conn,
        "UPDATE students SET name='$name',
        email='$email', age='$age', class='$class', languages='$languages', gender='$gender', hobbies='$hobbies' WHERE id=$id");
    }

    // Multi Image Insert
    if(!empty($_FILES['images']['name'][0])){
        for($i=0;$i<count($_FILES['images']['name']);$i++){
            $img_name = $_FILES['images']['name'][$i];
            $tmp = $_FILES['images']['tmp_name'][$i];
            $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
            $base = pathinfo($img_name, PATHINFO_FILENAME);

            $new_img = $base."_".time()."_".$i.".".$ext;

            if(move_uploaded_file($tmp,"pic/".$new_img)){
                mysqli_query($conn,
                "INSERT INTO student_images (student_id,image)
                VALUES ('$id','$new_img')");
            }
        }
    }

    $_SESSION['message'] = "Record updated successfully";
    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<form action="edit.php?id=<?php echo $row['id']; ?>" method="post" 
class="container mt-5" style="max-width: 500px;" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name"
        value="<?php echo $row['name']; ?>" >
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email"
        value="<?php echo $row['email']; ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Age</label>
        <input type="number" class="form-control" name="age"
        value="<?php echo $row['age']; ?>" >
    </div>
    <div class="mb-3">
        <label class="form-label">Class</label>
        <input type="text" class="form-control" name="class"
        value="<?php echo $row['class']; ?>" >
    </div>
    <div class="mb-3">
        <label class="form-label">Languages</label>
        <select name="languages" class="form-control">
            <option value="">Select Languages</option>
            <option value="english" <?php if(isset($row['languages']) && $row['languages']==='english') echo 'selected'; ?>>English</option>
            <option value="urdu" <?php if(isset($row['languages']) && $row['languages']==='urdu') echo 'selected'; ?>>Urdu</option>
            <option value="hindi" <?php if(isset($row['languages']) && $row['languages']==='hindi') echo 'selected'; ?>>Hindi</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Gender</label>
        <div>
            <input type="radio" name="gender" id="male" value="male" <?php if(isset($row['gender']) && $row['gender']==='male') echo 'checked'; ?>> <label for="male">Male</label>
            <input type="radio" name="gender" id="female" value="female" <?php if(isset($row['gender']) && $row['gender']==='female') echo 'checked'; ?>> <label for="female">Female</label>
            <input type="radio" name="gender" id="other" value="other" <?php if(isset($row['gender']) && $row['gender']==='other') echo 'checked'; ?>> <label for="other">Other</label>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Hobbies</label>
        <?php $hobby_arr = array_filter(array_map('trim', explode(',', $row['hobbies']))); ?>
        <div>
            <input type="checkbox" name="hobbies[]" id="reading" value="reading" <?php if(in_array('reading', $hobby_arr)) echo 'checked'; ?>> <label for="reading">Reading</label>
            <input type="checkbox" name="hobbies[]" id="writing" value="writing" <?php if(in_array('writing', $hobby_arr)) echo 'checked'; ?>> <label for="writing">Writing</label>
            <input type="checkbox" name="hobbies[]" id="playing" value="playing" <?php if(in_array('playing', $hobby_arr)) echo 'checked'; ?>> <label for="playing">Playing</label>
        </div>
    </div>

    <!-- Single Image -->
    <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" class="form-control" name="image">
        <div class="mt-2">
            <label>Current Image</label><br>
            <img src="pic/<?php echo $row['image']; ?>" width="60" height="60">
        </div>
    </div>

    <!-- Multi Images -->
    <div class="mb-3">
        <label class="form-label">Multi Images</label><br>

        <?php
        $q = "SELECT id, image FROM student_images WHERE student_id=".$row['id'];
        $r = mysqli_query($conn, $q);
        while($im = mysqli_fetch_assoc($r)){
            echo "
            <div style='position:relative;display:inline-block;margin:5px;'>
                <img src='pic/".$im['image']."' width='70' height='70'
                style='border-radius:6px;'>

                <button type='button'
                style='position:absolute;top:-8px;right:-8px;
                background:red;color:white;border:none;
                border-radius:50%;width:24px;height:24px;
                cursor:pointer;'
                data-id='".$im['id']."'
                onclick='delImg(this)'>

                <i class='fa-solid fa-xmark'></i>
                </button>
            </div>
            ";
        }
        ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Add More Images</label>
        <input type="file" class="form-control" name="images[]" multiple>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">
        Submit
    </button>
</form>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="post"
action="edit.php?id=<?php echo $row['id']; ?>">
    <input type="hidden" name="delete_img" value="1">
    <input type="hidden" name="img_id" id="img_id">
</form>

<script>
function delImg(btn){
        var id = btn.getAttribute("data-id");
        document.getElementById("img_id").value = id;
        document.getElementById("deleteForm").submit();}
</script>
</body>
</html>

