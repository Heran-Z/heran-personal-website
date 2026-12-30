
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php#contact");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");


if ($name === "" || $email === "" || $message === "") {
    $error = "Please fill in all fields.";
}


elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
}


else {
    $safeName = $name;
    $success = "Thank you, " . $safeName . "! Your message has been received.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | Heran</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <section class="contact">

        <div class="sectionheading">

            <?php if (isset($success)): ?>

                <h2>Message Received!</h2>
                <p><?php echo $success; ?></p>

            <?php else: ?>

                <h2>Something Went Wrong</h2>
                <p>
                    <?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?>
                </p>

                <a href="index.php#contact" class="btn">
                    Go Back
                </a>

            <?php endif; ?>

        </div>

    </section>

</body>
</html>
