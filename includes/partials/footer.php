<?php
/**
 * Partial: Page footer + closing tags
 */
$year = date('Y');
?>
<footer class="footer">
    <div class="container">
        <p>
            &copy; <?= $year ?> <?= e(__('app_name')) ?>.
            <?= e(__('app_tagline')) ?>.
        </p>
    </div>
</footer>

<script src="/assets/js/app.js"></script>
</body>
</html>
