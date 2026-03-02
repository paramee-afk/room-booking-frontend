<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar_admin.php'; ?>

<div class="container py-5">
  <h3 class="fw-bold mb-4">Admin Dashboard</h3>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="kpi-card shadow-sm">
        <p class="text-muted">จำนวนห้องทั้งหมด</p>
        <h2>12</h2> <!-- TODO: Backend -->
      </div>
    </div>

    <div class="col-md-4">
      <div class="kpi-card shadow-sm">
        <p class="text-muted">การจองวันนี้</p>
        <h2>5</h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="kpi-card shadow-sm">
        <p class="text-muted">รออนุมัติ</p>
        <h2 style="color:#dc2626;">3</h2>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>