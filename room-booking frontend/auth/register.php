<?php include '../includes/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 register-card">
        <h3 class="text-center mb-4 text-primary">Create Account</h3>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register</button>

            <div class="text-center mt-3">
                <small>Already have an account? 
                    <a href="login.php" class="text-decoration-none text-primary fw-bold">Login</a>
                </small>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>