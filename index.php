<?php
// Convenience entry point when the project root is the web root
// (e.g. XAMPP htdocs). The real pages live in public/.
header('Location: public/index.php');
exit;
