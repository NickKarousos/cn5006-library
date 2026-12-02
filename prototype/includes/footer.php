<?php
/**
 * Universal Footer.
 */

$basePath    = $basePath ?? '';
$loadLeaflet = $loadLeaflet ?? false;
$pageScripts = $pageScripts ?? [];
?>
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> Δημοτική Βιβλιοθήκη — CN5006 Web &amp; Mobile App Development
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>

<?php if ($loadLeaflet): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>
<?php endif; ?>

<?php foreach ($pageScripts as $scriptPath): ?>
    <script src="<?= e($basePath . $scriptPath) ?>"></script>
<?php endforeach; ?>

</body>
</html>