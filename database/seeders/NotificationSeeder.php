<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notifications = [
            [
                'type' => 'ROOM_CHANGE',
                'title' => 'Room Change',
                'message' => 'Algorithmics 2 exam moved to Room 23',
                'target_roles' => ['student'],
                'target_user_id' => null,
            ],
            [
                'type' => 'NEW_EXAM',
                'title' => 'New Exam Added',
                'message' => 'Database Systems Final Exam schedule released',
                'target_roles' => ['student'],
                'target_user_id' => null,
            ],
            [
                'type' => 'SCHEDULE_UPDATE',
                'title' => 'Schedule Update',
                'message' => 'Mathematics mid-term time changed to 14:00',
                'target_roles' => ['student'],
                'target_user_id' => null,
            ],
            [
                'type' => 'ANNOUNCEMENT',
                'title' => 'Announcement',
                'message' => 'End of semester exam period begins January 12th',
                'target_roles' => ['student', 'teacher'],
                'target_user_id' => null,
            ],
        ];

        foreach ($notifications as $notificationData) {
            Notification::create($notificationData);
        }
    }
}
