<?php
require_once "includes/db_connect.php";
$pageTitle = "Contact Us";
$success = ""; $error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === "" || $message === "") {
        $error = "Please complete every field and enter a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        if ($stmt->execute()) { $success = "Thank you for contacting us. Your message has been received."; }
        else { $error = "Sorry, your message could not be saved. Please try again."; }
        $stmt->close();
    }
}
include "includes/header.php";
?>
<section class="page-banner contact-banner"><div class="container"><span class="eyebrow light">WE WOULD LOVE TO HEAR FROM YOU</span><h1>Let's <em>talk.</em></h1><p>Questions, feedback or a special request? Send us a message.</p></div></section>
<section class="section form-section"><div class="container contact-layout"><div class="contact-info"><span class="eyebrow">GET IN TOUCH</span><h2>Find your way<br><em>to our table.</em></h2><div class="contact-detail"><b>Address</b><span>KG 7 Avenue, Kigali, Rwanda</span></div><div class="contact-detail"><b>Telephone</b><span>+250 788 000 000</span></div><div class="contact-detail"><b>Email</b><span>hello@savannatable.rw</span></div><div class="contact-detail"><b>Opening hours</b><span>Every day · 09:00 AM – 11:00 PM</span></div></div>
<form class="site-form" method="POST" action="contact.php" id="contactForm">
    <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <label>Full name<input type="text" name="customer_name" required maxlength="100" placeholder="Your name"></label>
    <label>Email address<input type="email" name="email" required maxlength="100" placeholder="you@example.com"></label>
    <label>Subject<input type="text" name="subject" required maxlength="150" placeholder="How can we help?"></label>
    <label>Your message<textarea name="message" rows="5" required placeholder="Write your message here..."></textarea></label>
    <button class="btn btn-primary form-submit" type="submit">Send Message →</button>
</form></div></section>
<?php include "includes/footer.php"; ?>
