<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="container py-5">
    <h2>Contact Us</h2>

    <?php
    if (isset($_POST['submit'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $query = "INSERT INTO messages (name, email, subject, message)
                  VALUES ('$name', '$email', '$subject', '$message')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success'>Message sent successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Something went wrong!</div>";
        }
    }
    ?>

    <form method="POST" class="mt-4">

        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>

        <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>

        <input type="text" name="subject" class="form-control mb-3" placeholder="Subject" required>

        <textarea name="message" class="form-control mb-3" placeholder="Your Message" required></textarea>

        <button type="submit" name="submit" class="btn btn-primary w-100">
            Send Message
        </button>

    </form>
</div>

<?php include 'includes/footer.php'; ?>