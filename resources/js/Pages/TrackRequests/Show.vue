<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref, computed, onMounted, onUnmounted } from "vue";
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

const route = inject("route");

const props = defineProps({
    trackRequest: Object,
    isExpired: Boolean,
});

const approveForm = useForm({});
const rejectForm = useForm({});
const markPlayedForm = useForm({});

const remainingTime = ref("");
const timeInterval = ref(null);

function updateRemainingTime() {
    const requested = new Date(props.trackRequest.requested_at);
    const expiresAt = new Date(requested.getTime() + 2 * 60 * 60 * 1000); // 2 hours
    const now = new Date();
    const remaining = expiresAt - now;

    if (remaining <= 0) {
        remainingTime.value = "Expired";
        return;
    }

    const hours = Math.floor(remaining / (1000 * 60 * 60));
    const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((remaining % (1000 * 60)) / 1000);

    if (hours > 0) {
        remainingTime.value = `${hours}h ${minutes}m ${seconds}s`;
    } else if (minutes > 0) {
        remainingTime.value = `${minutes}m ${seconds}s`;
    } else {
        remainingTime.value = `${seconds}s`;
    }
}

function approveRequest() {
    approveForm.post(route("track-requests.approve", props.trackRequest.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.reload();
        },
    });
}

function rejectRequest() {
    rejectForm.post(route("track-requests.reject", props.trackRequest.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.reload();
        },
    });
}

function markAsPlayed() {
    markPlayedForm.post(
        route("track-requests.mark-as-played", props.trackRequest.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                router.reload();
            },
        },
    );
}

onMounted(() => {
    updateRemainingTime();
    // Update every second
    timeInterval.value = setInterval(updateRemainingTime, 1000);
});

onUnmounted(() => {
    if (timeInterval.value) {
        clearInterval(timeInterval.value);
    }
});

const statusColors = {
    pending: "secondary",
    approved: "default",
    rejected: "destructive",
    played: "outline",
};

const priorityColors = {
    low: "secondary",
    medium: "default",
    high: "destructive",
};
</script>

<template>
    <AppLayout title="Track Request Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Track Request Details
                </h2>
                <Button variant="outline" as-child>
                    <Link :href="route('track-requests.index')">
                        <Icon icon="lucide:arrow-left" class="h-4 w-4 mr-2" />
                        Back
                    </Link>
                </Button>
            </div>
        </template>

        <div class="space-y-6">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{
                                trackRequest.track_title
                            }}</CardTitle>
                            <CardDescription
                                >by {{ trackRequest.artist }}</CardDescription
                            >
                        </div>
                        <div class="flex gap-2">
                            <Badge :variant="statusColors[trackRequest.status]">
                                {{ trackRequest.status }}
                            </Badge>
                            <Badge
                                :variant="priorityColors[trackRequest.priority]"
                            >
                                {{ trackRequest.priority }}
                            </Badge>
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Program
                            </label>
                            <p class="mt-1">
                                <Badge variant="outline">
                                    {{ trackRequest.program?.name || "N/A" }}
                                </Badge>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Time Remaining
                            </label>
                            <p class="mt-1">
                                <Badge
                                    :variant="
                                        isExpired || remainingTime === 'Expired'
                                            ? 'destructive'
                                            : 'outline'
                                    "
                                >
                                    {{ remainingTime }}
                                </Badge>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Requester Name
                            </label>
                            <p class="mt-1">
                                {{ trackRequest.requester_name || "Anonymous" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Requester Email
                            </label>
                            <p class="mt-1">
                                {{ trackRequest.requester_email || "N/A" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Device ID
                            </label>
                            <p class="mt-1 font-mono text-sm">
                                {{ trackRequest.device_id }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Requested At
                            </label>
                            <p class="mt-1">
                                {{
                                    new Date(
                                        trackRequest.requested_at,
                                    ).toLocaleString()
                                }}
                            </p>
                        </div>

                        <div v-if="trackRequest.approved_by">
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Approved By
                            </label>
                            <p class="mt-1">
                                {{ trackRequest.approver?.name || "N/A" }}
                            </p>
                            <p
                                v-if="trackRequest.approved_at"
                                class="text-sm text-muted-foreground"
                            >
                                {{
                                    new Date(
                                        trackRequest.approved_at,
                                    ).toLocaleString()
                                }}
                            </p>
                        </div>

                        <div v-if="trackRequest.played_at">
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Played At
                            </label>
                            <p class="mt-1">
                                {{
                                    new Date(
                                        trackRequest.played_at,
                                    ).toLocaleString()
                                }}
                            </p>
                        </div>
                    </div>

                    <div v-if="trackRequest.notes">
                        <label
                            class="text-sm font-medium text-muted-foreground"
                        >
                            Notes
                        </label>
                        <p class="mt-1">{{ trackRequest.notes }}</p>
                    </div>

                    <!-- Actions -->
                    <div
                        v-if="!isExpired && trackRequest.status === 'pending'"
                        class="flex gap-2 pt-4 border-t"
                    >
                        <Button
                            @click="approveRequest"
                            :disabled="approveForm.processing"
                        >
                            <Icon
                                v-if="approveForm.processing"
                                icon="lucide:loader-2"
                                class="h-4 w-4 mr-2 animate-spin"
                            />
                            Approve
                        </Button>
                        <Button
                            variant="destructive"
                            @click="rejectRequest"
                            :disabled="rejectForm.processing"
                        >
                            <Icon
                                v-if="rejectForm.processing"
                                icon="lucide:loader-2"
                                class="h-4 w-4 mr-2 animate-spin"
                            />
                            Reject
                        </Button>
                    </div>

                    <div
                        v-if="!isExpired && trackRequest.status === 'approved'"
                        class="flex gap-2 pt-4 border-t"
                    >
                        <Button
                            @click="markAsPlayed"
                            :disabled="markPlayedForm.processing"
                        >
                            <Icon
                                v-if="markPlayedForm.processing"
                                icon="lucide:loader-2"
                                class="h-4 w-4 mr-2 animate-spin"
                            />
                            Mark as Played
                        </Button>
                    </div>

                    <div v-if="isExpired" class="pt-4 border-t">
                        <Badge variant="destructive" class="text-sm">
                            This track request has expired (older than 2 hours)
                        </Badge>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
