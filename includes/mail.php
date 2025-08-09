<?php
require_once __DIR__ . '/database.php';

/**
 * E-Mail-Funktionen für DEVI Career Solutions
 */

/**
 * E-Mail-Einstellungen aus der Datenbank laden
 */
function getEmailSettings() {
    try {
        $db = getDB();
        $connection = $db->getConnection();
        
        $stmt = $connection->prepare("
            SELECT setting_key, setting_value 
            FROM settings 
            WHERE category = 'email'
        ");
        $stmt->execute();
        
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    } catch (Exception $e) {
        error_log("Error loading email settings: " . $e->getMessage());
        return [];
    }
}

/**
 * E-Mail senden mit PHPMailer
 */
function sendEmail($to, $subject, $message, $attachments = [], $cc = [], $bcc = []) {
    try {
        // PHPMailer laden (falls verfügbar)
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            // Fallback auf native PHP mail() Funktion
            return sendEmailNative($to, $subject, $message, $attachments, $cc, $bcc);
        }
        
        $emailSettings = getEmailSettings();
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Server-Einstellungen
        $mail->isSMTP();
        $mail->Host = $emailSettings['smtp_host'] ?? 'localhost';
        $mail->SMTPAuth = true;
        $mail->Username = $emailSettings['smtp_username'] ?? '';
        $mail->Password = $emailSettings['smtp_password'] ?? '';
        $mail->SMTPSecure = ($emailSettings['smtp_secure'] ?? '0') == '1' ? 'ssl' : 'tls';
        $mail->Port = $emailSettings['smtp_port'] ?? 587;
        
        // Absender
        $mail->setFrom(
            $emailSettings['smtp_from_email'] ?? 'noreply@devi-manpower.com',
            $emailSettings['smtp_from_name'] ?? 'DEVI Career Solutions GmbH'
        );
        
        // Empfänger
        if (is_array($to)) {
            foreach ($to as $email => $name) {
                if (is_numeric($email)) {
                    $mail->addAddress($name);
                } else {
                    $mail->addAddress($email, $name);
                }
            }
        } else {
            $mail->addAddress($to);
        }
        
        // CC
        foreach ($cc as $email => $name) {
            if (is_numeric($email)) {
                $mail->addCC($name);
            } else {
                $mail->addCC($email, $name);
            }
        }
        
        // BCC
        foreach ($bcc as $email => $name) {
            if (is_numeric($email)) {
                $mail->addBCC($name);
            } else {
                $mail->addBCC($email, $name);
            }
        }
        
        // Anhänge
        foreach ($attachments as $attachment) {
            if (is_array($attachment)) {
                $mail->addAttachment($attachment['path'], $attachment['name'] ?? '');
            } else {
                $mail->addAttachment($attachment);
            }
        }
        
        // Inhalt
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);
        
        // E-Mail senden
        $mail->send();
        
        // Aktivität loggen
        logActivity('email_sent', 'system', null, "E-Mail gesendet an: " . (is_array($to) ? implode(', ', array_keys($to)) : $to));
        
        return true;
        
    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Native PHP mail() Funktion als Fallback
 */
function sendEmailNative($to, $subject, $message, $attachments = [], $cc = [], $bcc = []) {
    $emailSettings = getEmailSettings();
    
    // Headers vorbereiten
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . ($emailSettings['smtp_from_name'] ?? 'DEVI Career Solutions GmbH') . ' <' . ($emailSettings['smtp_from_email'] ?? 'noreply@devi-manpower.com') . '>';
    $headers[] = 'Reply-To: ' . ($emailSettings['smtp_from_email'] ?? 'noreply@devi-manpower.com');
    $headers[] = 'X-Mailer: PHP/' . phpversion();
    
    // CC hinzufügen
    if (!empty($cc)) {
        $ccEmails = [];
        foreach ($cc as $email => $name) {
            if (is_numeric($email)) {
                $ccEmails[] = $name;
            } else {
                $ccEmails[] = $name . ' <' . $email . '>';
            }
        }
        $headers[] = 'Cc: ' . implode(', ', $ccEmails);
    }
    
    // BCC hinzufügen
    if (!empty($bcc)) {
        $bccEmails = [];
        foreach ($bcc as $email => $name) {
            if (is_numeric($email)) {
                $bccEmails[] = $name;
            } else {
                $bccEmails[] = $name . ' <' . $email . '>';
            }
        }
        $headers[] = 'Bcc: ' . implode(', ', $bccEmails);
    }
    
    // Empfänger vorbereiten
    $recipients = [];
    if (is_array($to)) {
        foreach ($to as $email => $name) {
            if (is_numeric($email)) {
                $recipients[] = $name;
            } else {
                $recipients[] = $name . ' <' . $email . '>';
            }
        }
        $to = implode(', ', $recipients);
    }
    
    // E-Mail senden
    $result = mail($to, $subject, $message, implode("\r\n", $headers));
    
    if ($result) {
        logActivity('email_sent', 'system', null, "E-Mail gesendet an: " . $to);
    }
    
    return $result;
}

/**
 * E-Mail-Template laden
 */
function loadEmailTemplate($template, $data = []) {
    $templatePath = __DIR__ . '/../templates/emails/' . $template . '.html';
    
    if (!file_exists($templatePath)) {
        return false;
    }
    
    $content = file_get_contents($templatePath);
    
    // Variablen ersetzen
    foreach ($data as $key => $value) {
        $content = str_replace('{{' . $key . '}}', $value, $content);
    }
    
    return $content;
}

/**
 * Bewerbungs-Bestätigungs-E-Mail senden
 */
function sendApplicationConfirmation($application) {
    $settings = getEmailSettings();
    
    $subject = $settings['applications_auto_response_subject'] ?? 'Ihre Bewerbung bei DEVI Career Solutions';
    $message = $settings['applications_auto_response_message'] ?? 'Vielen Dank für Ihre Bewerbung.';
    
    // E-Mail-Template verwenden falls vorhanden
    $templateData = [
        'applicant_name' => $application['first_name'] . ' ' . $application['last_name'],
        'job_title' => $application['job_title'] ?? 'Allgemeine Bewerbung',
        'application_date' => date('d.m.Y', strtotime($application['created_at'])),
        'company_name' => $settings['company_name'] ?? 'DEVI Career Solutions GmbH',
        'contact_email' => $settings['contact_email'] ?? 'info@devi-manpower.com',
        'contact_phone' => $settings['contact_phone'] ?? '+49 123 456 789'
    ];
    
    $template = loadEmailTemplate('application_confirmation', $templateData);
    if ($template) {
        $message = $template;
    }
    
    return sendEmail($application['email'], $subject, $message);
}

/**
 * Admin-Benachrichtigung bei neuer Bewerbung
 */
function sendApplicationNotification($application) {
    $settings = getEmailSettings();
    
    if (($settings['applications_notify_admin'] ?? '0') != '1') {
        return true;
    }
    
    $adminEmail = $settings['admin_email'] ?? 'admin@devi-manpower.com';
    
    $subject = 'Neue Bewerbung eingegangen - DEVI Career Solutions';
    
    $message = "
    <h2>Neue Bewerbung eingegangen</h2>
    <p><strong>Bewerber:</strong> {$application['first_name']} {$application['last_name']}</p>
    <p><strong>E-Mail:</strong> {$application['email']}</p>
    <p><strong>Telefon:</strong> {$application['phone']}</p>
    <p><strong>Position:</strong> {$application['job_title']}</p>
    <p><strong>Datum:</strong> " . date('d.m.Y H:i', strtotime($application['created_at'])) . "</p>
    <p><strong>Nachricht:</strong><br>" . nl2br(htmlspecialchars($application['message'])) . "</p>
    ";
    
    return sendEmail($adminEmail, $subject, $message);
}

/**
 * Newsletter-Anmeldung bestätigen
 */
function sendNewsletterConfirmation($email, $token) {
    $settings = getEmailSettings();
    
    $subject = 'Newsletter-Anmeldung bestätigen - DEVI Career Solutions';
    
    $message = "
    <h2>Newsletter-Anmeldung bestätigen</h2>
    <p>Vielen Dank für Ihre Anmeldung zu unserem Newsletter!</p>
    <p>Bitte bestätigen Sie Ihre Anmeldung durch Klick auf den folgenden Link:</p>
    <p><a href='http://localhost/newsletter-confirm.php?email=" . urlencode($email) . "&token=" . urlencode($token) . "'>Newsletter-Anmeldung bestätigen</a></p>
    <p>Falls Sie sich nicht angemeldet haben, können Sie diese E-Mail ignorieren.</p>
    ";
    
    return sendEmail($email, $subject, $message);
}

/**
 * Kontaktformular-E-Mail senden
 */
function sendContactForm($data) {
    $settings = getEmailSettings();
    
    $subject = 'Neue Kontaktanfrage - DEVI Career Solutions';
    
    $message = "
    <h2>Neue Kontaktanfrage</h2>
    <p><strong>Name:</strong> {$data['name']}</p>
    <p><strong>E-Mail:</strong> {$data['email']}</p>
    <p><strong>Telefon:</strong> {$data['phone']}</p>
    <p><strong>Betreff:</strong> {$data['subject']}</p>
    <p><strong>Nachricht:</strong><br>" . nl2br(htmlspecialchars($data['message'])) . "</p>
    ";
    
    // An Admin senden
    $adminEmail = $settings['admin_email'] ?? 'admin@devi-manpower.com';
    sendEmail($adminEmail, $subject, $message);
    
    // Bestätigung an Absender
    $confirmationSubject = 'Ihre Anfrage bei DEVI Career Solutions';
    $confirmationMessage = "
    <h2>Vielen Dank für Ihre Anfrage</h2>
    <p>Sehr geehrte(r) {$data['name']},</p>
    <p>vielen Dank für Ihre Anfrage. Wir werden diese sorgfältig prüfen und uns zeitnah bei Ihnen melden.</p>
    <p>Mit freundlichen Grüßen<br>Ihr Team von DEVI Career Solutions GmbH</p>
    ";
    
    return sendEmail($data['email'], $confirmationSubject, $confirmationMessage);
}

/**
 * E-Mail-Einstellungen testen
 */
function testEmailSettings() {
    $settings = getEmailSettings();
    
    if (empty($settings)) {
        return ['success' => false, 'message' => 'Keine E-Mail-Einstellungen gefunden'];
    }
    
    $testEmail = $settings['admin_email'] ?? 'admin@devi-manpower.com';
    
    $subject = 'E-Mail-Test - DEVI Career Solutions';
    $message = "
    <h2>E-Mail-Test erfolgreich</h2>
    <p>Diese E-Mail wurde automatisch gesendet, um die E-Mail-Konfiguration zu testen.</p>
    <p><strong>SMTP Host:</strong> {$settings['smtp_host']}</p>
    <p><strong>SMTP Port:</strong> {$settings['smtp_port']}</p>
    <p><strong>Absender:</strong> {$settings['smtp_from_email']}</p>
    <p>Zeitstempel: " . date('d.m.Y H:i:s') . "</p>
    ";
    
    $result = sendEmail($testEmail, $subject, $message);
    
    if ($result) {
        return ['success' => true, 'message' => 'E-Mail-Test erfolgreich gesendet'];
    } else {
        return ['success' => false, 'message' => 'E-Mail-Test fehlgeschlagen'];
    }
}
?> 