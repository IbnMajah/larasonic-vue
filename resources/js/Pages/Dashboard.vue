<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { computed, inject } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            totalPrograms: 0,
            totalSchedules: 0,
            unreadMessages: 0,
            pendingTrackRequests: 0,
            activeAdvertisements: 0,
            activeBanners: 0,
        }),
    },
});

const route = inject("route");
const page = usePage();

const userRole = computed(() => page.props.auth?.user?.role || "dj_host");

// Define which stats and actions each role can see
const rolePermissions = {
    super_admin: {
        showPrograms: true,
        showSchedules: true,
        showMessages: true,
        showTrackRequests: true,
        showAdvertisements: true,
        showBanners: true,
        canCreateProgram: true,
        canCreateSchedule: true,
    },
    station_manager: {
        showPrograms: true,
        showSchedules: true,
        showMessages: true,
        showTrackRequests: true,
        showAdvertisements: true,
        showBanners: true,
        canCreateProgram: true,
        canCreateSchedule: true,
    },
    program_director: {
        showPrograms: true,
        showSchedules: true,
        showMessages: true,
        showTrackRequests: true,
        showAdvertisements: false,
        showBanners: false,
        canCreateProgram: true,
        canCreateSchedule: true,
    },
    dj_host: {
        showPrograms: true,
        showSchedules: true,
        showMessages: true,
        showTrackRequests: true,
        showAdvertisements: false,
        showBanners: false,
        canCreateProgram: false,
        canCreateSchedule: false,
    },
    sales_manager: {
        showPrograms: false,
        showSchedules: false,
        showMessages: false,
        showTrackRequests: false,
        showAdvertisements: true,
        showBanners: true,
        canCreateProgram: false,
        canCreateSchedule: false,
    },
    content_manager: {
        showPrograms: false,
        showSchedules: false,
        showMessages: false,
        showTrackRequests: false,
        showAdvertisements: true,
        showBanners: true,
        canCreateProgram: false,
        canCreateSchedule: false,
    },
};

const permissions = computed(
    () => rolePermissions[userRole.value] || rolePermissions.dj_host,
);
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight">Dashboard</h2>
        </template>

        <div class="space-y-6">
            <!-- Statistics Cards -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-if="permissions.showPrograms">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Active Programs
                        </CardTitle>
                        <Icon
                            icon="lucide:radio"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.totalPrograms }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Total active programs
                        </p>
                    </CardContent>
                </Card>

                <Card v-if="permissions.showSchedules">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Scheduled Programs
                        </CardTitle>
                        <Icon
                            icon="lucide:calendar"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.totalSchedules }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Upcoming schedules
                        </p>
                    </CardContent>
                </Card>

                <Card v-if="permissions.showMessages">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Unread Messages
                        </CardTitle>
                        <Icon
                            icon="lucide:mail"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.unreadMessages }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Messages awaiting response
                        </p>
                    </CardContent>
                </Card>

                <Card v-if="permissions.showTrackRequests">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Pending Track Requests
                        </CardTitle>
                        <Icon
                            icon="lucide:music"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.pendingTrackRequests }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Requests awaiting approval
                        </p>
                    </CardContent>
                </Card>

                <Card v-if="permissions.showAdvertisements">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Active Advertisements
                        </CardTitle>
                        <Icon
                            icon="lucide:megaphone"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.activeAdvertisements }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Currently running ads
                        </p>
                    </CardContent>
                </Card>

                <Card v-if="permissions.showBanners">
                    <CardHeader
                        class="flex flex-row items-center justify-between space-y-0 pb-2"
                    >
                        <CardTitle class="text-sm font-medium">
                            Active Banners
                        </CardTitle>
                        <Icon
                            icon="lucide:image"
                            class="h-4 w-4 text-muted-foreground"
                        />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ stats.activeBanners }}
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Currently displayed banners
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Quick Actions -->
            <Card>
                <CardHeader>
                    <CardTitle>Quick Actions</CardTitle>
                    <CardDescription>
                        Common tasks and shortcuts
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <Link
                            v-if="permissions.canCreateProgram"
                            :href="route('programs.create')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:radio" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">Create Program</div>
                                <div class="text-sm text-muted-foreground">
                                    Add a new radio program
                                </div>
                            </div>
                        </Link>

                        <Link
                            v-if="permissions.canCreateSchedule"
                            :href="route('schedules.create')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:calendar-plus" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">Schedule Program</div>
                                <div class="text-sm text-muted-foreground">
                                    Create a new schedule
                                </div>
                            </div>
                        </Link>

                        <Link
                            v-if="permissions.showMessages"
                            :href="route('messages.index')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:inbox" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">View Messages</div>
                                <div class="text-sm text-muted-foreground">
                                    Check listener messages
                                </div>
                            </div>
                            <Badge
                                v-if="stats.unreadMessages > 0"
                                variant="destructive"
                                class="ml-auto"
                            >
                                {{ stats.unreadMessages }}
                            </Badge>
                        </Link>

                        <Link
                            v-if="permissions.showTrackRequests"
                            :href="route('track-requests.index')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:music-2" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">Track Requests</div>
                                <div class="text-sm text-muted-foreground">
                                    Manage track requests
                                </div>
                            </div>
                            <Badge
                                v-if="stats.pendingTrackRequests > 0"
                                variant="secondary"
                                class="ml-auto"
                            >
                                {{ stats.pendingTrackRequests }}
                            </Badge>
                        </Link>

                        <Link
                            v-if="permissions.showAdvertisements"
                            :href="route('advertisements.index')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:megaphone" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">Manage Ads</div>
                                <div class="text-sm text-muted-foreground">
                                    Create or edit advertisements
                                </div>
                            </div>
                        </Link>

                        <Link
                            v-if="permissions.showBanners"
                            :href="route('banners.index')"
                            class="flex items-center gap-3 rounded-lg border p-4 hover:bg-accent transition-colors"
                        >
                            <Icon icon="lucide:image-plus" class="h-5 w-5" />
                            <div>
                                <div class="font-medium">Manage Banners</div>
                                <div class="text-sm text-muted-foreground">
                                    Create or edit banners
                                </div>
                            </div>
                        </Link>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
