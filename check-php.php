<?php
echo "<h1>PHP Configuration Check</h1>";

echo "<h2>PHP Version:</h2>";
echo "<p>" . phpversion() . "</p>";

echo "<h2>OpenSSL:</h2>";
if (extension_loaded('openssl')) {
    echo "<p style='color: green;'>✓ OpenSSL extension loaded</p>";
    echo "<p>Version: " . OPENSSL_VERSION_TEXT . "</p>";
} else {
    echo "<p style='color: red;'>✗ OpenSSL extension NOT loaded</p>";
}

echo "<h2>GMP:</h2>";
if (extension_loaded('gmp')) {
    echo "<p style='color: green;'>✓ GMP extension loaded</p>";
} else {
    echo "<p style='color: red;'>✗ GMP extension NOT loaded (required for web-push)</p>";
}

echo "<h2>MBString:</h2>";
if (extension_loaded('mbstring')) {
    echo "<p style='color: green;'>✓ MBString extension loaded</p>";
} else {
    echo "<p style='color: red;'>✗ MBString extension NOT loaded</p>";
}

echo "<h2>cURL:</h2>";
if (extension_loaded('curl')) {
    echo "<p style='color: green;'>✓ cURL extension loaded</p>";
} else {
    echo "<p style='color: red;'>✗ cURL extension NOT loaded</p>";
}

echo "<h2>Loaded Extensions:</h2>";
echo "<pre>" . print_r(get_loaded_extensions(), true) . "</pre>";
