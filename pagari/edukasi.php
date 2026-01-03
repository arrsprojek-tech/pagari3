<?php
include "inc/config.php";
include "inc/auth.php";
include "inc/header.php";
include "inc/sidebar.php";
?>

<div class="section space-y-6">

  <div>
    <h2 class="text-xl font-semibold">Zona Edukasi</h2>
    <p class="text-sm text-gray-500">
      Informasi seputar gula, diabetes, dan pola hidup sehat.
    </p>
  </div>

  <div class="grid lg:grid-cols-2 gap-6">

<div class="card edu-card">
  <h3 class="edu-title">Batas Aman Gula Harian</h3>
  <img src="<?= url('assets/edukasi/edu-batas-aman-gula.jpg') ?>"
       alt="Batas Aman Gula Harian"
       class="edu-img">
</div>

<div class="card edu-card">
  <h3 class="edu-title">Gula Makanan Kemasan</h3>
  <img src="<?= url('assets/edukasi/edu-makanan-kemasan.png') ?>"
       alt="Gula Makanan Kemasan"
       class="edu-img">
</div>

<div class="card edu-card">
  <h3 class="edu-title">Diabetes Mellitus</h3>
  <img src="<?= url('assets/edukasi/edu-materi-dm.png') ?>"
       alt="Diabetes Mellitus"
       class="edu-img">
</div>

<div class="card edu-card">
  <h3 class="edu-title">Menu Makanan Sehat</h3>
  <img src="<?= url('assets/edukasi/edu-menu-sehat.png') ?>"
       alt="Menu Sehat"
       class="edu-img">
</div>

<div class="card edu-card lg:col-span-2">
  <h3 class="edu-title">Gula Minuman Kemasan</h3>
  <img src="<?= url('assets/edukasi/edu-minuman-kemasan.jpg') ?>"
       alt="Minuman Kemasan"
       class="edu-img">
</div>

</div>


</div>

<?php include "inc/footer.php"; ?>
