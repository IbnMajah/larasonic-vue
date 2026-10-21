<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref, onMounted, onUnmounted } from "vue";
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
    messages: Object,
    filters: Object,
    programs: {
        type: Array,
        default: () => [],
    },
    users: {
        type: Array,
        default: () => [],
    },
});

const route = inject("route");

const searchForm = useForm({
    search: props.filters?.search || "",
    program_id: props.filters?.program_id || "all",
    status: props.filters?.status || "all",
    type: props.filters?.type || "all",
    priority: props.filters?.priority || "all",
    assigned_to: props.filters?.assigned_to || "all",
});

// Real-time polling
const messagesList = ref([...props.messages.data]);
const lastId = ref(
    props.messages.data.length > 0
        ? Math.max(...props.messages.data.map((m) => m.id))
        : 0,
);
const pollingInterval = ref(null);
const isPolling = ref(true);

function pollForNewMessages() {
    if (!isPolling.value) return;

    axios
        .get(route("messages.latest"), {
            params: {
                last_id: lastId.value,
                program_id:
                    searchForm.program_id !== "all"
                        ? searchForm.program_id
                        : null,
                status: searchForm.status !== "all" ? searchForm.status : null,
                type: searchForm.type !== "all" ? searchForm.type : null,
                priority:
                    searchForm.priority !== "all" ? searchForm.priority : null,
                assigned_to:
                    searchForm.assigned_to !== "all"
                        ? searchForm.assigned_to
                        : null,
            },
        })
        .then((response) => {
            const newMessages = response.data.messages;
            if (newMessages && newMessages.length > 0) {
                // Add new messages to the beginning of the list
                messagesList.value = [...newMessages, ...messagesList.value];
                // Update last ID
                lastId.value = response.data.last_id;
            }
        })
        .catch((error) => {
            console.error("Error polling for new messages:", error);
        });
}

function applyFilters() {
    // Reset last ID when filters change
    lastId.value = 0;
    searchForm.get(route("messages.index"), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: (page) => {
            messagesList.value = [...page.props.messages.data];
            if (page.props.messages.data.length > 0) {
                lastId.value = Math.max(
                    ...page.props.messages.data.map((m) => m.id),
                );
            }
        },
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.program_id = "all";
    searchForm.status = "all";
    searchForm.type = "all";
    searchForm.priority = "all";
    searchForm.assigned_to = "all";
    lastId.value = 0;
    searchForm.get(route("messages.index"), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: (page) => {
            messagesList.value = [...page.props.messages.data];
            if (page.props.messages.data.length > 0) {
                lastId.value = Math.max(
                    ...page.props.messages.data.map((m) => m.id),
                );
            }
        },
    });
}

// Start polling when component mounts
onMounted(() => {
    // Poll every 3 seconds
    pollingInterval.value = setInterval(pollForNewMessages, 3000);
    // Also poll immediately
    pollForNewMessages();
});

// Stop polling when component unmounts
onUnmounted(() => {
    if (pollingInterval.value) {
        clearInterval(pollingInterval.value);
    }
});

const statusColors = {
    new: "default",
    read: "secondary",
    replied: "outline",
    archived: "secondary",
};

const typeLabels = {
    general: "General",
    request: "Request",
    feedback: "Feedback",
    complaint: "Complaint",
};

const priorityColors = {
    low: "secondary",
    medium: "default",
    high: "outline",
    urgent: "destructive",
};
</script>

<template>
    <AppLayout title="Messages">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-semibold leading-tight">
                        Messages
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
                        placeholder="Search messages..."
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
                        <SelectItem value="new"> New </SelectItem>
                        <SelectItem value="read"> Read </SelectItem>
                        <SelectItem value="replied"> Replied </SelectItem>
                        <SelectItem value="archived"> Archived </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="searchForm.type" placeholder="All Types">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Type" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Types </SelectItem>
                        <SelectItem value="general"> General </SelectItem>
                        <SelectItem value="request"> Request </SelectItem>
                        <SelectItem value="feedback"> Feedback </SelectItem>
                        <SelectItem value="complaint"> Complaint </SelectItem>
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
                        <SelectItem value="urgent"> Urgent </SelectItem>
                    </SelectContent>
                </Select>
                <Select
                    v-model="searchForm.assigned_to"
                    placeholder="All Assignees"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Assignee" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Assignees </SelectItem>
                        <SelectItem value="unassigned"> Unassigned </SelectItem>
                        <SelectItem
                            v-for="user in users"
                            :key="user.id"
                            :value="user.id.toString()"
                        >
                            {{ user.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Messages Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Messages</h3>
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
                            <TableHead>Subject / Content</TableHead>
                            <TableHead>Sender</TableHead>
                            <TableHead>Program</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Priority</TableHead>
                            <TableHead>Assigned To</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="messagesList.length === 0"
                            :colspan="8"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:mail"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No messages found
                                </p>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="message in messagesList"
                            :key="message.id"
                            :class="{
                                'bg-muted/50': message.status === 'new',
                            }"
                        >
                            <TableCell>
                                <div>
                                    <Link
                                        :href="
                                            route('messages.show', message.id)
                                        "
                                        class="font-medium hover:underline"
                                    >
                                        {{ message.subject || "No Subject" }}
                                    </Link>
                                    <p
                                        class="text-sm text-muted-foreground line-clamp-2 mt-1"
                                    >
                                        {{ message.content }}
                                    </p>
                                </div>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">
                                    <div v-if="message.sender_name">
                                        {{ message.sender_name }}
                                    </div>
                                    <div
                                        v-if="message.sender_email"
                                        class="text-muted-foreground"
                                    >
                                        {{ message.sender_email }}
                                    </div>
                                    <span
                                        v-if="!message.sender_name"
                                        class="text-muted-foreground"
                                    >
                                        Anonymous
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ message.program?.name || "N/A" }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ typeLabels[message.type] }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[message.status]">
                                    {{ message.status }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="priorityColors[message.priority]"
                                >
                                    {{ message.priority }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <span
                                    v-if="message.assigned_user"
                                    class="text-sm"
                                >
                                    {{ message.assigned_user.name }}
                                </span>
                                <span
                                    v-else
                                    class="text-sm text-muted-foreground"
                                >
                                    Unassigned
                                </span>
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
                                                        'messages.show',
                                                        message.id,
                                                    )
                                                "
                                            >
                                                View
                                            </Link>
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
                v-if="messages.links && messages.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ messages.from }} to {{ messages.to }} of
                    {{ messages.total }} results
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in messages.links"
                        :key="link.label"
                        variant="outline"
                        size="sm"
                        :disabled="!link.url"
                        @click="
                            link.url &&
                            router.visit(link.url, {
                                preserveState: true,
                            })
                        "
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
