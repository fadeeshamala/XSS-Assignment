<?php
// Secure against XSS
$name = $_GET['name'] ?? '';
echo "Welcome " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>
