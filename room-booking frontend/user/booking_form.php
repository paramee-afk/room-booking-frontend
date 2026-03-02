<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar_user.php'; ?>

<div class="container mt-5">
    <div class="card card-modern p-4">
        <h4 class="mb-4 text-primary">Room Booking Form</h4>

        <form action="" method="POST">

            <div class="mb-3">
                <label class="form-label">Select Room</label>
                <select class="form-select" required>
                    <option>Meeting Room A</option>
                    <option>Meeting Room B</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Booking Date</label>
                <input type="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">End Time</label>
                <input type="time" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary-custom">Submit Booking</button>

        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>