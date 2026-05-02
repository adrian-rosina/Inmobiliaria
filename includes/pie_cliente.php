</main>
<footer class="pie">
    <div class="contenedor">Zona de cliente — Sesión: <?php echo htmlspecialchars($_SESSION['nombres'] ?? ''); ?> (<?php echo htmlspecialchars($_SESSION['tipo_usuario'] ?? ''); ?>)</div>
</footer>
</body>
</html>
