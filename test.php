
<?php
// عند الضغط على زر التشفير
$encryptedText = "";
$plaintext = "";

if (isset($_POST['encrypt'])) {

    // النص الأصلي
    $plaintext = $_POST['text'];

    $cipher = "AES-256-CBC";
    $key = "12345678901234567890123456789012";
    
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher));
    $encrypted = openssl_encrypt($plaintext, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    
    $encryptedText = base64_encode($iv . $encrypted);
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AES Encryption</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        textarea { width: 400px; height: 120px; }

        .box { margin-top: 20px; padding: 10px; border: 1px solid #888; }
    </style>
</head>
<body>

<h2 style="color: blue;">PHP AES Encryption Assignment 1 </h2>

<form method="POST">
    <label>Enter text to encrypt:</label><br></br>

    <textarea name="text" required><?php echo htmlspecialchars($plaintext); ?></textarea><br><br>

    <button style="color: blue; type="submit" name="encrypt">Encrypt</button>
</form>

<?php if ($encryptedText): ?>
<div class="box">
    <h3>Encrypted Text (Base64):</h3>

    <textarea readonly><?php echo $encryptedText; ?></textarea>
</div>
<?php endif; ?>

</body>
</html>
