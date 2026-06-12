<?php
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM residents WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $room_no = $_POST['room_no'];
    $medical_condition = $_POST['medical_condition'];

    $query = "UPDATE residents SET 
              name='$name',
              age='$age',
              gender='$gender',
              room_no='$room_no',
              medical_condition='$medical_condition'
              WHERE id=$id";

    mysqli_query($conn, $query);

    header("Location: residents.php");
}
?>

<form method="POST" class="container mt-5">

    <h3>Edit Resident</h3>

    <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control mb-2">

    <input type="number" name="age" value="<?php echo $row['age']; ?>" class="form-control mb-2">

    <input type="text" name="gender" value="<?php echo $row['gender']; ?>" class="form-control mb-2">

    <input type="text" name="room_no" value="<?php echo $row['room_no']; ?>" class="form-control mb-2">

    <textarea name="medical_condition" class="form-control mb-2"><?php echo $row['medical_condition']; ?></textarea>

    <button name="update" class="btn btn-primary">Update</button>

</form>