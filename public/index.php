<?php
/**
 * Application Entry Point
 * All requests are routed through this file
 */

// Load the application bootstrap
$router = require __DIR__ . '/../bootstrap/app.php';

// Router is already dispatched in web.php
// This file just loads the bootstrap and returns the router instance

