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
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";

const route = inject("route");

const props = defineProps({
    program: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteProgram() {
    deleteForm.delete(route("programs.destroy", props.program.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route("programs.index"));
        },
    });
}

const statusColors = {
    active: "default",
    inactive: "secondary",
    archived: "outline",
};

const typeLabels = {
    live: "Live",
    "pre-recorded": "Pre-recorded",
    automated: "Automated",
};
</script>

<template>
    <AppLayout :title="program.name">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('programs.index')">
                        <Button variant="ghost" size="icon">
                            <Icon icon="lucide:arrow-left" class="h-4 w-4" />
                        </Button>
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight">
                        {{ program.name }}
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <Link :href="route('programs.edit', program.id)">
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
            <!-- Program Image and Basic Info -->
            <Card>
                <CardHeader>
                    <div class="flex items-start gap-6">
                        <div v-if="program.image" class="flex-shrink-0">
                            <img
                                :src="`/storage/${program.image}`"
                                :alt="program.name"
                                class="h-32 w-32 rounded-lg object-cover"
                            />
                        </div>
                        <div
                            v-else
                            class="flex h-32 w-32 items-center justify-center rounded-lg bg-muted"
                        >
                            <Icon
                                icon="lucide:radio"
                                class="h-12 w-12 text-muted-foreground"
                            />
                        </div>
                        <div class="flex-1 space-y-2">
                            <div class="flex items-center gap-2">
                                <CardTitle>{{ program.name }}</CardTitle>
                                <Badge :variant="statusColors[program.status]">
                                    {{ program.status }}
                                </Badge>
                                <Badge variant="outline">
                                    {{ typeLabels[program.type] }}
                                </Badge>
                            </div>
                            <CardDescription v-if="program.description">
                                {{ program.description }}
                            </CardDescription>
                        </div>
                    </div>
                </CardHeader>
            </Card>

            <!-- Hosts/DJs -->
            <Card>
                <CardHeader>
                    <CardTitle>Hosts/DJs</CardTitle>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="program.hosts?.length"
                        class="flex flex-wrap gap-2"
                    >
                        <div
                            v-for="host in program.hosts"
                            :key="host.id"
                            class="flex items-center gap-2 rounded-lg border px-3 py-2"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10 text-sm font-medium"
                            >
                                {{ host.name.charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <div class="font-medium">{{ host.name }}</div>
                                <div class="text-sm text-muted-foreground">
                                    {{ host.email }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-muted-foreground">
                        No hosts assigned to this program
                    </p>
                </CardContent>
            </Card>

            <!-- Recent Schedules -->
            <Card>
                <CardHeader>
                    <CardTitle>Recent Schedules</CardTitle>
                    <CardDescription>
                        Upcoming and recent schedules for this program
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div v-if="program.schedules?.length">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Start Time</TableHead>
                                    <TableHead>End Time</TableHead>
                                    <TableHead>Status</TableHead>
                                    <TableHead>Recurring</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="schedule in program.schedules"
                                    :key="schedule.id"
                                >
                                    <TableCell>
                                        {{
                                            new Date(
                                                schedule.start_time,
                                            ).toLocaleString()
                                        }}
                                    </TableCell>
                                    <TableCell>
                                        {{
                                            new Date(
                                                schedule.end_time,
                                            ).toLocaleString()
                                        }}
                                    </TableCell>
                                    <TableCell>
                                        <Badge variant="outline">
                                            {{ schedule.status }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Badge
                                            v-if="schedule.is_recurring"
                                            variant="secondary"
                                        >
                                            {{ schedule.recurrence_pattern }}
                                        </Badge>
                                        <span
                                            v-else
                                            class="text-muted-foreground"
                                            >One-time</span
                                        >
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                    <p v-else class="text-muted-foreground">
                        No schedules found for this program
                    </p>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                    <AlertDialogDescription>
                        This will delete "{{ program.name }}". This action
                        cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="showDeleteDialog = false">
                        Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteProgram"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
