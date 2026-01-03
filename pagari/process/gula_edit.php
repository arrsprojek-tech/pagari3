<?php
include "inc/config.php";
include "inc/auth.php";
include "inc/header.php";
include "inc/sidebar.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

if (!$id) {
  header("Location: gula_input.php");
  exit;
}

$q = mysqli_query(
  $conn,
  "SELECT * FROM blood_sugar
   WHERE id = $id AND user_id = $user_id"
);

$data = mysqli_fetch_assoc($q);

if (!$data) {
  header("Location: gula_input.php");
  exit;
}
?>

<div class="section">
  <h2>Edit Data Gula Darah</h2>

  <div class="card">
    <form
      method="POST"
      action="process/gula_update.php"
      class="gula-form">

      <input type="hidden" name="id" value="<?= $data['id']; ?>">

      <div>
        <label>Hasil cek gula (mg/dL)</label>
        <input
          type="number"
          name="nilai"
          value="<?= htmlspecialchars($data['nilai']); ?>"
          required>
      </div>

      <div>
        <label>Waktu</label>
        <input
          type="datetime-local"
          name="tanggal"
          value="<?= date('Y-m-d\TH:i', strtotime($data['tanggal'])); ?>"
          required>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn-primary">
          Simpan Perubahan
        </button>
        <a href="gula_input.php" class="btn-secondary">
          Batal
        </a>
      </div>

    </form>
  </div>
</div>

<?php include "inc/footer.php"; ?>
