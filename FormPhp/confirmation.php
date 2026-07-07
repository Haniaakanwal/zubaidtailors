<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Confirmed — Zubaid Tailoring</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Modern Clean Layout Alignment */
        .confirm-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
        }
        
        .brand-logo {
            height: 7rem;
            width: auto;
            margin-bottom: 2rem;
        }

        .success-message-block {
            margin-bottom: 3rem;
        }

        .success-message-block h1 {
            color: var(--brand-red, #b11e1e);
            font-family: var(--font-display), serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .success-message-block .sub-heading {
            color: var(--text-on-ink, #efe6d8);
            font-size: 1.25rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .success-message-block .tagline {
            color: var(--text-on-ink-muted, #b6a58e);
            font-size: 1rem;
        }

        .company-meta-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-on-ink, #efe6d8);
            margin-top: 2rem;
            letter-spacing: 0.02em;
        }

        /* Combined support footer with inline action buttons */
        .support-footer-callout {
            margin-top: 1rem;
            font-size: 0.95rem;
            color: var(--text-on-ink-muted, #b6a58e);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .support-phone-number {
            color: var(--text-on-ink, #efe6d8);
            font-weight: 600;
        }

        /* Action Icon Button Container Styles */
        .action-icon-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            text-decoration: none;
            transition: transform 120ms ease, background-color 120ms ease;
        }

        .action-icon-link:hover {
            transform: scale(1.15);
        }

        .link-call {
            background-color: rgba(13, 148, 136, 0.15);
            color: #0d9488;
        }
        .link-call:hover {
            background-color: #0d9488;
            color: #ffffff;
        }

        .link-whatsapp {
            background-color: rgba(37, 211, 102, 0.15);
            color: #25d366;
        }
        .link-whatsapp:hover {
            background-color: #25d366;
            color: #ffffff;
        }

        .action-icon-link svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }
    </style>
</head>
<body>

    <div class="confirm-shell">
        <div class="confirm-container">
            
       
            <img src="Logo.png" alt="Zubaid Tailoring" class="brand-logo" />

         
            <div class="confirm-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <div class="success-message-block">
                <h1>Thank You!</h1>
                <p class="sub-heading">Your appointment has been booked successfully.</p>
                <p class="tagline">We look forward to tailoring for you!</p>
            </div>

            
            <div class="company-meta-title">
                Zubaid Tailoring, Embroidery & Exhibition
            </div>
            

            <div class="support-footer-callout">
                <span>For support or queries, call</span>
                
                
               
                <a href="tel:+971503266786" class="action-icon-link link-call" title="Call Company Support">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </a>
                
               
                <a href="https://wa.me/971503266786" target="_blank" class="action-icon-link link-whatsapp" title="Chat on WhatsApp">
                    <svg viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.992-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-2.64-1.03-5.122-2.906-6.997-1.875-1.874-4.361-2.903-7.01-2.903-5.45 0-9.886 4.435-9.89 9.888-.001 2.224.602 4.113 1.623 5.87l-.999 3.647 3.791-.994z"/></svg>
                </a>
                <span class="support-phone-number">+971 50 326 6786</span>
            </div>

  
            <div class="confirm-actions">
                <a href="index.php" class="btn-ghost">Book another appointment</a>
            </div>
            
        </div>
    </div>

    <script>
       
        (function () {
            sessionStorage.removeItem('zt_appointment');
        })();
    </script>
</body>
</html>