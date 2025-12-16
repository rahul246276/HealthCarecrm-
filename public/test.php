<?php
/**
 * Simple test page to verify Apache and PHP are working
 * Access: http://localhost/HealthCareCRM/public/test.php
 */

echo "<!DOCTYPE html>";
echo "<html><head><title>Test Page</title>";
echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'>";
echo "</head><body class='bg-light'>";
echo "<div class='container mt-5'>";
echo "<div class='card shadow'>";
echo "<div class='card-body p-5'>";
echo "<h1 class='mb-4'>✅ PHP is Working!</h1>";

echo "<h3>Server Information:</h3>";
echo "<ul class='list-group mb-4'>";
echo "<li class='list-group-item'><strong>PHP Version:</strong> " . phpversion() . "</li>";
echo "<li class='list-group-item'><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</li>";
echo "<li class='list-group-item'><strong>Document Root:</strong> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</li>";
echo "<li class='list-group-item'><strong>Script Name:</strong> " . ($_SERVER['SCRIPT_NAME'] ?? 'Unknown') . "</li>";
echo "<li class='list-group-item'><strong>Request URI:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . "</li>";
echo "</ul>";

echo "<h3>Test Application:</h3>";
echo "<div class='alert alert-info'>";
echo "<p>If you can see this page, PHP and Apache are working correctly.</p>";
echo "<p>Now test the application:</p>";
echo "<ul>";
echo "<li><a href='index.php' class='btn btn-primary mt-2'>Go to Application</a></li>";
echo "<li><a href='debug-routing.php' class='btn btn-secondary mt-2'>Debug Routing</a></li>";
echo "</ul>";
echo "</div>";

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If you see this page, PHP is working ✅</li>";
echo "<li>Click 'Go to Application' above</li>";
echo "<li>If you get 404, check <code>APACHE_SETUP.md</code> file</li>";
echo "<li>Make sure mod_rewrite is enabled in Apache</li>";
echo "</ol>";

echo "</div></div></div>";
echo "</body></html>";

