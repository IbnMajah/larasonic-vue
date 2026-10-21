<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Exception;
use App\Models\Message;
use App\Models\Program;
use Illuminate\Support\Str;
use Illuminate\Console\Command;

final class GenerateFakeMessagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'messages:generate-fake {--interval=5 : Interval in seconds between messages}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Continuously generate fake messages every N seconds (for testing until mobile app is ready)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $interval = (int) $this->option('interval');

        $this->info("Starting fake message generator (every {$interval} seconds)...");
        $this->info('Press Ctrl+C to stop.');

        while (true) {
            try {
                $this->generateFakeMessage();
                $this->line('Generated fake message at '.now()->toDateTimeString());

                sleep($interval);
            } catch (Exception $e) {
                $this->error('Error generating message: '.$e->getMessage());
                sleep($interval);
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Generate a fake message.
     */
    private function generateFakeMessage(): void
    {
        // Get a random active program
        $program = Program::where('status', 'active')->inRandomOrder()->first();

        if (! $program) {
            $this->warn('No active programs available. Skipping message generation.');

            return;
        }

        $names = [
            'Modou',
            'Alieu',
            'Maja',
            'Aminata',
            'Amadou',
            'Adama',
            'Aminata',
            'Aliou',
            'Fatou',
            'Mariama',
            'Khadijatu',
            'Awa',
            'Kumba',
            'Kandeh',
        ];

        // Message templates with subject and content pairs
        $messageTemplates = [
            [
                'type' => 'general',
                'subject' => 'Great show today!',
                'content' => 'I really enjoyed listening to your program today. Keep up the great work!',
            ],
            [
                'type' => 'request',
                'subject' => 'Can you play my favorite song?',
                'content' => 'Hi, could you please play "Shape of You" by Ed Sheeran? It\'s my favorite song and I would love to hear it on your show.',
            ],
            [
                'type' => 'feedback',
                'subject' => 'Love the new segment',
                'content' => 'I just wanted to say that I really love the new segment you started. It\'s very informative and entertaining!',
            ],
            [
                'type' => 'complaint',
                'subject' => 'Audio quality issue',
                'content' => 'I noticed that the audio quality was a bit low during yesterday\'s broadcast. Could you please check the equipment?',
            ],
            [
                'type' => 'general',
                'subject' => 'Thank you for the music',
                'content' => 'Thank you for playing such great music. Your station is my favorite!',
            ],
            [
                'type' => 'request',
                'subject' => 'Song request',
                'content' => 'Could you play "Blinding Lights" by The Weeknd? I\'ve been requesting it for a while now.',
            ],
            [
                'type' => 'feedback',
                'subject' => 'Excellent programming',
                'content' => 'I wanted to give you feedback that your programming schedule is excellent. I always know when to tune in for my favorite shows.',
            ],
            [
                'type' => 'complaint',
                'subject' => 'Too many ads',
                'content' => 'I feel like there are too many advertisements interrupting the music. Could you reduce them a bit?',
            ],
            [
                'type' => 'general',
                'subject' => 'Birthday shoutout request',
                'content' => 'Hi! It\'s my birthday today and I would love a shoutout on your show. My name is Modou and I\'m turning 25!',
            ],
            [
                'type' => 'request',
                'subject' => 'Playlist suggestion',
                'content' => 'I think your playlist would be even better if you added more local artists. What do you think?',
            ],
        ];

        $name = $names[array_rand($names)];
        $template = $messageTemplates[array_rand($messageTemplates)];

        // Generate a random device ID
        $deviceId = 'device_'.Str::random(10);

        // Create the message directly
        Message::create([
            'program_id' => $program->id,
            'sender_name' => $name,
            'sender_email' => mb_strtolower($name).'@example.com',
            'sender_phone' => '+220'.rand(1000000, 9999999),
            'subject' => $template['subject'],
            'content' => $template['content'],
            'type' => $template['type'],
            'status' => 'new',
            'priority' => ['low', 'medium', 'high', 'urgent'][array_rand(['low', 'medium', 'high', 'urgent'])],
            'device_id' => $deviceId,
        ]);
    }
}
