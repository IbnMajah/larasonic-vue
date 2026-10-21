<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { computed, inject, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Badge } from "@/Components/ui/badge";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/Components/ui/select";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog";
import { Tabs, TabsList, TabsTrigger } from "@/Components/ui/tabs";

const route = inject("route");

const props = defineProps({
    schedules: Array,
    startDate: String,
    endDate: String,
    view: String,
    filters: Object,
    programs: Array,
});

const currentView = ref(props.view || "month");
const currentDate = ref(new Date(props.startDate || new Date()));
const selectedSchedule = ref(null);
const showScheduleDialog = ref(false);

const filterForm = useForm({
    program_id: props.filters?.program_id || "all",
    status: props.filters?.status || "all",
});

// Format date for display
function formatDate(date) {
    return new Date(date).toLocaleDateString("en-US", {
        weekday: "short",
        month: "short",
        day: "numeric",
    });
}

// Format time for display
function formatTime(date) {
    return new Date(date).toLocaleTimeString("en-US", {
        hour: "numeric",
        minute: "2-digit",
    });
}

// Get days in month
function getDaysInMonth(date) {
    const year = date.getFullYear();
    const month = date.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startingDayOfWeek = firstDay.getDay();

    const days = [];
    // Add empty cells for days before the first day of the month
    for (let i = 0; i < startingDayOfWeek; i++) {
        days.push(null);
    }
    // Add all days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        days.push(new Date(year, month, day));
    }
    return days;
}

// Get week dates
function getWeekDates(date) {
    const week = [];
    const startOfWeek = new Date(date);
    startOfWeek.setDate(date.getDate() - date.getDay()); // Sunday
    for (let i = 0; i < 7; i++) {
        const day = new Date(startOfWeek);
        day.setDate(startOfWeek.getDate() + i);
        week.push(day);
    }
    return week;
}

// Get schedules for a specific date
function getSchedulesForDate(date) {
    if (!date) return [];
    const dateStr = date.toISOString().split("T")[0];
    const dateOnly = new Date(dateStr);

    return props.schedules.filter((schedule) => {
        if (!schedule.is_recurring) {
            const scheduleDate = new Date(schedule.start_time)
                .toISOString()
                .split("T")[0];
            return scheduleDate === dateStr;
        } else {
            // Handle recurring schedules
            const scheduleStart = new Date(schedule.start_time);
            scheduleStart.setHours(0, 0, 0, 0);
            const scheduleEnd = schedule.recurring_end_date
                ? new Date(schedule.recurring_end_date)
                : null;
            if (scheduleEnd) {
                scheduleEnd.setHours(0, 0, 0, 0);
            }

            // Check if date is within recurring period
            if (dateOnly < scheduleStart) return false;
            if (scheduleEnd && dateOnly > scheduleEnd) return false;

            if (schedule.recurrence_pattern === "daily") {
                return true;
            } else if (schedule.recurrence_pattern === "weekly") {
                const dayNames = [
                    "sunday",
                    "monday",
                    "tuesday",
                    "wednesday",
                    "thursday",
                    "friday",
                    "saturday",
                ];
                const dayName = dayNames[date.getDay()];
                return schedule.days_of_week?.includes(dayName) || false;
            }
        }
        return false;
    });
}

// Navigate to previous period
function previousPeriod() {
    if (currentView.value === "month") {
        currentDate.value = new Date(
            currentDate.value.getFullYear(),
            currentDate.value.getMonth() - 1,
            1,
        );
    } else if (currentView.value === "week") {
        currentDate.value = new Date(
            currentDate.value.getTime() - 7 * 24 * 60 * 60 * 1000,
        );
    } else {
        currentDate.value = new Date(
            currentDate.value.getTime() - 24 * 60 * 60 * 1000,
        );
    }
    loadCalendar();
}

// Navigate to next period
function nextPeriod() {
    if (currentView.value === "month") {
        currentDate.value = new Date(
            currentDate.value.getFullYear(),
            currentDate.value.getMonth() + 1,
            1,
        );
    } else if (currentView.value === "week") {
        currentDate.value = new Date(
            currentDate.value.getTime() + 7 * 24 * 60 * 60 * 1000,
        );
    } else {
        currentDate.value = new Date(
            currentDate.value.getTime() + 24 * 60 * 60 * 1000,
        );
    }
    loadCalendar();
}

// Go to today
function goToToday() {
    currentDate.value = new Date();
    loadCalendar();
}

// Load calendar with filters
function loadCalendar() {
    let startDate, endDate;
    if (currentView.value === "month") {
        const year = currentDate.value.getFullYear();
        const month = currentDate.value.getMonth();
        startDate = new Date(year, month, 1).toISOString().split("T")[0];
        endDate = new Date(year, month + 1, 0).toISOString().split("T")[0];
    } else if (currentView.value === "week") {
        const weekStart = new Date(currentDate.value);
        weekStart.setDate(
            currentDate.value.getDate() - currentDate.value.getDay(),
        );
        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekStart.getDate() + 6);
        startDate = weekStart.toISOString().split("T")[0];
        endDate = weekEnd.toISOString().split("T")[0];
    } else {
        const day = currentDate.value.toISOString().split("T")[0];
        startDate = day;
        endDate = day;
    }

    router.get(
        route("schedules.calendar"),
        {
            start_date: startDate,
            end_date: endDate,
            view: currentView.value,
            program_id: filterForm.program_id,
            status: filterForm.status,
        },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
}

// Apply filters
function applyFilters() {
    loadCalendar();
}

// Change view
function changeView(view) {
    currentView.value = view;
    loadCalendar();
}

// Open schedule details
function openSchedule(schedule) {
    selectedSchedule.value = schedule;
    showScheduleDialog.value = true;
}

// Month view computed
const monthDays = computed(() => getDaysInMonth(currentDate.value));

// Week view computed
const weekDays = computed(() => getWeekDates(currentDate.value));

// Day view computed
const daySchedules = computed(() => getSchedulesForDate(currentDate.value));

// Month title
const monthTitle = computed(() => {
    return currentDate.value.toLocaleDateString("en-US", {
        month: "long",
        year: "numeric",
    });
});

// Week title
const weekTitle = computed(() => {
    const weekStart = weekDays.value[0];
    const weekEnd = weekDays.value[6];
    return `${formatDate(weekStart)} - ${formatDate(weekEnd)}`;
});

// Day title
const dayTitle = computed(() => {
    return formatDate(currentDate.value);
});
</script>

<template>
    <AppLayout title="Schedule Calendar">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Schedule Calendar
                </h2>
                <Link :href="route('schedules.index')">
                    <Button variant="outline">
                        <Icon icon="lucide:list" class="h-4 w-4 mr-2" />
                        List View
                    </Button>
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Filters and View Toggle -->
            <div
                class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
            >
                <div class="flex flex-col gap-4 md:flex-row md:items-center">
                    <Tabs
                        :model-value="currentView"
                        @update:model-value="changeView"
                        class="w-full md:w-auto"
                    >
                        <TabsList>
                            <TabsTrigger value="month"> Month </TabsTrigger>
                            <TabsTrigger value="week"> Week </TabsTrigger>
                            <TabsTrigger value="day"> Day </TabsTrigger>
                        </TabsList>
                    </Tabs>

                    <div class="flex items-center gap-2">
                        <Select
                            v-model="filterForm.program_id"
                            placeholder="All Programs"
                        >
                            <SelectTrigger class="w-[180px]">
                                <SelectValue placeholder="Program" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">
                                    All Programs
                                </SelectItem>
                                <SelectItem
                                    v-for="program in programs"
                                    :key="program.id"
                                    :value="program.id.toString()"
                                >
                                    {{ program.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <Select
                            v-model="filterForm.status"
                            placeholder="All Statuses"
                        >
                            <SelectTrigger class="w-[180px]">
                                <SelectValue placeholder="Status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">
                                    All Statuses
                                </SelectItem>
                                <SelectItem value="scheduled">
                                    Scheduled
                                </SelectItem>
                                <SelectItem value="on-air"> On Air </SelectItem>
                                <SelectItem value="completed">
                                    Completed
                                </SelectItem>
                                <SelectItem value="cancelled">
                                    Cancelled
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <Button variant="outline" @click="applyFilters">
                            <Icon icon="lucide:filter" class="h-4 w-4" />
                            Filter
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Calendar Navigation -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <Button
                        variant="outline"
                        size="icon"
                        @click="previousPeriod"
                    >
                        <Icon icon="lucide:chevron-left" class="h-4 w-4" />
                    </Button>
                    <Button variant="outline" @click="goToToday">
                        Today
                    </Button>
                    <Button variant="outline" size="icon" @click="nextPeriod">
                        <Icon icon="lucide:chevron-right" class="h-4 w-4" />
                    </Button>
                </div>
                <h3 class="text-lg font-semibold">
                    <span v-if="currentView === 'month'">{{ monthTitle }}</span>
                    <span v-else-if="currentView === 'week'">{{
                        weekTitle
                    }}</span>
                    <span v-else>{{ dayTitle }}</span>
                </h3>
            </div>

            <!-- Month View -->
            <div v-if="currentView === 'month'" class="rounded-md border">
                <div class="grid grid-cols-7 gap-px bg-border">
                    <!-- Day Headers -->
                    <div
                        v-for="day in [
                            'Sun',
                            'Mon',
                            'Tue',
                            'Wed',
                            'Thu',
                            'Fri',
                            'Sat',
                        ]"
                        :key="day"
                        class="bg-background p-2 text-center text-sm font-medium"
                    >
                        {{ day }}
                    </div>

                    <!-- Calendar Days -->
                    <div
                        v-for="(day, index) in monthDays"
                        :key="index"
                        class="min-h-[100px] bg-background p-2"
                        :class="{
                            'bg-muted/50': !day,
                        }"
                    >
                        <div v-if="day" class="flex flex-col gap-1">
                            <div class="text-sm font-medium">
                                {{ day.getDate() }}
                            </div>
                            <div class="flex flex-col gap-1">
                                <button
                                    v-for="schedule in getSchedulesForDate(
                                        day,
                                    ).slice(0, 3)"
                                    :key="schedule.id"
                                    @click="openSchedule(schedule)"
                                    class="truncate rounded px-1 py-0.5 text-left text-xs hover:bg-accent"
                                    :class="{
                                        'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200':
                                            schedule.status === 'scheduled',
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200':
                                            schedule.status === 'on-air',
                                        'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200':
                                            schedule.status === 'completed',
                                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200':
                                            schedule.status === 'cancelled',
                                    }"
                                >
                                    {{ formatTime(schedule.start_time) }} -
                                    {{ schedule.program.name }}
                                </button>
                                <div
                                    v-if="getSchedulesForDate(day).length > 3"
                                    class="text-xs text-muted-foreground"
                                >
                                    +{{ getSchedulesForDate(day).length - 3 }}
                                    more
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Week View -->
            <div v-if="currentView === 'week'" class="rounded-md border">
                <div class="grid grid-cols-7 gap-px bg-border">
                    <!-- Day Headers -->
                    <div
                        v-for="day in weekDays"
                        :key="day.toISOString()"
                        class="bg-background p-2 text-center"
                    >
                        <div class="text-sm font-medium">
                            {{
                                day.toLocaleDateString("en-US", {
                                    weekday: "short",
                                })
                            }}
                        </div>
                        <div class="text-xs text-muted-foreground">
                            {{ day.getDate() }}
                        </div>
                    </div>

                    <!-- Day Columns -->
                    <div
                        v-for="day in weekDays"
                        :key="`col-${day.toISOString()}`"
                        class="min-h-[400px] bg-background p-2"
                    >
                        <div class="flex flex-col gap-1">
                            <button
                                v-for="schedule in getSchedulesForDate(day)"
                                :key="schedule.id"
                                @click="openSchedule(schedule)"
                                class="rounded px-2 py-1 text-left text-sm hover:bg-accent"
                                :class="{
                                    'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200':
                                        schedule.status === 'scheduled',
                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200':
                                        schedule.status === 'on-air',
                                    'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200':
                                        schedule.status === 'completed',
                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200':
                                        schedule.status === 'cancelled',
                                }"
                            >
                                <div class="font-medium">
                                    {{ formatTime(schedule.start_time) }} -
                                    {{ formatTime(schedule.end_time) }}
                                </div>
                                <div class="text-xs">
                                    {{ schedule.program.name }}
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Day View -->
            <div v-if="currentView === 'day'" class="rounded-md border">
                <div class="p-4">
                    <div class="space-y-2">
                        <div
                            v-for="schedule in daySchedules"
                            :key="schedule.id"
                            @click="openSchedule(schedule)"
                            class="cursor-pointer rounded-lg border p-4 hover:bg-accent"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-semibold">
                                            {{ schedule.program.name }}
                                        </h4>
                                        <Badge
                                            :variant="
                                                statusColors[schedule.status]
                                            "
                                        >
                                            {{ schedule.status }}
                                        </Badge>
                                        <Badge
                                            v-if="schedule.is_recurring"
                                            variant="secondary"
                                        >
                                            {{ schedule.recurrence_pattern }}
                                        </Badge>
                                    </div>
                                    <div
                                        class="mt-2 text-sm text-muted-foreground"
                                    >
                                        <div>
                                            {{
                                                formatTime(schedule.start_time)
                                            }}
                                            -
                                            {{ formatTime(schedule.end_time) }}
                                        </div>
                                        <div v-if="schedule.timezone">
                                            Timezone: {{ schedule.timezone }}
                                        </div>
                                        <div
                                            v-if="schedule.days_of_week?.length"
                                            class="mt-1"
                                        >
                                            Days:
                                            {{
                                                schedule.days_of_week.join(", ")
                                            }}
                                        </div>
                                    </div>
                                </div>
                                <Link
                                    :href="route('schedules.show', schedule.id)"
                                    @click.stop
                                >
                                    <Button variant="ghost" size="icon">
                                        <Icon
                                            icon="lucide:arrow-right"
                                            class="h-4 w-4"
                                        />
                                    </Button>
                                </Link>
                            </div>
                        </div>
                        <div
                            v-if="daySchedules.length === 0"
                            class="py-8 text-center text-muted-foreground"
                        >
                            No schedules for this day
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule Details Dialog -->
        <Dialog v-model:open="showScheduleDialog">
            <DialogContent v-if="selectedSchedule">
                <DialogHeader>
                    <DialogTitle>
                        {{ selectedSchedule.program.name }}
                    </DialogTitle>
                    <DialogDescription> Schedule Details </DialogDescription>
                </DialogHeader>
                <div class="space-y-4">
                    <div>
                        <div class="text-sm font-medium">Status</div>
                        <Badge :variant="statusColors[selectedSchedule.status]">
                            {{ selectedSchedule.status }}
                        </Badge>
                    </div>
                    <div>
                        <div class="text-sm font-medium">Start Time</div>
                        <div class="text-sm text-muted-foreground">
                            {{ formatDate(selectedSchedule.start_time) }} at
                            {{ formatTime(selectedSchedule.start_time) }}
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-medium">End Time</div>
                        <div class="text-sm text-muted-foreground">
                            {{ formatDate(selectedSchedule.end_time) }} at
                            {{ formatTime(selectedSchedule.end_time) }}
                        </div>
                    </div>
                    <div v-if="selectedSchedule.timezone">
                        <div class="text-sm font-medium">Timezone</div>
                        <div class="text-sm text-muted-foreground">
                            {{ selectedSchedule.timezone }}
                        </div>
                    </div>
                    <div v-if="selectedSchedule.is_recurring">
                        <div class="text-sm font-medium">Recurring</div>
                        <div class="text-sm text-muted-foreground">
                            Pattern: {{ selectedSchedule.recurrence_pattern }}
                            <span v-if="selectedSchedule.days_of_week?.length">
                                ({{ selectedSchedule.days_of_week.join(", ") }})
                            </span>
                            <span v-if="selectedSchedule.recurring_end_date">
                                <br />Until:
                                {{
                                    formatDate(
                                        selectedSchedule.recurring_end_date,
                                    )
                                }}
                            </span>
                        </div>
                    </div>
                    <div v-if="selectedSchedule.notes">
                        <div class="text-sm font-medium">Notes</div>
                        <div class="text-sm text-muted-foreground">
                            {{ selectedSchedule.notes }}
                        </div>
                    </div>
                    <div class="flex gap-2 pt-4">
                        <Link
                            :href="route('schedules.show', selectedSchedule.id)"
                            class="flex-1"
                        >
                            <Button class="w-full"> View Details </Button>
                        </Link>
                        <Link
                            :href="route('schedules.edit', selectedSchedule.id)"
                            class="flex-1"
                        >
                            <Button variant="outline" class="w-full">
                                Edit
                            </Button>
                        </Link>
                    </div>
                </div>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>

<script>
const statusColors = {
    scheduled: "default",
    "on-air": "default",
    completed: "secondary",
    cancelled: "destructive",
};
</script>
