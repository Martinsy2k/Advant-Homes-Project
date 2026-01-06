<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Your email address
    $to = " contact@advanthomes.com";  // <-- CHANGE THIS TO YOUR EMAIL

    // Get form values safely
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Email subject
    $subject = "New message from your website contact form";

    // Email body
    $body = "
    <h2>New Contact Message</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Message:</strong><br>$message</p>
    ";

    // Headers
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    // Send the email
    if (mail($to, $subject, $body, $headers)) {
        echo "<h3 style='text-align:center;color:green;'>Message sent successfully. Thank you!</h3>";
    } else {
        echo "<h3 style='text-align:center;color:red;'>Message could not be sent. Please try again.</h3>";
    }
}
?>