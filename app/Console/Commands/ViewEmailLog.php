<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ViewEmailLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:view-log {--limit=10 : Number of recent notifications to show}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'View recent email notification logs from the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = $this->option('limit');
        
        $this->info('📧 Recent Email Notification Logs (Last ' . $limit . ' entries):');
        $this->info('');

        try {
            $notifications = DB::table('notifications')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            if ($notifications->isEmpty()) {
                $this->info('No email notifications found in the database.');
                $this->info('');
                $this->info('💡 To generate notifications:');
                $this->info('• Create a new reservation (sends confirmation email)');
                $this->info('• Run: php artisan reservations:send-reminders (sends reminder emails)');
                $this->info('• Run: php artisan notification:send-test (sends test email)');
                return 0;
            }

            $headers = ['ID', 'Type', 'Data', 'Created At', 'Read At'];
            $rows = [];

            foreach ($notifications as $notification) {
                $data = json_decode($notification->data, true);
                $type = class_basename($notification->type);
                
                $rows[] = [
                    $notification->id,
                    $type,
                    $data['message'] ?? 'N/A',
                    $notification->created_at,
                    $notification->read_at ?? 'Unread'
                ];
            }

            $this->table($headers, $rows);
            
            $this->info('');
            $this->info('📊 Summary:');
            $this->info('• Total notifications: ' . $notifications->count());
            $this->info('• Target email: nurathirahzainuri22@gmail.com');
            $this->info('• Latest notification: ' . $notifications->first()->created_at);
            
        } catch (\Exception $e) {
            $this->error('❌ Error accessing notification logs: ' . $e->getMessage());
            $this->info('');
            $this->info('🔧 This might be because the notifications table doesn\'t exist yet.');
            $this->info('💡 Run: php artisan notifications:table && php artisan migrate');
        }

        return 0;
    }
} 