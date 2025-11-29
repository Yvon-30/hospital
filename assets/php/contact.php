<?php
if(!$_POST) exit;

// Email address verification
function isEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Security function to sanitize inputs
function cleanInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

if (!defined("PHP_EOL")) define("PHP_EOL", "\r\n");

// Sanitize and get POST data
$name         = cleanInput($_POST['name']);
$email        = cleanInput($_POST['email']);
$establishment = cleanInput($_POST['establishment']);
$phone        = cleanInput($_POST['phone']);
$comments     = cleanInput($_POST['comments']);

// Validation
$errors = array();

if(trim($name) == '') {
    $errors[] = 'Veuillez renseigner votre nom.';
}

if(trim($email) == '') {
    $errors[] = 'Veuillez renseigner votre adresse email.';
} else if(!isEmail($email)) {
    $errors[] = 'L\'adresse email n\'est pas valide.';
}

if(trim($establishment) == '') {
    $errors[] = 'Veuillez renseigner le nom de votre établissement.';
}

if(trim($phone) == '') {
    $errors[] = 'Veuillez renseigner votre numéro de téléphone.';
}

if(trim($comments) == '') {
    $errors[] = 'Veuillez décrire vos besoins.';
}

// If there are errors, display them
if(!empty($errors)) {
    echo '<div class="error_msg">';
    echo '<h4>Veuillez corriger les erreurs suivantes :</h4>';
    foreach($errors as $error) {
        echo '<p>• ' . $error . '</p>';
    }
    echo '</div>';
    exit();
}

// Configuration - À MODIFIER AVEC VOS COORDONNÉES
$address = "ym22@duck.com"; // Remplacez par votre email professionnel

// Email subject for MediGest
$e_subject = 'Nouvelle demande de démonstration MediGest - ' . $name;

// Email content in French and professional format
$e_body = "Nouvelle demande de démonstration MediGest" . PHP_EOL . PHP_EOL;
$e_body .= "==========================================" . PHP_EOL . PHP_EOL;
$e_body .= "Nom : " . $name . PHP_EOL;
$e_body .= "Email : " . $email . PHP_EOL;
$e_body .= "Établissement : " . $establishment . PHP_EOL;
$e_body .= "Téléphone : " . $phone . PHP_EOL . PHP_EOL;
$e_body .= "Message :" . PHP_EOL;
$e_body .= "----------" . PHP_EOL;
$e_body .= $comments . PHP_EOL . PHP_EOL;
$e_body .= "==========================================" . PHP_EOL;
$e_body .= "Cet email a été envoyé depuis le formulaire de contact de MediGest.";

// Email headers
$headers = "From: MediGest Contact <noreply@medigest.fr>" . PHP_EOL;
$headers .= "Reply-To: " . $email . PHP_EOL;
$headers .= "X-Mailer: PHP/" . phpversion() . PHP_EOL;
$headers .= "MIME-Version: 1.0" . PHP_EOL;
$headers .= "Content-type: text/plain; charset=utf-8" . PHP_EOL;
$headers .= "Content-Transfer-Encoding: quoted-printable" . PHP_EOL;

// Send email
if(mail($address, $e_subject, $e_body, $headers)) {
    // Success message in French
    echo "<div id='success_msg'>";
    echo "<h3>✅ Message envoyé avec succès !</h3>";
    echo "<p>Merci <strong>$name</strong>, votre demande de démonstration a bien été envoyée.</p>";
    echo "<p>Nous vous contacterons dans les plus brefs délais au sujet de votre établissement <strong>$establishment</strong>.</p>";
    echo "</div>";
} else {
    // Error message in French
    echo '<div class="error_msg">';
    echo '<h4>❌ Erreur d\'envoi</h4>';
    echo '<p>Une erreur est survenue lors de l\'envoi du message.</p>';
    echo '<p>Veuillez réessayer ou nous contacter directement à <strong>contact@medigest.fr</strong></p>';
    echo '</div>';
}
?>