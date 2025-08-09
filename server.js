const express = require('express');
const nodemailer = require('nodemailer');
const cors = require('cors');
const bodyParser = require('body-parser');
const path = require('path');
const rateLimit = require('express-rate-limit');
const helmet = require('helmet');
require('dotenv').config({ path: './config.env' });

const app = express();
const PORT = process.env.PORT || 3000;

// Security Middleware
app.use(helmet({
    contentSecurityPolicy: {
        directives: {
            defaultSrc: ["'self'"],
            styleSrc: ["'self'", "'unsafe-inline'", "https://fonts.googleapis.com", "https://cdnjs.cloudflare.com"],
            fontSrc: ["'self'", "https://fonts.gstatic.com", "https://cdnjs.cloudflare.com"],
            scriptSrc: ["'self'", "'unsafe-inline'"],
            imgSrc: ["'self'", "data:", "https:"],
            connectSrc: ["'self'", "http://localhost:3000"], // Allow connection to self for internal API calls
            frameSrc: ["'none'"],
            objectSrc: ["'none'"],
            upgradeInsecureRequests: []
        }
    },
    hsts: {
        maxAge: 31536000,
        includeSubDomains: true,
        preload: true
    }
}));

// Rate Limiting
const limiter = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 Minuten
    max: 100, // Max 100 Requests pro IP
    message: {
        error: 'Zu viele Anfragen von dieser IP. Bitte versuchen Sie es später erneut.'
    },
    standardHeaders: true,
    legacyHeaders: false
});

const contactLimiter = rateLimit({
    windowMs: 60 * 60 * 1000, // 1 Stunde
    max: 5, // Max 5 Kontaktformulare pro Stunde
    message: {
        error: 'Zu viele Kontaktanfragen. Bitte versuchen Sie es später erneut.'
    }
});

// Middleware
app.use(cors({
    origin: process.env.NODE_ENV === 'production' 
        ? ['https://devi-career.de', 'https://www.devi-career.de']
        : true,
    credentials: true
}));
app.use(bodyParser.json({ limit: '10mb' }));
app.use(bodyParser.urlencoded({ extended: true, limit: '10mb' }));
app.use(express.static('.', {
    maxAge: '1d',
    etag: true,
    lastModified: true
}));

// Apply rate limiting
app.use('/api/', limiter);
app.use('/api/contact', contactLimiter);

// SMTP Configuration (default transporter)
const defaultTransporter = nodemailer.createTransport({
    host: process.env.SMTP_HOST,
    port: process.env.SMTP_PORT,
    secure: process.env.SMTP_SECURE === 'true', // true for 465, false for other ports
    auth: {
        user: process.env.SMTP_USER,
        pass: process.env.SMTP_PASS
    },
    tls: {
        rejectUnauthorized: false
    }
});

// Verify SMTP connection
defaultTransporter.verify(function(error, success) {
    if (error) {
        console.log('SMTP Server Error:', error);
    } else {
        console.log('SMTP Server is ready to send emails');
    }
});

// Email templates
const emailTemplates = {
    contactForm: (data) => ({
        subject: `Neue Kontaktanfrage: ${data.subject}`,
        html: `
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                <h2 style="color: #2c3e50;">Neue Kontaktanfrage von DEVI Website</h2>
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                    <h3 style="color: #34495e; margin-top: 0;">Kontaktdaten:</h3>
                    <p><strong>Name:</strong> ${data.firstName} ${data.lastName}</p>
                    <p><strong>E-Mail:</strong> ${data.email}</p>
                    <p><strong>Telefon:</strong> ${data.phone || 'Nicht angegeben'}</p>
                    <p><strong>Anfragetyp:</strong> ${data.inquiryType || 'Allgemein'}</p>
                    <p><strong>Betreff:</strong> ${data.subject}</p>
                    <p><strong>Nachricht:</strong></p>
                    <div style="background-color: white; padding: 15px; border-left: 4px solid #3498db; margin: 10px 0;">
                        ${data.message.replace(/\n/g, '<br>')}
                    </div>
                </div>
                <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                        Diese E-Mail wurde automatisch von der DEVI Career Solutions Website gesendet.<br>
                        Datum: ${new Date().toLocaleString('de-DE')}
                    </p>
                </div>
            </div>
        `
    }),
    
    applicationConfirmation: (data) => ({
        subject: `Bewerbungsbestätigung: ${data.jobTitle}`,
        html: `
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                <h2 style="color: #2c3e50;">Bewerbungsbestätigung - DEVI Career Solutions</h2>
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                    <p>Sehr geehrte(r) ${data.firstName} ${data.lastName},</p>
                    <p>vielen Dank für Ihre Bewerbung bei DEVI Career Solutions. Wir haben Ihre Unterlagen erfolgreich erhalten.</p>
                    
                    <h3 style="color: #34495e;">Bewerbungsdetails:</h3>
                    <ul>
                        <li><strong>Position:</strong> ${data.jobTitle}</li>
                        <li><strong>E-Mail:</strong> ${data.email}</li>
                        <li><strong>Telefon:</strong> ${data.phone || 'Nicht angegeben'}</li>
                        <li><strong>Bewerbungsdatum:</strong> ${new Date().toLocaleDateString('de-DE')}</li>
                    </ul>
                    
                    <p>Wir werden Ihre Bewerbung sorgfältig prüfen und uns innerhalb von 5-7 Werktagen bei Ihnen melden.</p>
                    
                    <p>Bei Fragen erreichen Sie uns unter:</p>
                    <ul>
                        <li>E-Mail: contact@devi-manpower.com</li>
                        <li>Telefon: +49 (0) 30 12345678</li>
                    </ul>
                </div>
                <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                        DEVI Career Solutions GmbH<br>
                        Chemnitzer Str. 200, 12621 Berlin, Deutschland<br>
                        Diese E-Mail wurde automatisch generiert.
                    </p>
                </div>
            </div>
        `
    }),
    
    newApplicationNotification: (data) => ({
        subject: `Neue Bewerbung eingegangen: ${data.jobTitle}`,
        html: `
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                <h2 style="color: #2c3e50;">Neue Bewerbung eingegangen</h2>
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                    <h3 style="color: #34495e;">Bewerbungsdetails:</h3>
                    <ul>
                        <li><strong>Position:</strong> ${data.jobTitle}</li>
                        <li><strong>Name:</strong> ${data.firstName} ${data.lastName}</li>
                        <li><strong>E-Mail:</strong> ${data.email}</li>
                        <li><strong>Telefon:</strong> ${data.phone || 'Nicht angegeben'}</li>
                        <li><strong>Bewerbungsdatum:</strong> ${new Date().toLocaleDateString('de-DE')}</li>
                    </ul>
                    
                    <p>Bitte prüfen Sie die Bewerbung im Admin-Bereich und nehmen Sie Kontakt mit dem Kandidaten auf.</p>
                </div>
                <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                        Diese Benachrichtigung wurde automatisch von der DEVI Website gesendet.
                    </p>
                </div>
            </div>
        `
    }),

    testEmail: (toEmail) => ({
        subject: 'DEVI CMS: Test E-Mail erfolgreich!',
        html: `
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                <h2 style="color: #2c3e50;">DEVI CMS Test E-Mail</h2>
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                    <p>Dies ist eine Test-E-Mail von Ihrem DEVI CMS.</p>
                    <p>Wenn Sie diese E-Mail erhalten, sind Ihre SMTP-Einstellungen korrekt konfiguriert.</p>
                    <p>Vielen Dank!</p>
                </div>
                <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                        DEVI Career Solutions GmbH<br>
                        Diese E-Mail wurde automatisch generiert.
                    </p>
                </div>
            </div>
        `
    })
};

// Routes
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'index.php'));
});

// Contact form endpoint
app.post('/api/contact', async (req, res) => {
    try {
        const { firstName, lastName, email, phone, inquiryType, subject, message } = req.body;
        
        // Validation
        if (!firstName || !lastName || !email || !subject || !message) {
            return res.status(400).json({ 
                success: false, 
                message: 'Alle Pflichtfelder müssen ausgefüllt werden.' 
            });
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return res.status(400).json({ 
                success: false, 
                message: 'Bitte geben Sie eine gültige E-Mail-Adresse ein.' 
            });
        }
        
        // Prepare email data
        const emailData = { firstName, lastName, email, phone, inquiryType, subject, message };
        const emailTemplate = emailTemplates.contactForm(emailData);
        
        // Send email to admin
        const mailOptions = {
            from: `"DEVI Website" <${process.env.SMTP_USER}>`,
            to: process.env.ADMIN_EMAIL,
            replyTo: email,
            subject: emailTemplate.subject,
            html: emailTemplate.html
        };
        
        await defaultTransporter.sendMail(mailOptions);
        
        // Send confirmation to user
        const confirmationMailOptions = {
            from: `"DEVI Career Solutions" <${process.env.SMTP_USER}>`,
            to: email,
            subject: 'Bestätigung Ihrer Kontaktanfrage - DEVI Career Solutions',
            html: `
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <h2 style="color: #2c3e50;">Vielen Dank für Ihre Nachricht!</h2>
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                        <p>Sehr geehrte(r) ${firstName} ${lastName},</p>
                        <p>wir haben Ihre Nachricht erfolgreich erhalten und werden uns innerhalb von 24 Stunden bei Ihnen melden.</p>
                        
                        <h3 style="color: #34495e;">Ihre Nachricht:</h3>
                        <div style="background-color: white; padding: 15px; border-left: 4px solid #3498db; margin: 10px 0;">
                            <p><strong>Betreff:</strong> ${subject}</p>
                            <p><strong>Nachricht:</strong></p>
                            <div>${message.replace(/\n/g, '<br>')}</div>
                        </div>
                    </div>
                    <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                        <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                            DEVI Career Solutions GmbH<br>
                            Chemnitzer Str. 200, 12621 Berlin, Deutschland<br>
                            E-Mail: contact@devi-manpower.com
                        </p>
                    </div>
                </div>
            `
        };
        
        await defaultTransporter.sendMail(confirmationMailOptions);
        
        res.json({ 
            success: true, 
            message: 'Ihre Nachricht wurde erfolgreich gesendet. Sie erhalten eine Bestätigung per E-Mail.' 
        });
        
    } catch (error) {
        console.error('Email sending error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Beim Senden der E-Mail ist ein Fehler aufgetreten. Bitte versuchen Sie es später erneut.' 
        });
    }
});

// Application form endpoint
app.post('/api/application', async (req, res) => {
    try {
        const { firstName, lastName, email, phone, jobId, jobTitle, coverLetter } = req.body;
        
        // Validation
        if (!firstName || !lastName || !email || !jobId || !jobTitle) {
            return res.status(400).json({ 
                success: false, 
                message: 'Alle Pflichtfelder müssen ausgefüllt werden.' 
            });
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return res.status(400).json({ 
                success: false, 
                message: 'Bitte geben Sie eine gültige E-Mail-Adresse ein.' 
            });
        }
        
        // Prepare email data
        const emailData = { firstName, lastName, email, phone, jobId, jobTitle, coverLetter };
        
        // Send confirmation to applicant
        const confirmationTemplate = emailTemplates.applicationConfirmation(emailData);
        const confirmationMailOptions = {
            from: `"DEVI Career Solutions" <${process.env.SMTP_USER}>`,
            to: email,
            subject: confirmationTemplate.subject,
            html: confirmationTemplate.html
        };
        
        await defaultTransporter.sendMail(confirmationMailOptions);
        
        // Send notification to admin
        const notificationTemplate = emailTemplates.newApplicationNotification(emailData);
        const notificationMailOptions = {
            from: `"DEVI Website" <${process.env.SMTP_USER}>`,
            to: process.env.ADMIN_EMAIL,
            subject: notificationTemplate.subject,
            html: notificationTemplate.html
        };
        
        await defaultTransporter.sendMail(notificationMailOptions);
        
        res.json({ 
            success: true, 
            message: 'Ihre Bewerbung wurde erfolgreich eingereicht. Sie erhalten eine Bestätigung per E-Mail.' 
        });
        
    } catch (error) {
        console.error('Application email error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Beim Senden der Bewerbung ist ein Fehler aufgetreten. Bitte versuchen Sie es später erneut.' 
        });
    }
});

// Newsletter subscription endpoint
app.post('/api/newsletter', async (req, res) => {
    try {
        const { email } = req.body;
        
        // Validation
        if (!email) {
            return res.status(400).json({ 
                success: false, 
                message: 'Bitte geben Sie eine E-Mail-Adresse ein.' 
            });
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            return res.status(400).json({ 
                success: false, 
                message: 'Bitte geben Sie eine gültige E-Mail-Adresse ein.' 
            });
        }
        
        // Send confirmation email
        const mailOptions = {
            from: `"DEVI Career Solutions" <${process.env.SMTP_USER}>`,
            to: email,
            subject: 'Newsletter-Anmeldung bestätigt - DEVI Career Solutions',
            html: `
                <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
                    <h2 style="color: #2c3e50;">Newsletter-Anmeldung erfolgreich!</h2>
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
                        <p>Vielen Dank für Ihre Anmeldung zu unserem Newsletter!</p>
                        <p>Sie erhalten ab sofort aktuelle Informationen über:</p>
                        <ul>
                            <li>Neue Stellenangebote für vietnamesische Fachkräfte</li>
                            <li>Updates zu unseren Dienstleistungen</li>
                            <li>Wichtige Informationen zum Leben und Arbeiten in Deutschland</li>
                            <li>Erfolgsgeschichten unserer Kandidaten</li>
                        </ul>
                        <p>Sie können sich jederzeit wieder abmelden, indem Sie auf den Abmelde-Link in unseren E-Mails klicken.</p>
                    </div>
                    <div style="background-color: #ecf0f1; padding: 15px; border-radius: 5px; margin-top: 20px;">
                        <p style="margin: 0; color: #7f8c8d; font-size: 12px;">
                            DEVI Career Solutions GmbH<br>
                            Chemnitzer Str. 200, 12621 Berlin, Deutschland<br>
                            E-Mail: contact@devi-manpower.com
                        </p>
                    </div>
                </div>
            `
        };
        
        await defaultTransporter.sendMail(mailOptions);
        
        res.json({ 
            success: true, 
            message: 'Sie haben sich erfolgreich für unseren Newsletter angemeldet!' 
        });
        
    } catch (error) {
        console.error('Newsletter subscription error:', error);
        res.status(500).json({ 
            success: false, 
            message: 'Beim Anmelden zum Newsletter ist ein Fehler aufgetreten. Bitte versuchen Sie es später erneut.' 
        });
    }
});

// New endpoint for testing email settings
app.post('/api/test-email', async (req, res) => {
    const { smtp_host, smtp_port, smtp_secure, smtp_user, smtp_pass, admin_email } = req.body;

    if (!smtp_host || !smtp_port || !smtp_user || !smtp_pass || !admin_email) {
        return res.status(400).json({ success: false, message: 'Alle SMTP-Felder und Admin-E-Mail sind erforderlich.' });
    }

    try {
        const testTransporter = nodemailer.createTransport({
            host: smtp_host,
            port: parseInt(smtp_port),
            secure: smtp_secure === 'true',
            auth: {
                user: smtp_user,
                pass: smtp_pass
            },
            tls: {
                rejectUnauthorized: false // Important for some self-signed certs or specific server setups
            }
        });

        await testTransporter.verify(); // Verify connection

        const mailOptions = {
            from: `"DEVI CMS Test" <${smtp_user}>`,
            to: admin_email,
            subject: emailTemplates.testEmail(admin_email).subject,
            html: emailTemplates.testEmail(admin_email).html
        };

        await testTransporter.sendMail(mailOptions);
        res.json({ success: true, message: 'Test-E-Mail erfolgreich gesendet!' });

    } catch (error) {
        console.error('Test email sending error:', error);
        res.status(500).json({ success: false, message: `Fehler beim Senden der Test-E-Mail: ${error.message}` });
    }
});


// Health check endpoint
app.get('/api/health', (req, res) => {
    res.json({ 
        status: 'OK', 
        timestamp: new Date().toISOString(),
        smtp: {
            host: process.env.SMTP_HOST,
            port: process.env.SMTP_PORT,
            secure: process.env.SMTP_SECURE
        }
    });
});

// Start server
app.listen(PORT, () => {
    console.log(`DEVI Email Server läuft auf Port ${PORT}`);
    console.log(`SMTP Host: ${process.env.SMTP_HOST}:${process.env.SMTP_PORT}`);
    console.log(`Admin Email: ${process.env.ADMIN_EMAIL}`);
});