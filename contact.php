
<?php
require "config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    else {

        $sql = "INSERT INTO contact_messages (name, email, message)
                VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you, " . $name . "! Your message has been received.";
        } else {
            $error = "Sorry, your message could not be sent.";
        }
        mysqli_stmt_close($stmt);
    }
   
    mysqli_close($connection);

} else {
    header("Location: index.php#contact");
    exit;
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

            <?php if (isset($success)) { ?>
                <h2>Message Received!</h2>
                <p><?php echo $success; ?></p>
                <a href="index.php#contact" class="btn">Go Back</a>
            <?php } else { ?>
                <h2>Something Went Wrong</h2>
                <p><?php echo $error; ?></p>
                <a href="index.php#contact" class="btn">Go Back</a>
            <?php } ?>
        </div>
    </section>

</body>
</html>
