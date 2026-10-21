<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Badge } from "@/Components/ui/badge";
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";
import { Input } from "@/Components/ui/input";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/Components/ui/select";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";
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
import { Label } from "@/Components/ui/label";

const route = inject("route");

const props = defineProps({
    schedules: Object,
    filters: Object,
    programs: Array,
    canCreate: {
        type: Boolean,
        default: false,
    },
    canEdit: {
        type: Boolean,
        default: false,
    },
    canDelete: {
        type: Boolean,
        default: false,
    },
});

const searchForm = useForm({
    search: props.filters?.search || "",
    status: props.filters?.status || "all",
    program_id: props.filters?.program_id || "all",
    is_recurring: props.filters?.is_recurring ?? null,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);
const scheduleToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("schedules.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.status = "all";
    searchForm.program_id = "all";
    searchForm.is_recurring = null;
    searchForm.get(route("schedules.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(schedule) {
    scheduleToDelete.value = schedule;
    showDeleteDialog.value = true;
}

function deleteSchedule() {
    if (scheduleToDelete.value) {
        deleteForm.delete(
            route("schedules.destroy", scheduleToDelete.value.id),
            {
                preserveScroll: true,
                onSuccess: () => {
                    showDeleteDialog.value = false;
                    scheduleToDelete.value = null;
                },
            },
        );
    }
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
    <AppLayout title="Schedules">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">Schedules</h2>
                <div class="flex items-center gap-2">
                    <Link :href="route('schedules.calendar')">
                        <Button variant="outline">
                            <Icon
                                icon="lucide:calendar-days"
                                class="h-4 w-4 mr-2"
                            />
                            Calendar View
                        </Button>
                    </Link>
                    <Link v-if="canCreate" :href="route('schedules.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4" />
                            New Schedule
                        </Button>
                    </Link>
                </div>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Filters -->
            <div class="flex flex-col gap-4 md:flex-row md:items-end">
                <div class="relative flex-1">
                    <Icon
                        icon="lucide:search"
                        class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        v-model="searchForm.search"
                        placeholder="Search by program name..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select
                    v-model="searchForm.program_id"
                    placeholder="All Programs"
                >
                    <SelectTrigger class="w-[200px]">
                        <SelectValue placeholder="Program" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Programs </SelectItem>
                        <SelectItem
                            v-for="program in programs"
                            :key="program.id"
                            :value="program.id.toString()"
                        >
                            {{ program.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="searchForm.status" placeholder="All Statuses">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Statuses </SelectItem>
                        <SelectItem value="scheduled"> Scheduled </SelectItem>
                        <SelectItem value="on-air"> On Air </SelectItem>
                        <SelectItem value="completed"> Completed </SelectItem>
                        <SelectItem value="cancelled"> Cancelled </SelectItem>
                    </SelectContent>
                </Select>
                <div class="flex items-center space-x-2">
                    <input
                        id="recurring"
                        type="checkbox"
                        :checked="searchForm.is_recurring === true"
                        @change="
                            searchForm.is_recurring = $event.target.checked
                                ? true
                                : null
                        "
                        class="rounded border-gray-300 text-primary focus:ring-primary"
                    />
                    <Label
                        for="recurring"
                        class="text-sm font-normal cursor-pointer"
                    >
                        Recurring only
                    </Label>
                </div>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Schedules Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Schedules</h3>
                    <Link v-if="canCreate" :href="route('schedules.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New Schedule
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Program</TableHead>
                            <TableHead>Start Time</TableHead>
                            <TableHead>End Time</TableHead>
                            <TableHead>Recurring</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="schedules.data.length === 0"
                            :colspan="6"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:calendar"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No schedules found
                                </p>
                                <Link
                                    v-if="canCreate"
                                    :href="route('schedules.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first schedule
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="schedule in schedules.data"
                            :key="schedule.id"
                        >
                            <TableCell>
                                <Link
                                    :href="
                                        route(
                                            'programs.show',
                                            schedule.program.id,
                                        )
                                    "
                                    class="font-medium hover:underline"
                                >
                                    {{ schedule.program.name }}
                                </Link>
                            </TableCell>
                            <TableCell>
                                {{ formatDateTime(schedule.start_time) }}
                            </TableCell>
                            <TableCell>
                                {{ formatDateTime(schedule.end_time) }}
                            </TableCell>
                            <TableCell>
                                <div
                                    v-if="schedule.is_recurring"
                                    class="space-y-1"
                                >
                                    <Badge variant="secondary">
                                        {{ schedule.recurrence_pattern }}
                                    </Badge>
                                    <div
                                        v-if="schedule.days_of_week?.length"
                                        class="text-xs text-muted-foreground"
                                    >
                                        {{ schedule.days_of_week.join(", ") }}
                                    </div>
                                    <div
                                        v-if="schedule.recurring_end_date"
                                        class="text-xs text-muted-foreground"
                                    >
                                        Until
                                        {{
                                            new Date(
                                                schedule.recurring_end_date,
                                            ).toLocaleDateString()
                                        }}
                                    </div>
                                </div>
                                <span
                                    v-else
                                    class="text-sm text-muted-foreground"
                                    >One-time</span
                                >
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[schedule.status]">
                                    {{ schedule.status }}
                                </Badge>
                            </TableCell>
                            <TableCell class="text-right">
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <Button variant="ghost" size="icon">
                                            <Icon
                                                icon="lucide:more-vertical"
                                                class="h-4 w-4"
                                            />
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent align="end">
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="
                                                    route(
                                                        'schedules.show',
                                                        schedule.id,
                                                    )
                                                "
                                            >
                                                View
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canEdit"
                                            as-child
                                        >
                                            <Link
                                                :href="
                                                    route(
                                                        'schedules.edit',
                                                        schedule.id,
                                                    )
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canDelete"
                                            class="text-destructive"
                                            @click="confirmDelete(schedule)"
                                        >
                                            Delete
                                        </DropdownMenuItem>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <!-- Pagination -->
            <div
                v-if="schedules.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ schedules.from }} to {{ schedules.to }} of
                    {{ schedules.total }} results
                </div>
                <div class="flex gap-2">
                    <Link
                        v-for="link in schedules.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'px-3 py-2 rounded-md text-sm',
                            link.active
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-background hover:bg-accent',
                            !link.url && 'pointer-events-none opacity-50',
                        ]"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                    <AlertDialogDescription>
                        This will delete the schedule for "{{
                            scheduleToDelete?.program?.name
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
