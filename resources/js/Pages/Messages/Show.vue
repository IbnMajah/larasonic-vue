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
import { Textarea } from "@/Components/ui/textarea";
import { Label } from "@/Components/ui/label";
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
    message: Object,
    users: {
        type: Array,
        default: () => [],
    },
});

const statusForm = useForm({
    status: props.message.status,
});

const assignForm = useForm({
    assigned_to: props.message.assigned_to?.toString() || "",
});

const replyForm = useForm({
    content: "",
});

function updateStatus() {
    statusForm.post(route("messages.update-status", props.message.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.reload();
        },
    });
}

function assignMessage() {
    assignForm.post(route("messages.assign", props.message.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.reload();
        },
    });
}

function submitReply() {
    replyForm.post(route("messages.reply", props.message.id), {
        preserveScroll: true,
        onSuccess: () => {
            replyForm.content = "";
            router.reload();
        },
    });
}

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
    <AppLayout title="Message Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Message Details
                </h2>
                <Button variant="outline" as-child>
                    <Link :href="route('messages.index')">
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
                            <CardTitle>
                                {{ message.subject || "No Subject" }}
                            </CardTitle>
                            <CardDescription>
                                {{ typeLabels[message.type] }} Message
                            </CardDescription>
                        </div>
                        <div class="flex gap-2">
                            <Badge :variant="statusColors[message.status]">
                                {{ message.status }}
                            </Badge>
                            <Badge :variant="priorityColors[message.priority]">
                                {{ message.priority }}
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
                                    {{ message.program?.name || "N/A" }}
                                </Badge>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Assigned To
                            </label>
                            <p class="mt-1">
                                <span v-if="message.assigned_user">
                                    {{ message.assigned_user.name }}
                                </span>
                                <span v-else class="text-muted-foreground">
                                    Unassigned
                                </span>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Sender Name
                            </label>
                            <p class="mt-1">
                                {{ message.sender_name || "Anonymous" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Sender Email
                            </label>
                            <p class="mt-1">
                                {{ message.sender_email || "N/A" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Sender Phone
                            </label>
                            <p class="mt-1">
                                {{ message.sender_phone || "N/A" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Received At
                            </label>
                            <p class="mt-1">
                                {{
                                    new Date(
                                        message.created_at,
                                    ).toLocaleString()
                                }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            class="text-sm font-medium text-muted-foreground"
                        >
                            Message Content
                        </label>
                        <p class="mt-1 whitespace-pre-wrap">
                            {{ message.content }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 border-t space-y-4">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <Label for="status">Update Status</Label>
                                <div class="flex gap-2 mt-2">
                                    <Select v-model="statusForm.status">
                                        <SelectTrigger>
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="new">
                                                New
                                            </SelectItem>
                                            <SelectItem value="read">
                                                Read
                                            </SelectItem>
                                            <SelectItem value="replied">
                                                Replied
                                            </SelectItem>
                                            <SelectItem value="archived">
                                                Archived
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <Button
                                        @click="updateStatus"
                                        :disabled="statusForm.processing"
                                    >
                                        <Icon
                                            v-if="statusForm.processing"
                                            icon="lucide:loader-2"
                                            class="h-4 w-4 mr-2 animate-spin"
                                        />
                                        Update
                                    </Button>
                                </div>
                            </div>

                            <div>
                                <Label for="assigned_to">Assign To</Label>
                                <div class="flex gap-2 mt-2">
                                    <Select v-model="assignForm.assigned_to">
                                        <SelectTrigger>
                                            <SelectValue
                                                placeholder="Select user"
                                            />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="">
                                                Unassigned
                                            </SelectItem>
                                            <SelectItem
                                                v-for="user in users"
                                                :key="user.id"
                                                :value="user.id.toString()"
                                            >
                                                {{ user.name }}
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    <Button
                                        @click="assignMessage"
                                        :disabled="assignForm.processing"
                                    >
                                        <Icon
                                            v-if="assignForm.processing"
                                            icon="lucide:loader-2"
                                            class="h-4 w-4 mr-2 animate-spin"
                                        />
                                        Assign
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Replies Section -->
            <Card>
                <CardHeader>
                    <CardTitle>Replies</CardTitle>
                    <CardDescription>
                        {{ message.replies?.length || 0 }} reply(s)
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <!-- Reply Form -->
                    <div class="border rounded-lg p-4">
                        <Label for="reply">Add Reply</Label>
                        <Textarea
                            id="reply"
                            v-model="replyForm.content"
                            rows="4"
                            placeholder="Type your reply here..."
                            class="mt-2"
                        />
                        <InputError :message="replyForm.errors.content" />
                        <Button
                            @click="submitReply"
                            :disabled="replyForm.processing"
                            class="mt-2"
                        >
                            <Icon
                                v-if="replyForm.processing"
                                icon="lucide:loader-2"
                                class="h-4 w-4 mr-2 animate-spin"
                            />
                            Send Reply
                        </Button>
                    </div>

                    <!-- Replies List -->
                    <div
                        v-if="message.replies && message.replies.length > 0"
                        class="space-y-4"
                    >
                        <div
                            v-for="reply in message.replies"
                            :key="reply.id"
                            class="border rounded-lg p-4"
                        >
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="font-medium">
                                        {{ reply.replier?.name || "Unknown" }}
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        {{
                                            new Date(
                                                reply.created_at,
                                            ).toLocaleString()
                                        }}
                                    </p>
                                </div>
                            </div>
                            <p class="whitespace-pre-wrap">
                                {{ reply.content }}
                            </p>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-muted-foreground">
                        No replies yet
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
