<?php
echo "<h1>Diagnostic Check</h1>";
echo "Current File Path: " . __FILE__ . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current Time: " . date('Y-m-d H:i:s') . "<br>";

$file_content = file_get_contents('payment.php');
if (strpos($file_content, 'Enter M-Pesa Phone Number') !== false) {
    echo "<h2>Payment.php Status: UPDATED ✅</h2>";
}
else {
    echo "<h2>Payment.php Status: OLD VERSION ❌</h2>";
}

$store_content = file_get_contents('store_products.php');
if (strpos($store_content, 'Promotions') !== false) {
    echo "<h2>Store Products Status: UPDATED ✅</h2>";
}
else {
    echo "<h2>Store Products Status: OLD VERSION ❌</h2>";
}
?>
