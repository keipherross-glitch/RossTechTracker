</main>

<footer>
  <p id="live-clock" aria-hidden="true"></p>
  <p>&copy; <?= date('Y') ?> RossTech Expense Tracker, a RossTech IT services company</p>
  <p>Cloud &middot; Data &middot; Network</p>
</footer>

<!-- jQuery (approved library), then the shared script, then any page-specific scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="js/main.js"></script>
<?php foreach (($extraScripts ?? []) as $src): ?>
  <script src="<?= e($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>