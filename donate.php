<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="container py-5">
    <h2>Donate for Old Age Home</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $amount = $_POST['amount'];
        $message = $_POST['message'];

        $query = "INSERT INTO donations (name, email, amount, message)
                  VALUES ('$name', '$email', '$amount', '$message')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success text-center'>Thank you for your donation!</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>Something went wrong!</div>";
        }
    }
    ?>

    <form method="POST" class="mt-4">

        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>

        <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>

        <input type="number" name="amount" class="form-control mb-3" placeholder="Donation Amount" required>

        <textarea name="message" class="form-control mb-3" placeholder="Message (optional)"></textarea>

        <button type="submit" class="btn btn-primary w-100">
            Donate Now
        </button>

    </form>
</div>

<?php include 'includes/footer.php'; ?>