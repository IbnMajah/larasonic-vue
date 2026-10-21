<?php

declare(strict_types=1);

namespace App\Providers;

use Laravel\Jetstream\Jetstream;
use App\Actions\Jetstream\CreateTeam;
use App\Actions\Jetstream\DeleteTeam;
use App\Actions\Jetstream\DeleteUser;
use Illuminate\Support\ServiceProvider;
use App\Actions\Jetstream\AddTeamMember;
use App\Actions\Jetstream\UpdateTeamName;
use App\Actions\Jetstream\InviteTeamMember;
use App\Actions\Jetstream\RemoveTeamMember;

final class JetstreamServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePermissions();

        Jetstream::createTeamsUsing(CreateTeam::class);
        Jetstream::updateTeamNamesUsing(UpdateTeamName::class);
        Jetstream::addTeamMembersUsing(AddTeamMember::class);
        Jetstream::inviteTeamMembersUsing(InviteTeamMember::class);
        Jetstream::removeTeamMembersUsing(RemoveTeamMember::class);
        Jetstream::deleteTeamsUsing(DeleteTeam::class);
        Jetstream::deleteUsersUsing(DeleteUser::class);
    }

    /**
     * Configure the roles and permissions that are available within the application.
     */
    private function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        // Super Admin - Full system access
        Jetstream::role('super_admin', 'Super Admin', [
            'create',
            'read',
            'update',
            'delete',
        ])->description('Super Admin users can perform any action.');

        // Station Manager - Overall station operations oversight
        Jetstream::role('station_manager', 'Station Manager', [
            'create',
            'read',
            'update',
            'delete',
        ])->description('Station Manager users can manage all station operations.');

        // Program Director - Program schedule and content management
        Jetstream::role('program_director', 'Program Director', [
            'read',
            'create',
            'update',
        ])->description('Program Director users can manage program schedules and content.');

        // DJ/Host - Program-specific content and interaction management
        Jetstream::role('dj_host', 'DJ/Host', [
            'read',
            'update',
        ])->description('DJ/Host users can manage assigned program content and interactions.');

        // Sales Manager - Advertisement and banner management
        Jetstream::role('sales_manager', 'Sales Manager', [
            'read',
            'create',
            'update',
            'delete',
        ])->description('Sales Manager users can manage advertisements and banners.');

        // Content Manager - Social media and content curation
        Jetstream::role('content_manager', 'Content Manager', [
            'read',
            'create',
            'update',
            'delete',
        ])->description('Content Manager users can manage social media links and content.');

        // Legacy roles for backward compatibility
        Jetstream::role('admin', 'Administrator', [
            'create',
            'read',
            'update',
            'delete',
        ])->description('Administrator users can perform any action.');

        Jetstream::role('editor', 'Editor', [
            'read',
            'create',
            'update',
        ])->description('Editor users have the ability to read, create, and update resources.');

        Jetstream::role('viewer', 'Viewer', [
            'read',
        ])->description('Viewer users have the ability to read resources.');
    }
}
