<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar_user.php'; ?>

<div class="container mt-5">
    <h3 class="mb-4 fw-bold text-primary">My Bookings</h3>

    <div class="card card-modern p-4">
        <table class="table">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Meeting Room A</td>
                    <td>2026-03-10</td>
                    <td>09:00 - 11:00</td>
                    <td><span class="badge badge-approved">Approved</span></td>
                </tr>

                <tr>
                    <td>Meeting Room B</td>
                    <td>2026-03-12</td>
                    <td>13:00 - 15:00</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>