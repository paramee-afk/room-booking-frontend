<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar_admin.php'; ?>

<div class="container mt-4">
    <h3 class="mb-4">Add New Room</h3>

    <div class="card card-modern p-4">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Room Name</label>
                <input type="text" name="room_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Capacity</label>
                <input type="number" name="capacity" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Room Image</label>
                <input type="file" name="room_image" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary btn-primary-custom">
                Add Room
            </button>

        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>