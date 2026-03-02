<?php include '../includes/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 login-card">
        <h3 class="text-center mb-4 text-primary">Login</h3>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>

            <div class="text-center mt-3">
                <small>Don't have an account? 
                    <a href="register.php" class="text-decoration-none text-primary fw-bold">Register</a>
                </small>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>