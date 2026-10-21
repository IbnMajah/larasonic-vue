<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Exception;
use App\Models\Program;
use Illuminate\Support\Str;
use App\Models\TrackRequest;
use Illuminate\Console\Command;

final class GenerateFakeTrackRequestsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'track-requests:generate-fake {--interval=5 : Interval in seconds between requests}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Continuously generate fake track requests every N seconds (for testing until mobile app is ready)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $interval = (int) $this->option('interval');

        $this->info("Starting fake track request generator (every {$interval} seconds)...");
        $this->info('Press Ctrl+C to stop.');

        while (true) {
            try {
                $this->generateFakeTrackRequest();
                $this->line('Generated fake track request at '.now()->toDateTimeString());

                sleep($interval);
            } catch (Exception $e) {
                $this->error('Error generating track request: '.$e->getMessage());
                sleep($interval);
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Generate a fake track request.
     */
    private function generateFakeTrackRequest(): void
    {
        // Get a random active program
        $program = Program::where('status', 'active')->inRandomOrder()->first();

        if (! $program) {
            $this->warn('No active programs available. Skipping track request generation.');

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
            'Kumba',
        ];

        // Generate fake track request data - artist and track pairs
        $artistTracks = [
            ['artist' => 'Ed Sheeran', 'track' => 'Shape of You'],
            ['artist' => 'The Weeknd', 'track' => 'Blinding Lights'],
            ['artist' => 'Harry Styles', 'track' => 'Watermelon Sugar'],
            ['artist' => 'Dua Lipa', 'track' => 'Levitating'],
            ['artist' => 'Olivia Rodrigo', 'track' => 'Good 4 U'],
            ['artist' => 'The Kid LAROI', 'track' => 'Stay'],
            ['artist' => 'Harry Styles', 'track' => 'As It Was'],
            ['artist' => 'Glass Animals', 'track' => 'Heat Waves'],
            ['artist' => 'Lil Nas X', 'track' => 'Industry Baby'],
            ['artist' => 'Lizzo', 'track' => 'About Damn Time'],
            ['artist' => 'Kate Bush', 'track' => 'Running Up That Hill'],
            ['artist' => 'Sam Smith', 'track' => 'Unholy'],
            ['artist' => 'Miley Cyrus', 'track' => 'Flowers'],
            ['artist' => 'Taylor Swift', 'track' => 'Anti-Hero'],
            ['artist' => 'Selena Gomez', 'track' => 'Calm Down'],
            ['artist' => 'Sia', 'track' => 'Unstoppable'],
            ['artist' => 'Billie Eilish', 'track' => 'Bad Guy'],
            ['artist' => 'Post Malone', 'track' => 'Circles'],
            ['artist' => 'Ariana Grande', 'track' => 'Positions'],
            ['artist' => 'Drake', 'track' => 'God\'s Plan'],
            ['artist' => 'Doja Cat', 'track' => 'Say So'],
            ['artist' => 'Justin Bieber', 'track' => 'Peaches'],
            ['artist' => 'SZA', 'track' => 'Kill Bill'],
            ['artist' => 'Lana Del Rey', 'track' => 'Summertime Sadness'],
        ];

        // Randomly select an artist-track pair
        $selectedPair = $artistTracks[array_rand($artistTracks)];
        $artist = $selectedPair['artist'];
        $track = $selectedPair['track'];
        $name = $names[array_rand($names)];

        // Generate a random device ID
        $deviceId = 'device_'.Str::random(10);

        // Create the track request directly
        TrackRequest::create([
            'program_id' => $program->id,
            'track_title' => $track,
            'artist' => $artist,
            'requester_name' => $name,
            'requester_email' => mb_strtolower($name).'@example.com',
            'device_id' => $deviceId,
            'status' => 'pending',
            'priority' => ['low', 'medium', 'high'][array_rand(['low', 'medium', 'high'])],
            'requested_at' => now(),
        ]);
    }
}
