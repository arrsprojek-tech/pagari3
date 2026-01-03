
</main>
</div>
</body>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const burgerBtn = document.getElementById('burgerBtn');
  const sidebar = document.getElementById('sidebar');

  if (!burgerBtn || !sidebar) return;

  burgerBtn.addEventListener('click', function () {
    sidebar.classList.toggle('open');
  });

  document.querySelectorAll('.sidebar a').forEach(function (link) {
    link.addEventListener('click', function () {
      sidebar.classList.remove('open');
    });
  });
});
</script>

</html>
