<?php
require_once "includes/db_connect.php";
$pageTitle = "Table Reservation";
$success = ""; $error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = $_POST["reservation_date"] ?? "";
    $time = $_POST["reservation_time"] ?? "";
    $guests = filter_var($_POST["guests"] ?? "", FILTER_VALIDATE_INT);
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === "" || $date === "" || $time === "" || !$guests || $guests < 1 || $guests > 30) {
        $error = "Please complete all fields with valid information. Guests must be between 1 and 30.";
    } elseif ($date < date("Y-m-d")) {
        $error = "Please choose today or a future date.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time, $guests);
        if ($stmt->execute()) { $success = "Thank you, " . htmlspecialchars($name) . "! Your reservation request has been received."; }
        else { $error = "Sorry, we could not save your reservation. Please try again."; }
        $stmt->close();
    }
}
include "includes/header.php";
?>
<section class="page-banner reservation-banner"><div class="container"><span class="eyebrow light">LET'S SAVE YOU A SEAT</span><h1>Book your <em>table</em></h1><p>Tell us when you would like to visit. We look forward to welcoming you.</p></div></section>
<section class="section form-section"><div class="container form-layout"><div class="form-intro"><span class="eyebrow">A TABLE FOR YOU</span><h2>Make a <em>reservation.</em></h2><p>Complete the form and send us your reservation request. Our team will be happy to assist you.</p><div class="contact-detail"><b>Call us</b><span>+250 788 000 000</span></div><div class="contact-detail"><b>Opening hours</b><span>Mon–Fri 10 AM–10 PM<br>Sat–Sun 9 AM–11 PM</span></div></div>
<form class="site-form" method="POST" action="reservation.php" id="reservationForm">
    <?php if ($success): ?><div class="alert success"><?= $success ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="form-row"><label>Full name<input type="text" name="customer_name" required maxlength="100" placeholder="Your full name"></label><label>Email address<input type="email" name="email" required maxlength="100" placeholder="you@example.com"></label></div>
    <div class="form-row"><label>Telephone number<input type="tel" name="phone" required maxlength="20" placeholder="+250 ..."></label><label>Number of guests<select name="guests" required><option value="">Choose guests</option><?php for ($i=1;$i<=12;$i++): ?><option value="<?= $i ?>"><?= $i ?> <?= $i===1?'guest':'guests' ?></option><?php endfor; ?><option value="15">15 guests</option><option value="20">20 guests</option><option value="30">30 guests</option></select></label></div>
    <div class="form-row"><label>Reservation date<input type="date" name="reservation_date" min="<?= date("Y-m-d") ?>" required></label><label>Reservation time<input type="time" name="reservation_time" required></label></div>
    <button class="btn btn-primary form-submit" type="submit">Send Reservation Request →</button><small class="form-help">Your details will be saved securely in our reservation database.</small>
</form></div></section>
<?php include "includes/footer.php"; ?>
