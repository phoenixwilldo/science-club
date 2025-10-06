<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $project = htmlspecialchars($_POST['project']);
    $year = htmlspecialchars($_POST['year']);
    $photo = htmlspecialchars($_POST['photo']);

    $to = "your_email@example.com"; // ⬅️ replace with your real email
    $subject = "New Science Club Project Submission";
    $message = "New project submitted:\n\n"
             . "Name: $name\n"
             . "Project: $project\n"
             . "Year: $year\n"
             . "Photo: $photo\n";

    $headers = "From: no-reply@yourdomain.com";

    if (mail($to, $subject, $message, $headers)) {
        echo "<h2 style='color:green;text-align:center;'>Thank you! Your project has been submitted successfully.</h2>";
    } else {
        echo "<h2 style='color:red;text-align:center;'>Error sending your submission. Please try again later.</h2>";
    }
}
?>
