<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendManualEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-manual {--subject= : Email subject} {--content= : Email content}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a manual email using multiple methods';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $subject = $this->option('subject') ?: 'BHRS System - Test Email';
        $content = $this->option('content') ?: 'This is a test email from BHRS System. If you receive this, email configuration is working correctly!';
        
        $targetEmail = 'nurathirahzainuri22@gmail.com';
        
        $this->info('📧 Manual Email Sending');
        $this->info('======================');
        $this->info('Target: ' . $targetEmail);
        $this->info('Subject: ' . $subject);
        $this->info('Content: ' . substr($content, 0, 50) . '...');
        $this->info('');

        $success = false;

        // Method 1: Try Laravel Mail
        $this->info('🔧 Method 1: Laravel Mail...');
        try {
                            \Illuminate\Support\Facades\Mail::raw($content, function($message) use ($subject, $targetEmail) {
                    $message->to($targetEmail)
                            ->subject($subject)
                            ->from('nurathirahzainuri22@gmail.com', 'BHRS System');
                });
            
            $this->info('✅ Laravel Mail: SUCCESS!');
            $success = true;
            
        } catch (\Exception $e) {
            $this->error('❌ Laravel Mail: FAILED - ' . $e->getMessage());
        }

        // Method 2: Try PHP mail function
        if (!$success) {
            $this->info('🔧 Method 2: PHP mail() function...');
            try {
                $headers = [
                    'From: BHRS System <nurathirahzainuri22@gmail.com>',
                    'Reply-To: nurathirahzainuri22@gmail.com',
                    'X-Mailer: PHP/' . phpversion(),
                    'Content-Type: text/plain; charset=UTF-8'
                ];

                $result = mail($targetEmail, $subject, $content, implode("\r\n", $headers));
                
                if ($result) {
                    $this->info('✅ PHP mail(): SUCCESS!');
                    $success = true;
                } else {
                    $this->error('❌ PHP mail(): FAILED');
                }
                
            } catch (\Exception $e) {
                $this->error('❌ PHP mail(): FAILED - ' . $e->getMessage());
            }
        }

        // Method 3: Try direct SMTP connection
        if (!$success) {
            $this->info('🔧 Method 3: Direct SMTP connection...');
            try {
                $this->sendDirectSMTP($targetEmail, $subject, $content);
                $this->info('✅ Direct SMTP: SUCCESS!');
                $success = true;
                
            } catch (\Exception $e) {
                $this->error('❌ Direct SMTP: FAILED - ' . $e->getMessage());
            }
        }

        $this->info('');
        if ($success) {
            $this->info('🎉 Email sent successfully!');
            $this->info('📧 Check your email inbox (and spam folder) for the email.');
        } else {
            $this->error('💥 All email methods failed.');
            $this->info('');
            $this->info('🔧 Troubleshooting Steps:');
            $this->info('1. Check your internet connection');
            $this->info('2. Temporarily disable Windows Firewall');
            $this->info('3. Check antivirus software settings');
            $this->info('4. Verify Gmail app password is correct');
            $this->info('5. Ensure 2-Step Verification is enabled on Gmail');
            $this->info('');
            $this->info('📧 Alternative: Use a different email service like Outlook or Yahoo');
        }

        return $success ? 0 : 1;
    }

    /**
     * Send email using direct SMTP connection
     */
    protected function sendDirectSMTP($to, $subject, $content)
    {
        $host = 'smtp.gmail.com';
        $port = 587;
        $username = 'nurathirahzainuri22@gmail.com';
        $password = 'jppgrhfkaemqbhlu'; // You need to replace this with the actual app password

        $socket = fsockopen($host, $port, $errno, $errstr, 30);
        
        if (!$socket) {
            throw new \Exception("Could not connect to $host:$port - $errstr ($errno)");
        }

        // Read server greeting
        $response = fgets($socket, 515);
        if (substr($response, 0, 3) != '220') {
            throw new \Exception("Server greeting failed: $response");
        }

        // Send EHLO
        fputs($socket, "EHLO localhost\r\n");
        $response = fgets($socket, 515);

        // Start TLS
        fputs($socket, "STARTTLS\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '220') {
            throw new \Exception("STARTTLS failed: $response");
        }

        // Upgrade to TLS
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new \Exception("TLS upgrade failed");
        }

        // Send EHLO again after TLS
        fputs($socket, "EHLO localhost\r\n");
        $response = fgets($socket, 515);

        // Authenticate
        fputs($socket, "AUTH LOGIN\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '334') {
            throw new \Exception("AUTH LOGIN failed: $response");
        }

        fputs($socket, base64_encode($username) . "\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '334') {
            throw new \Exception("Username authentication failed: $response");
        }

        fputs($socket, base64_encode($password) . "\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '235') {
            throw new \Exception("Password authentication failed: $response");
        }

        // Send email
        fputs($socket, "MAIL FROM: <$username>\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '250') {
            throw new \Exception("MAIL FROM failed: $response");
        }

        fputs($socket, "RCPT TO: <$to>\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '250') {
            throw new \Exception("RCPT TO failed: $response");
        }

        fputs($socket, "DATA\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '354') {
            throw new \Exception("DATA failed: $response");
        }

        $headers = [
            "From: BHRS System <$username>",
            "To: $to",
            "Subject: $subject",
            "Date: " . date('r'),
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "",
            $content,
            "."
        ];

        fputs($socket, implode("\r\n", $headers) . "\r\n");
        $response = fgets($socket, 515);
        
        if (substr($response, 0, 3) != '250') {
            throw new \Exception("Message sending failed: $response");
        }

        fputs($socket, "QUIT\r\n");
        fclose($socket);
    }
} 