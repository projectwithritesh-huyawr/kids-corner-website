<?php
// includes/kids-footer.php — Closes the shared layout and loads scripts
$extraJs = $extraJs ?? [];
?>
    </main>

    <footer class="foot">
        <span class="foot__profile-frame">
            <img class="foot__profile" src="assets/ritesh-profile.png" alt="Ritesh" />
        </span>
        <p>Website made with <span class="foot__heart">❤️</span> by Ritesh · Instagram: <a href="https://www.instagram.com/_ritesh_rajp00t_/" target="_blank" rel="noopener noreferrer">@_ritesh_rajp00t_</a></p>
    </footer>

    <script src="js/kids.js" defer></script>
    <?php foreach ($extraJs as $js): ?>
        <script src="js/<?php echo htmlspecialchars($js, ENT_QUOTES, 'UTF-8'); ?>.js" defer></script>
    <?php endforeach; ?>
</body>
</html>
