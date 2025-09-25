<?php
$file = "../data/guestbook.txt";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['username'] ?? 'Guest');
    $message = htmlspecialchars($_POST['message'] ?? '');

    if (!empty(trim($message))) {
        $entry = $name . " says: " . $message . " (" . date("Y-m-d H:i") . ")";
        file_put_contents($file, $entry . PHP_EOL, FILE_APPEND);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit; 
}

$messages = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
$allMessages = $messages;
$messages = array_slice($messages, -10);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guestbook</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">  
</head>
<body>
    <h1>Welcome to the guestbook!</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label>Name:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="4" cols="40" required></textarea><br><br>

        <input type="submit" value="Sign Guestbook">
    </form>

    <h2>Guestbook Entries:</h2>
    <ul>
        <?php foreach ($messages as $msg): ?>
            <li><?php echo $msg; ?></li>
        <?php endforeach; ?>
    </ul>


</body>
</html>