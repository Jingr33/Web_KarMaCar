<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/PHPMailer/src/Exception.php';
require __DIR__ . '/vendor/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/vendor/PHPMailer/src/SMTP.php';
require __DIR__ . '/src/env.php';

load_env_file(__DIR__ . '/.env');

$name = "";
$email = "";
$message = "";
$tel = "";
$error = "";
$successful_send = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $email = $_POST["tel"];
    $tel = $_POST["email"];
    $message = $_POST["message"];

    if(filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $error = "Zprávu se nepodařilo odeslat. Prosím, napište platný email.";
        $message_class = "mail-error";
    }
    if($error === "") {
        $smtpHost     = env('SMTP_HOST');
        $smtpPort     = env('SMTP_PORT');
        $smtpUsername = env('SMTP_USERNAME');
        $smtpPassword = env('SMTP_PASSWORD');
        $smtpFrom     = env('SMTP_FROM');
        $smtpTo       = env('SMTP_TO');

        if ($smtpHost === '' || $smtpPort === '' || $smtpUsername === '' || $smtpPassword === '' || $smtpFrom === '' || $smtpTo === '') {
            error_log('Contact form: missing SMTP configuration in .env');
            $error = "Zprávu se nepodařilo odeslat. Prosím, zkuste to později.";
            $message_class = "mail-error";
        }
    }
    if($error === "") {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $smtpHost;
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpUsername;
            $mail->Password   = $smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int) $smtpPort;
            
            $mail->CharSet = "UTF-8";
            $mail->Encoding = "base64";
        
            $mail->setFrom($smtpFrom);
            $mail->addAddress($smtpTo);
            $mail->Subject = 'Zpráva z kontaktního formuláře karmacar.cz';
            $mail->Body    = "Jméno: {$name}\nEmail: {$email}\nTelefon: {$tel}\n\n{$message}\n\nEmail poslán z kontaktního formuláře na karmacar.cz.";
        
            $mail->send();
            $successful_send = "Zpráva byla úspěšně odeslána.";
            $message_class = "mail-success";
        } catch (Exception $e) {
            error_log('Contact form: ' . $mail->ErrorInfo);
            $error = "Zprávu se nepodařilo odeslat. Prosím, zkuste to později.";
            $message_class = "mail-error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Kontakt – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-contact.css"],
    ];
    require_once "./assets/head.php";
    ?>

    <body>
        <main>
            <?php // header
             $header_data = [
                $nav_bg_class = "page-nav",
             ];
             require_once "./assets/header.php"; 
            ?>

            <article>
                <?php
                $page_header_data = [
                    "src" => "./pictures/top_img_contact.jpg",
                    "alt" => "Kontakt - úvodní obrázek",
                    "header" => "Kontakt",
                    "text" => "Sídlíme v areálu v Nedvězí-Olomouc, kam za námi můžete po domluvě přijet. Během čekání si můžete krátit čas dobrou kávou.",
                    "dark_bg" => true,
                ];
                require_once "./assets/page-header.php";
                ?>

                <section id="contact-info" class="row">
                        <div class="col-12 col-lg-4">
                            <div class="row">
                                <div class="col-12">
                                    <img src="pictures/tel-icon.png" alt="tel-icon">
                                    <span>+420&nbsp;601&nbsp;030&nbsp;035</span>
                                </div>
                                <div class="col-12">
                                    <img src="pictures/email-icon.png" alt="email-icon">
                                    <span>info@karmacar.cz</span>
                                </div>
                            </div>
                            <div class="row">
                                <h3>Kde nás najdete?</h3>
                                <p>
                                    Štúrova 22/11</br>
                                    779 00 Olomouc, Nedvězí
                                </p>
                            </div>
                            <div class="row">
                                <h3>Fakturační údaje</h3>
                                <p>
                                    KarMa car design studio s.r.o.</br>
                                    Štúrova 22/11</br>
                                    779 00 Olomouc, Nedvězí</br>
                                    IČ: 221 08 432
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-8">
                            <!-- <iframe style="border:none" src="https://frame.mapy.cz/s/cocacabuha" frameborder="0"></iframe> -->
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d384.71817909267696!2d17.207327460089854!3d49.558794791289216!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x68352460bb7c9c2f%3A0xd7e4825e26fdf803!2sKarMa%20car%20design%20studio!5e0!3m2!1scs!2scz!4v1733652549703!5m2!1scs!2scz" *style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                </section>

                <section id="contact-form">
                    <form action="" method="POST">
                        <h2>Napište nám</h2>
                        <div class="row">
                            <div class="form-group col-lg-4 col-12">
                                <label for="recipient-firstname" class="col-form-label">Vaše jméno:</label>
                                <input type="text" name="name" class="form-control" id="recipient-firstname" value="<?=$name?>" placeholder="* Jan Novák" required>
                            </div>
                            <div class="form-group col-lg-4 col-12 col-sm-6">
                                <label for="recipient-email" class="col-form-label">Email:</label>
                                <input type="email" name="tel" class="form-control" id="recipient-email" value="<?=$email?>" placeholder="* email@email.cz" required>
                            </div>
                            <div class="form-group col-lg-4 col-12 col-sm-6">
                                <label for="recipient-tel" class="col-form-label">Telefon:</label>
                                <input type="tel" name="email" class="form-control" id="recipient-tel" value="<?=$tel?>" placeholder="* +420 111 222 333" required>
                            </div>
                        </div>
                        <div class="row col-12">
                            <div class="form-group">
                                <label for="message" class="col-form-label">Zpráva: </label>
                                <textarea class="form-control" name="message" id="message" placeholder="* text" rows="5" required><?=$message?></textarea>
                            </div>
                        </div>
                        <div class="row align-center">
                            <button class="button-main" role="button" type="submit">Odeslat</button>
                        </div>
                    </form>
                </section>
            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>

        <div id="message-alert">
            <!-- chybová hláška při odeslání zprávy -->
            <?php if($error !== ""): ?>
                <div id="mail-error" class="container alert alert-dismissible fade show" role="alert" >
                    <div class="row">
                        <div class="col">
                            <p><?= $error ?></p>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Hláška při úspěšném odeslání zprávy -->
            <?php if($successful_send !== ""): ?>
                <div id="mail-success" class="container alert alert-dismissible fade show" role="alert">
                    <div class="row">
                        <div class="col">
                            <p><?= $successful_send ?></p>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>
