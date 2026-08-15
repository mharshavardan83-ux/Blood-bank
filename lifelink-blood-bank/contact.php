<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - LifeLink Blood Bank</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🩸 LifeLink</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contact Section -->
<div class="container py-5">

    <h1 class="text-center text-danger mb-5">Contact Us</h1>

    <div class="row">

        <div class="col-md-6">

            <h4>Blood Bank Details</h4>

            <p><strong>📍 Address:</strong> Hyderabad, Telangana</p>

            <p><strong>📞 Phone:</strong> +91 9989864734</p>

            <p><strong>📧 Email:</strong> support@lifelink.com</p>

            <p><strong>🕒 Timings:</strong> 24 × 7</p>

        </div>

        <div class="col-md-6">

            <form>

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Message</label>
                    <textarea class="form-control" rows="5"></textarea>
                </div>

                <button class="btn btn-danger">
                    Send Message
                </button>

            </form>

        </div>

    </div>

</div>

<footer class="bg-danger text-white text-center p-3">
    <p>© 2026 LifeLink Blood Bank</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>