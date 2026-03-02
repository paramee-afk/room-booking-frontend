<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar_admin.php'; ?>

<div class="container py-5">
  <h3 class="fw-bold mb-4">รายการรออนุมัติ</h3>

  <table class="table table-hover bg-white shadow-sm rounded">
    <thead>
      <tr>
        <th>ชื่อ</th>
        <th>ห้อง</th>
        <th>วันที่</th>
        <th>เวลา</th>
        <th>สถานะ</th>
        <th>จัดการ</th>
      </tr>
    </thead>
    <tbody>
      <!-- TODO: Backend loop -->
      <tr>
        <td>Pam</td>
        <td>ห้อง A</td>
        <td>02/03/2026</td>
        <td>09:00-11:00</td>
        <td><span class="badge bg-warning text-dark">รออนุมัติ</span></td>
        <td>
          <button class="btn btn-success btn-sm">Approve</button>
          <button class="btn btn-danger btn-sm">Reject</button>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<?php include '../includes/footer.php'; ?>