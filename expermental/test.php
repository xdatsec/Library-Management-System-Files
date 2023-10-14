<?php
// Encryption key (replace with your own secure key)
$encryptionKey = 'sssssssssssssssssss';

// Function to encrypt data and set a cookie
function setEncryptedCookie($name, $value, $username, $expiration) {
    global $encryptionKey;
    $iv = openssl_random_pseudo_bytes(16); // Generate a 16-byte IV
    $encryptedValue = openssl_encrypt($value, 'aes-256-cbc', $encryptionKey . $username, 0, $iv);
    $cookieValue = base64_encode($iv . $encryptedValue);
    setcookie($name, $cookieValue, $expiration, '/');
}

// Function to read and decrypt a cookie
function getDecryptedCookie($name, $username) {
    global $encryptionKey;
    if (isset($_COOKIE[$name])) {
        $cookieValue = base64_decode($_COOKIE[$name]);
        $iv = substr($cookieValue, 0, 16); // Extract the first 16 bytes as IV
        $encryptedValue = substr($cookieValue, 16); // Rest is encrypted data
        try {
            $decryptedValue = openssl_decrypt($encryptedValue, 'aes-256-cbc', $encryptionKey . $username, 0, $iv);
            if ($decryptedValue === false) {
                throw new Exception("Failed to decrypt cookie.");
            }
            return $decryptedValue;
        } catch (Exception $e) {
            // Handle the exception (e.g., log the error or take appropriate action)
            return null;
        }
    }
    return null;
}

// Example of setting an encrypted cookie with a username
$username = 'example_user'; // Replace with the actual username
setEncryptedCookie('user_id', '12345', $username, time() + 3600); // Expires in 1 hour

// Example of reading the encrypted cookie with the username
$userId = getDecryptedCookie('user_id', $username);
if ($userId !== null) {
    echo 'User ID: ' . $userId;
} else {
    echo 'Cookie not found or tampered with.';
}
?>
