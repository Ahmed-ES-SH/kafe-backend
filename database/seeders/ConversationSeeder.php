<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Get some user IDs to assign as participants
            $users = User::inRandomOrder()->take(10)->pluck('id');

            // Ensure we have at least 2 users
            if ($users->count() < 2) {
                $this->command->error('Not enough users to seed conversations.');
                return;
            }

            // Create 10 conversations
            $conversations = collect();

            for ($i = 0; $i < 10; $i++) {
                $participantOne = $users->random();
                do {
                    $participantTwo = $users->random();
                } while ($participantTwo === $participantOne);

                $conversation = Conversation::create([
                    'deleted_by' => null,
                    'participant_one_id' => $participantOne,
                    'participant_two_id' => $participantTwo,
                ]);

                $conversations->push($conversation);
            }

            // Add messages to the first 2 conversations
            foreach ($conversations->take(2) as $conversation) {
                for ($j = 0; $j < 5; $j++) {
                    Message::create([
                        'conversation_id' => $conversation->id,
                        'sender_id' => $j % 2 === 0 ? $conversation->participant_one_id : $conversation->participant_two_id,
                        'message' => "This is test message #$j",
                        'attachment' => null,
                    ]);
                }
            }
        });
    }
}
