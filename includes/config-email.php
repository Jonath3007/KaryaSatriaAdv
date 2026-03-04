<?php
/**
 * Konfigurasi Email - PT Karya Satria Advertising
 * Simpan file ini di lokasi yang tidak dapat diakses publik atau gunakan .htaccess untuk memproteksinya.
 */

return [
    'smtp_host' => 'smtp-relay.brevo.com',
    'smtp_port' => 587,
    'smtp_user' => '85ed54001@smtp-brevo.com', // Gantilah dengan login SMTP Brevo Anda
    'smtp_pass' => 'xsmtpsib-8321016847249a512c1ef5cd338cf4e8fcf5bc4eb79cf1865910129718f4a-7M26X3y59FzO1B0G', // Gantilah dengan Master Password/Key Brevo Anda
    'smtp_secure' => 'tls',
    'smtp_auth' => true,
    
    // --- SENDER CONFIGURATION (Must be verified in Brevo) ---
    'sender_email'  => 'purwokerto@karyasatria.com', 
    'sender_name'   => 'Karya Satria Advertising',

    // --- RECIPIENT CONFIGURATION (Where notifications are sent) ---
    // Note: If you can only send to yourself, your Brevo account might still be in "Sandbox/Validation" mode.
    // Ensure your account is fully validated by Brevo team to send to any address.
    'recipient_email' => 'purwokerto@karyasatria.com', 
    
    // Legacy support for scripts using these keys
    'company_email' => 'purwokerto@karyasatria.com',
    'company_name'  => 'Karya Satria Advertising',
];
