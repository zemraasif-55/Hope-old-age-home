<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="container py-5">
    <h2>Become a Volunteer</h2>

    <?php
    if (isset($_POST['submit'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $message = $_POST['message'];

        $query = "INSERT INTO volunteers (name, email, phone, message)
                  VALUES ('$name', '$email', '$phone', '$message')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success'>Thank you! You are registered as a volunteer.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error occurred!</div>";
        }
    }
    ?>

    <form method="POST" class="mt-4">
        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>

        <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>

        <input type="text" name="phone" class="form-control mb-3" placeholder="Phone Number" required>

        <textarea name="message" class="form-control mb-3" placeholder="Why do you want to volunteer?" required></textarea>

        <button type="submit" name="submit" class="btn btn-primary w-100">
            Submit
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>