<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Badge } from "@/Components/ui/badge";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/Components/ui/card";
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from "@/Components/ui/alert-dialog";

const route = inject("route");

const props = defineProps({
    schedule: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteSchedule() {
    deleteForm.delete(route("schedules.destroy", props.schedule.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route("schedules.index"));
        },
    });
}

function formatDateTime(dateString) {
    return new Date(dateString).toLocaleString();
}

const statusColors = {
    scheduled: "default",
    "on-air": "default",
    completed: "secondary",
    cancelled: "destructive",
};
</script>

<template>
    <AppLayout :title="`Schedule: ${schedule.program?.name}`">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('schedules.index')">
                        <Button variant="ghost" size="icon">
                            <Icon icon="lucide:arrow-left" class="h-4 w-4" />
                        </Button>
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight">
                        Schedule Details
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <Link :href="route('schedules.edit', schedule.id)">
                        <Button variant="outline">
                            <Icon icon="lucide:edit" class="h-4 w-4" />
                            Edit
                        </Button>
                    </Link>
                    <Button variant="destructive" @click="confirmDelete">
                        <Icon icon="lucide:trash-2" class="h-4 w-4" />
                        Delete
                    </Button>
                </div>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Program Info -->
            <Card>
                <CardHeader>
                    <CardTitle>Program</CardTitle>
                </CardHeader>
                <CardContent>
                    <Link
                        :href="route('programs.show', schedule.program.id)"
                        class="text-lg font-medium hover:underline"
                    >
                        {{ schedule.program.name }}
                    </Link>
                </CardContent>
            </Card>

            <!-- Schedule Details -->
            <Card>
                <CardHeader>
                    <CardTitle>Schedule Information</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Start Time
                            </p>
                            <p class="text-base font-medium">
                                {{ formatDateTime(schedule.start_time) }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                End Time
                            </p>
                            <p class="text-base font-medium">
                                {{ formatDateTime(schedule.end_time) }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Timezone
                            </p>
                            <p class="text-base font-medium">
                                {{ schedule.timezone }}
                            </p>
                        </div>
                        <div>
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Status
                            </p>
                            <Badge :variant="statusColors[schedule.status]">
                                {{ schedule.status }}
                            </Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Recurring Information -->
            <Card v-if="schedule.is_recurring">
                <CardHeader>
                    <CardTitle>Recurring Schedule</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            Pattern
                        </p>
                        <Badge variant="secondary" class="mt-1">
                            {{ schedule.recurrence_pattern }}
                        </Badge>
                    </div>
                    <div v-if="schedule.days_of_week?.length">
                        <p class="text-sm font-medium text-muted-foreground">
                            Days of Week
                        </p>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <Badge
                                v-for="day in schedule.days_of_week"
                                :key="day"
                                variant="outline"
                            >
                                {{ day.charAt(0).toUpperCase() + day.slice(1) }}
                            </Badge>
                        </div>
                    </div>
                    <div v-if="schedule.recurring_end_date">
                        <p class="text-sm font-medium text-muted-foreground">
                            Recurring Until
                        </p>
                        <p class="text-base font-medium">
                            {{ formatDateTime(schedule.recurring_end_date) }}
                        </p>
                    </div>
                    <div v-else>
                        <p class="text-sm text-muted-foreground">
                            This schedule recurs indefinitely
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Notes -->
            <Card v-if="schedule.notes">
                <CardHeader>
                    <CardTitle>Notes</CardTitle>
                </CardHeader>
                <CardContent>
                    <p class="whitespace-pre-wrap">{{ schedule.notes }}</p>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                    <AlertDialogDescription>
                        This will delete the schedule for "{{
                            schedule.program?.name
                        }}". This action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="showDeleteDialog = false">
                        Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteSchedule"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
