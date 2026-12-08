<?php if (!$authPage): 
 if ($currentUser) { require __DIR__ . '/announcement-popup.php'; } ?>

</main>
<?php endif; ?>
<?php if (!$authPage): ?>
<footer class="service-footer">
    <div><strong>Barangay Lower General Luna</strong><br>Citizen Services · Baguio City</div>
    <a href="#page-top">Back to top ↑</a>
</footer>
<?php endif; ?>
<script src="assets/vendor/leaflet/leaflet.js"></script>
<script src="assets/js/app.js" defer></script>
</body>
</html>
