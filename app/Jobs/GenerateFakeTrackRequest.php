<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Program;
use Illuminate\Support\Str;
use App\Models\TrackRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

final class GenerateFakeTrackRequest implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get a random active program
        $program = Program::where('status', 'active')->inRandomOrder()->first();

        if (! $program) {
            return; // No active programs available
        }

        // Generate fake track request data
        $artists = [
            'Ed Sheeran',
            'Taylor Swift',
            'The Weeknd',
            'Billie Eilish',
            'Post Malone',
            'Ariana Grande',
            'Drake',
            'Dua Lipa',
            'Harry Styles',
            'Olivia Rodrigo',
            'Bad Bunny',
            'The Kid LAROI',
            'Doja Cat',
            'Justin Bieber',
            'SZA',
            'Lana Del Rey',
        ];

        $tracks = [
            'Shape of You',
            'Blinding Lights',
            'Watermelon Sugar',
            'Levitating',
            'Good 4 U',
            'Stay',
            'As It Was',
            'Heat Waves',
            'Industry Baby',
            'About Damn Time',
            'Running Up That Hill',
            'Unholy',
            'Flowers',
            'Anti-Hero',
            'Calm Down',
            'Unstoppable',
        ];

        $names = [
            'John',
            'Sarah',
            'Michael',
            'Emily',
            'David',
            'Jessica',
            'James',
            'Ashley',
            'Robert',
            'Amanda',
            'William',
            'Melissa',
            'Richard',
            'Nicole',
            'Joseph',
            'Michelle',
        ];

        $artist = $artists[array_rand($artists)];
        $track = $tracks[array_rand($tracks)];
        $name = $names[array_rand($names)];

        // Generate a random device ID
        $deviceId = 'device_'.Str::random(10);

        // Create the track request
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
