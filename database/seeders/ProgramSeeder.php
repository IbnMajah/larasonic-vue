<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use RuntimeException;
use App\Models\Program;
use Illuminate\Database\Seeder;

final class ProgramSeeder extends Seeder
{
    /**
     * Seed HillTop Radio's Gambian programmes and their hosts.
     */
    public function run(): void
    {
        $admin = $this->admin();

        foreach ($this->programs() as $program) {
            $record = Program::query()->updateOrCreate(
                ['name' => $program['name']],
                [
                    'description' => $program['description'],
                    'type' => $program['type'],
                    'status' => 'active',
                    'created_by' => $admin->id,
                ],
            );

            $record->hosts()->sync($program['hosts']);
        }
    }

    private function admin(): User
    {
        $admin = User::query()->where('email', 'test@example.com')->first()
            ?? User::query()->where('role', 'super_admin')->first();

        if ($admin === null) {
            throw new RuntimeException('Seed a super admin before seeding programs.');
        }

        return $admin;
    }

    /**
     * @return list<array{name: string, description: string, type: string, hosts: list<int>}>
     */
    private function programs(): array
    {
        $fatou = $this->host('Fatou Jallow', 'fatou.jallow@hilltop.test');
        $kaddy = $this->host('Kaddy Darboe', 'kaddy.darboe@hilltop.test');
        $modou = $this->host('Modou Ceesay', 'modou.ceesay@hilltop.test');
        $lamin = $this->host('Lamin Touray', 'lamin.touray@hilltop.test', 'program_director');
        $isatou = $this->host('Isatou Njie', 'isatou.njie@hilltop.test');
        $amadou = $this->host('Amadou Bah', 'amadou.bah@hilltop.test');
        $ousman = $this->host('Ousman Sowe', 'ousman.sowe@hilltop.test');
        $kebba = $this->host('Kebba Suso', 'kebba.suso@hilltop.test');

        return [
            [
                'name' => 'Suba Kaira',
                'description' => 'Breakfast show from Banjul, every morning. Headlines, weather for the Kombos, and music to open the day, in English with Mandinka and Wolof crosses.',
                'type' => 'live',
                'hosts' => [$fatou->id, $lamin->id],
            ],
            [
                'name' => 'Mandinka Kibaaro',
                'description' => 'News and public affairs in Mandinka for listeners in the Kombos and up-country.',
                'type' => 'live',
                'hosts' => [$kaddy->id],
            ],
            [
                'name' => 'Wolof Waxtaan',
                'description' => 'Open-line conversation in Wolof on markets, schools, and neighbourhood life in Serekunda, Latrikunda, and Brikama.',
                'type' => 'live',
                'hosts' => [$modou->id],
            ],
            [
                'name' => 'HillTop News',
                'description' => 'The station English bulletin: government, the National Assembly, and headlines from across West Africa.',
                'type' => 'live',
                'hosts' => [$lamin->id],
            ],
            [
                'name' => 'Kombo Request',
                'description' => 'Listener requests spanning mbalax, afro-manding, and Gambian hip hop, with dedications from Greater Banjul.',
                'type' => 'live',
                'hosts' => [$isatou->id],
            ],
            [
                'name' => 'Fula Hour',
                'description' => 'A Pulaar magazine for Fula-speaking communities, with regional news and voices from the diaspora.',
                'type' => 'live',
                'hosts' => [$amadou->id],
            ],
            [
                'name' => 'Banjul Drive',
                'description' => 'Evening drive along Kairaba Avenue and the coastal road, with traffic, sport, and a look at tomorrow\'s headlines.',
                'type' => 'live',
                'hosts' => [$ousman->id],
            ],
            [
                'name' => 'Juma Hour',
                'description' => 'Friday reflection after prayers: a short talk, community announcements, and nasheeds.',
                'type' => 'live',
                'hosts' => [$amadou->id, $lamin->id],
            ],
            [
                'name' => 'Sunu Football',
                'description' => 'Gambian football with the Scorpions and the weekend\'s GFF fixtures, including calls from the stands.',
                'type' => 'live',
                'hosts' => [$ousman->id],
            ],
            [
                'name' => 'Kora Nights',
                'description' => 'Pre-recorded sets of kora, xalam, and Manding classics. Saturday night, and Sunday from late afternoon through midnight.',
                'type' => 'pre-recorded',
                'hosts' => [$kebba->id],
            ],
            [
                'name' => 'Ndaje Sunday',
                'description' => 'Sunday gathering from mid-morning into early afternoon, with community leaders, mosque and church notices, and family news from across the country.',
                'type' => 'live',
                'hosts' => [$fatou->id],
            ],
            [
                'name' => 'Dawn Playlist',
                'description' => 'Automated music bed from midnight until Suba Kaira takes the air at 06:00.',
                'type' => 'automated',
                'hosts' => [],
            ],
            [
                'name' => 'After Dark',
                'description' => 'Weeknight music through to midnight: mbalax, afro-manding, and Gambian hip hop from the Kombos.',
                'type' => 'live',
                'hosts' => [$isatou->id],
            ],
        ];
    }

    private function host(string $name, string $email, string $role = 'dj_host'): User
    {
        return User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => $role,
                'is_approved' => true,
                'approved_at' => now(),
            ],
        );
    }
}
