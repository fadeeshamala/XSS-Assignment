<?php
// Vulnerable to XSS
$name = $_GET['name'] ?? '';
echo "Welcome " . $name;
?>
