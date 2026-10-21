<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref, watch } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/Components/ui/select";
import InputError from "@/components/InputError.vue";

const route = inject("route");

const props = defineProps({
    schedule: Object,
    programs: Array,
});

// Format datetime for input fields
function formatDateTimeForInput(dateString) {
    if (!dateString) return "";
    const date = new Date(dateString);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    const hours = String(date.getHours()).padStart(2, "0");
    const minutes = String(date.getMinutes()).padStart(2, "0");
    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

const form = useForm({
    program_id: props.schedule.program_id.toString(),
    start_time: formatDateTimeForInput(props.schedule.start_time),
    end_time: formatDateTimeForInput(props.schedule.end_time),
    timezone: props.schedule.timezone,
    is_recurring: props.schedule.is_recurring || false,
    recurrence_pattern: props.schedule.recurrence_pattern || null,
    days_of_week: props.schedule.days_of_week || [],
    recurring_end_date: formatDateTimeForInput(
        props.schedule.recurring_end_date,
    ),
    status: props.schedule.status,
    notes: props.schedule.notes || "",
    _method: "PUT",
});

const daysOfWeek = [
    { value: "monday", label: "Monday" },
    { value: "tuesday", label: "Tuesday" },
    { value: "wednesday", label: "Wednesday" },
    { value: "thursday", label: "Thursday" },
    { value: "friday", label: "Friday" },
    { value: "saturday", label: "Saturday" },
    { value: "sunday", label: "Sunday" },
];

watch(
    () => form.is_recurring,
    (value) => {
        if (!value) {
            form.recurrence_pattern = null;
            form.days_of_week = [];
            form.recurring_end_date = null;
        }
    },
);

watch(
    () => form.recurrence_pattern,
    (value) => {
        if (value !== "weekly") {
            form.days_of_week = [];
        }
    },
);

function submit() {
    // Validate weekly recurring has at least one day
    if (
        form.is_recurring &&
        form.recurrence_pattern === "weekly" &&
        form.days_of_week.length === 0
    ) {
        alert("Please select at least one day for weekly recurring schedules.");
        return;
    }

    form.post(route("schedules.update", props.schedule.id));
}
</script>

<template>
    <AppLayout :title="`Edit Schedule`">
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('schedules.show', schedule.id)">
                    <Button variant="ghost" size="icon">
                        <Icon icon="lucide:arrow-left" class="h-4 w-4" />
                    </Button>
                </Link>
                <h2 class="text-xl font-semibold leading-tight">
                    Edit Schedule
                </h2>
            </div>
        </template>

        <div class="max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-4">
                    <div>
                        <Label for="program_id">Program *</Label>
                        <Select v-model="form.program_id" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Select a program" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="program in programs"
                                    :key="program.id"
                                    :value="program.id.toString()"
                                >
                                    {{ program.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.program_id" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="start_time">Start Time *</Label>
                            <Input
                                id="start_time"
                                v-model="form.start_time"
                                type="datetime-local"
                                required
                            />
                            <p class="text-sm text-muted-foreground mt-1">
                                <span
                                    v-if="
                                        form.is_recurring &&
                                        form.recurrence_pattern === 'weekly'
                                    "
                                >
                                    First occurrence date and time. This time
                                    will apply to all selected days.
                                </span>
                                <span
                                    v-else-if="
                                        form.is_recurring &&
                                        form.recurrence_pattern === 'daily'
                                    "
                                >
                                    First occurrence date and time. Schedule
                                    will repeat daily at this time.
                                </span>
                                <span v-else>
                                    Schedule start date and time
                                </span>
                            </p>
                            <InputError :message="form.errors.start_time" />
                        </div>

                        <div>
                            <Label for="end_time">End Time *</Label>
                            <Input
                                id="end_time"
                                v-model="form.end_time"
                                type="datetime-local"
                                required
                            />
                            <p class="text-sm text-muted-foreground mt-1">
                                <span
                                    v-if="
                                        form.is_recurring &&
                                        form.recurrence_pattern === 'weekly'
                                    "
                                >
                                    First occurrence end date and time. This
                                    time will apply to all selected days.
                                </span>
                                <span
                                    v-else-if="
                                        form.is_recurring &&
                                        form.recurrence_pattern === 'daily'
                                    "
                                >
                                    First occurrence end date and time. Schedule
                                    will repeat daily at this time.
                                </span>
                                <span v-else> Schedule end date and time </span>
                            </p>
                            <InputError :message="form.errors.end_time" />
                        </div>
                    </div>

                    <div>
                        <Label for="timezone">Timezone *</Label>
                        <Input
                            id="timezone"
                            v-model="form.timezone"
                            type="text"
                            required
                            placeholder="UTC"
                        />
                        <InputError :message="form.errors.timezone" />
                    </div>

                    <div>
                        <div class="flex items-center space-x-2">
                            <input
                                id="is_recurring"
                                type="checkbox"
                                v-model="form.is_recurring"
                                class="rounded border-gray-300 text-primary focus:ring-primary"
                            />
                            <Label
                                for="is_recurring"
                                class="font-normal cursor-pointer"
                            >
                                This is a recurring schedule
                            </Label>
                        </div>
                        <InputError :message="form.errors.is_recurring" />
                    </div>

                    <div
                        v-if="form.is_recurring"
                        class="space-y-4 border rounded-lg p-4"
                    >
                        <div>
                            <Label for="recurrence_pattern"
                                >Recurrence Pattern *</Label
                            >
                            <Select v-model="form.recurrence_pattern" required>
                                <SelectTrigger>
                                    <SelectValue placeholder="Select pattern" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="daily">
                                        Daily
                                    </SelectItem>
                                    <SelectItem value="weekly">
                                        Weekly
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError
                                :message="form.errors.recurrence_pattern"
                            />
                        </div>

                        <div v-if="form.recurrence_pattern === 'weekly'">
                            <Label>Days of Week *</Label>
                            <p class="text-sm text-muted-foreground mb-2">
                                Select the days when this program should air.
                                The start and end times above will apply to all
                                selected days.
                            </p>
                            <div class="mt-2 space-y-2">
                                <div
                                    v-for="day in daysOfWeek"
                                    :key="day.value"
                                    class="flex items-center space-x-2"
                                >
                                    <input
                                        type="checkbox"
                                        :id="`day-${day.value}`"
                                        :value="day.value"
                                        v-model="form.days_of_week"
                                        class="rounded border-gray-300 text-primary focus:ring-primary"
                                    />
                                    <Label
                                        :for="`day-${day.value}`"
                                        class="font-normal cursor-pointer"
                                    >
                                        {{ day.label }}
                                    </Label>
                                </div>
                            </div>
                            <p
                                v-if="form.days_of_week.length === 0"
                                class="text-sm text-destructive mt-2"
                            >
                                Please select at least one day
                            </p>
                            <InputError :message="form.errors.days_of_week" />
                        </div>

                        <div>
                            <Label for="recurring_end_date"
                                >Recurring End Date</Label
                            >
                            <Input
                                id="recurring_end_date"
                                v-model="form.recurring_end_date"
                                type="datetime-local"
                            />
                            <p class="text-sm text-muted-foreground mt-1">
                                Leave empty for indefinite recurrence
                            </p>
                            <InputError
                                :message="form.errors.recurring_end_date"
                            />
                        </div>
                    </div>

                    <div>
                        <Label for="status">Status *</Label>
                        <Select v-model="form.status" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Select status" />
                            </SelectTrigger>
                            <SelectContent>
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
                        <InputError :message="form.errors.status" />
                    </div>

                    <div>
                        <Label for="notes">Notes</Label>
                        <Textarea
                            id="notes"
                            v-model="form.notes"
                            rows="3"
                            placeholder="Additional notes about this schedule"
                        />
                        <InputError :message="form.errors.notes" />
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>Update Schedule</span>
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        :href="route('schedules.show', schedule.id)"
                        as="a"
                    >
                        Cancel
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
