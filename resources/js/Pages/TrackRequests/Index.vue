<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref, onMounted, onUnmounted, computed } from "vue";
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
import axios from "axios";

const props = defineProps({
    trackRequests: Object,
    filters: Object,
    programs: {
        type: Array,
        default: () => [],
    },
});

const route = inject("route");

const searchForm = useForm({
    search: props.filters?.search || "",
    program_id: props.filters?.program_id || "all",
    status: props.filters?.status || "all",
    priority: props.filters?.priority || "all",
});

const approveForm = useForm({});
const rejectForm = useForm({});
const markPlayedForm = useForm({});

// Real-time polling
const trackRequestsList = ref([...props.trackRequests.data]);
const lastId = ref(
    props.trackRequests.data.length > 0
        ? Math.max(...props.trackRequests.data.map((tr) => tr.id))
        : 0,
);
const pollingInterval = ref(null);
const isPolling = ref(true);

// Computed for expiration status
function getRemainingTime(requestedAt) {
    const requested = new Date(requestedAt);
    const expiresAt = new Date(requested.getTime() + 2 * 60 * 60 * 1000); // 2 hours
    const now = new Date();
    const remaining = expiresAt - now;

    if (remaining <= 0) return { expired: true, text: "Expired" };

    const hours = Math.floor(remaining / (1000 * 60 * 60));
    const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));

    if (hours > 0) {
        return { expired: false, text: `${hours}h ${minutes}m` };
    }
    return { expired: false, text: `${minutes}m` };
}

function pollForNewRequests() {
    if (!isPolling.value) return;

    axios
        .get(route("track-requests.latest"), {
            params: {
                last_id: lastId.value,
                program_id:
                    searchForm.program_id !== "all"
                        ? searchForm.program_id
                        : null,
                status: searchForm.status !== "all" ? searchForm.status : null,
                priority:
                    searchForm.priority !== "all" ? searchForm.priority : null,
            },
        })
        .then((response) => {
            const newRequests = response.data.trackRequests;
            if (newRequests && newRequests.length > 0) {
                // Add new requests to the beginning of the list
                trackRequestsList.value = [
                    ...newRequests,
                    ...trackRequestsList.value,
                ];
                // Update last ID
                lastId.value = response.data.last_id;
            }
        })
        .catch((error) => {
            console.error("Error polling for new requests:", error);
        });
}

function applyFilters() {
    // Reset last ID when filters change
    lastId.value = 0;
    searchForm.get(route("track-requests.index"), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: (page) => {
            trackRequestsList.value = [...page.props.trackRequests.data];
            if (page.props.trackRequests.data.length > 0) {
                lastId.value = Math.max(
                    ...page.props.trackRequests.data.map((tr) => tr.id),
                );
            }
        },
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.program_id = "all";
    searchForm.status = "all";
    searchForm.priority = "all";
    lastId.value = 0;
    searchForm.get(route("track-requests.index"), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: (page) => {
            trackRequestsList.value = [...page.props.trackRequests.data];
            if (page.props.trackRequests.data.length > 0) {
                lastId.value = Math.max(
                    ...page.props.trackRequests.data.map((tr) => tr.id),
                );
            }
        },
    });
}

function approveRequest(trackRequest) {
    approveForm.post(route("track-requests.approve", trackRequest.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Update the request in the list
            const index = trackRequestsList.value.findIndex(
                (tr) => tr.id === trackRequest.id,
            );
            if (index !== -1) {
                trackRequestsList.value[index].status = "approved";
            }
        },
    });
}

function rejectRequest(trackRequest) {
    rejectForm.post(route("track-requests.reject", trackRequest.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Update the request in the list
            const index = trackRequestsList.value.findIndex(
                (tr) => tr.id === trackRequest.id,
            );
            if (index !== -1) {
                trackRequestsList.value[index].status = "rejected";
            }
        },
    });
}

function markAsPlayed(trackRequest) {
    markPlayedForm.post(
        route("track-requests.mark-as-played", trackRequest.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                // Update the request in the list
                const index = trackRequestsList.value.findIndex(
                    (tr) => tr.id === trackRequest.id,
                );
                if (index !== -1) {
                    trackRequestsList.value[index].status = "played";
                }
            },
        },
    );
}

// Start polling when component mounts
onMounted(() => {
    // Poll every 3 seconds
    pollingInterval.value = setInterval(pollForNewRequests, 3000);
    // Also poll immediately
    pollForNewRequests();
});

// Stop polling when component unmounts
onUnmounted(() => {
    if (pollingInterval.value) {
        clearInterval(pollingInterval.value);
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
    <AppLayout title="Track Requests">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-semibold leading-tight">
                        Track Requests
                    </h2>
                    <Badge
                        v-if="isPolling"
                        variant="outline"
                        class="flex items-center gap-1"
                    >
                        <span
                            class="h-2 w-2 rounded-full bg-green-500 animate-pulse"
                        />
                        Live
                    </Badge>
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
                        placeholder="Search track requests..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select
                    v-if="programs && programs.length > 0"
                    v-model="searchForm.program_id"
                    placeholder="All Programs"
                >
                    <SelectTrigger class="w-[180px]">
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
                        <SelectItem value="pending"> Pending </SelectItem>
                        <SelectItem value="approved"> Approved </SelectItem>
                        <SelectItem value="rejected"> Rejected </SelectItem>
                        <SelectItem value="played"> Played </SelectItem>
                    </SelectContent>
                </Select>
                <Select
                    v-model="searchForm.priority"
                    placeholder="All Priorities"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Priority" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Priorities </SelectItem>
                        <SelectItem value="low"> Low </SelectItem>
                        <SelectItem value="medium"> Medium </SelectItem>
                        <SelectItem value="high"> High </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Track Requests Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Track Requests</h3>
                    <div
                        class="flex items-center gap-2 text-sm text-muted-foreground"
                    >
                        <span
                            class="h-2 w-2 rounded-full bg-green-500 animate-pulse"
                        />
                        Auto-refreshing every 3 seconds
                    </div>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Track</TableHead>
                            <TableHead>Artist</TableHead>
                            <TableHead>Program</TableHead>
                            <TableHead>Requester</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Priority</TableHead>
                            <TableHead>Time Remaining</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="trackRequestsList.length === 0"
                            :colspan="8"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:music"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No track requests found
                                </p>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="request in trackRequestsList"
                            :key="request.id"
                            :class="{
                                'opacity-50': getRemainingTime(
                                    request.requested_at,
                                ).expired,
                            }"
                        >
                            <TableCell>
                                <Link
                                    :href="
                                        route('track-requests.show', request.id)
                                    "
                                    class="font-medium hover:underline"
                                >
                                    {{ request.track_title }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ request.artist }}</TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ request.program?.name || "N/A" }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">
                                    <div v-if="request.requester_name">
                                        {{ request.requester_name }}
                                    </div>
                                    <div
                                        v-if="request.requester_email"
                                        class="text-muted-foreground"
                                    >
                                        {{ request.requester_email }}
                                    </div>
                                    <span v-else class="text-muted-foreground">
                                        Anonymous
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[request.status]">
                                    {{ request.status }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="priorityColors[request.priority]"
                                >
                                    {{ request.priority }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        getRemainingTime(request.requested_at)
                                            .expired
                                            ? 'destructive'
                                            : 'outline'
                                    "
                                >
                                    {{
                                        getRemainingTime(request.requested_at)
                                            .text
                                    }}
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
                                                        'track-requests.show',
                                                        request.id,
                                                    )
                                                "
                                            >
                                                View
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="request.status === 'pending'"
                                            @click="approveRequest(request)"
                                        >
                                            Approve
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="request.status === 'pending'"
                                            @click="rejectRequest(request)"
                                            class="text-destructive"
                                        >
                                            Reject
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="request.status === 'approved'"
                                            @click="markAsPlayed(request)"
                                        >
                                            Mark as Played
                                        </DropdownMenuItem>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
    </AppLayout>
</template>
