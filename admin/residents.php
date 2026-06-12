<?php
session_start();
include '../includes/db.php';

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $query = "DELETE FROM residents WHERE id=$id";
    mysqli_query($conn, $query);

    header("Location: residents.php");
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Residents Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-3">
    <a href="dashboard.php" class="btn btn-success btn-sm">
        ⬅ Back to Dashboard
    </a>
</div>

<div class="container py-5">

    <h2 class="text-primary">Residents Management</h2>

    <!-- ADD RESIDENT FORM -->
    <form method="POST" class="mt-4">

        <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>

        <input type="number" name="age" class="form-control mb-2" placeholder="Age" required>

        <input type="text" name="gender" class="form-control mb-2" placeholder="Gender" required>

        <input type="text" name="room_no" class="form-control mb-2" placeholder="Room No" required>

        <textarea name="medical_condition" class="form-control mb-2" placeholder="Medical Condition" required></textarea>

        <button type="submit" name="add" class="btn btn-success">Add Resident</button>

    </form>

    <?php

    // INSERT DATA
    if (isset($_POST['add'])) {

        $name = $_POST['name'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $room_no = $_POST['room_no'];
        $medical_condition = $_POST['medical_condition'];

        $query = "INSERT INTO residents (name, age, gender, room_no, medical_condition)
                  VALUES ('$name', '$age', '$gender', '$room_no', '$medical_condition')";

        mysqli_query($conn, $query);
    }

    ?>

    <!-- DISPLAY TABLE -->
    <table class="table table-bordered mt-5">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Room</th>
            <th>Condition</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM residents ORDER BY id DESC");

        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><?php echo $row['gender']; ?></td>
            <td><?php echo $row['room_no']; ?></td>
            <td><?php echo $row['medical_condition']; ?></td>
<td>
    <a href="edit_resident.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="residents.php?delete=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete this resident?')">
       Delete
    </a>
</td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>