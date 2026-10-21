<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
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
    advertisement: Object,
    programs: Array,
});

const form = useForm({
    title: props.advertisement.title || "",
    description: props.advertisement.description || "",
    type: props.advertisement.type || "banner",
    media_files: [],
    target_url: props.advertisement.target_url || "",
    status: props.advertisement.status || "draft",
    start_date: props.advertisement.start_date
        ? new Date(props.advertisement.start_date).toISOString().slice(0, 16)
        : "",
    end_date: props.advertisement.end_date
        ? new Date(props.advertisement.end_date).toISOString().slice(0, 16)
        : "",
    priority: props.advertisement.priority || "medium",
    program_ids: props.advertisement.programs?.map((p) => p.id) || [],
    remove_media_files: [],
    _method: "PUT",
});

const mediaFiles = ref([]);
const existingMediaFiles = ref(props.advertisement.media_files || []);
const filesToRemove = ref([]);

function handleFileChange(event) {
    const files = Array.from(event.target.files);
    mediaFiles.value = files;
    form.media_files = files;
}

function removeNewFile(index) {
    mediaFiles.value.splice(index, 1);
    form.media_files = mediaFiles.value;
}

function removeExistingFile(fileUrl) {
    existingMediaFiles.value = existingMediaFiles.value.filter(
        (f) => f !== fileUrl,
    );
    filesToRemove.value.push(fileUrl);
    form.remove_media_files = filesToRemove.value;
}

function submit() {
    // Ensure program_ids are integers
    const programIds = form.program_ids
        .map((id) => parseInt(id, 10))
        .filter((id) => !isNaN(id));

    form.transform((data) => ({
        ...data,
        program_ids: programIds,
        // Ensure required fields are always present
        title: data.title || "",
        type: data.type || "banner",
        status: data.status || "draft",
        priority: data.priority || "medium",
    })).post(route("advertisements.update", props.advertisement.id), {
        forceFormData: true,
    });
}
</script>

<template>
    <AppLayout title="Edit Advertisement">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Edit Advertisement
                </h2>
                <Button variant="ghost" as-child>
                    <Link :href="route('advertisements.index')">
                        <Icon icon="lucide:arrow-left" class="h-4 w-4 mr-2" />
                        Back
                    </Link>
                </Button>
            </div>
        </template>

        <div class="max-w-3xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-4">
                    <div>
                        <Label for="title">Title *</Label>
                        <Input
                            id="title"
                            v-model="form.title"
                            type="text"
                            required
                            placeholder="Enter advertisement title"
                        />
                        <InputError :message="form.errors.title" />
                    </div>

                    <div>
                        <Label for="description">Description</Label>
                        <Textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            placeholder="Enter advertisement description"
                        />
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="type">Type *</Label>
                            <Select v-model="form.type" required>
                                <SelectTrigger>
                                    <SelectValue placeholder="Select type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="banner">
                                        Banner
                                    </SelectItem>
                                    <SelectItem value="audio">
                                        Audio
                                    </SelectItem>
                                    <SelectItem value="video">
                                        Video
                                    </SelectItem>
                                    <SelectItem value="text"> Text </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.type" />
                        </div>

                        <div>
                            <Label for="status">Status *</Label>
                            <Select v-model="form.status" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="draft">
                                        Draft
                                    </SelectItem>
                                    <SelectItem value="active">
                                        Active
                                    </SelectItem>
                                    <SelectItem value="paused">
                                        Paused
                                    </SelectItem>
                                    <SelectItem value="expired">
                                        Expired
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>

                    <!-- Existing Media Files -->
                    <div v-if="existingMediaFiles.length > 0">
                        <Label>Existing Media Files</Label>
                        <div class="mt-2 space-y-2">
                            <div
                                v-for="(file, index) in existingMediaFiles"
                                :key="index"
                                class="flex items-center justify-between p-2 border rounded"
                            >
                                <div class="flex items-center gap-2">
                                    <Icon icon="lucide:file" class="h-4 w-4" />
                                    <a
                                        :href="file"
                                        target="_blank"
                                        class="text-sm text-blue-600 hover:underline"
                                    >
                                        {{ file.split("/").pop() }}
                                    </a>
                                </div>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    @click="removeExistingFile(file)"
                                >
                                    <Icon
                                        icon="lucide:trash-2"
                                        class="h-4 w-4"
                                    />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <!-- New Media Files -->
                    <div>
                        <Label for="media_files">Add Media Files</Label>
                        <Input
                            id="media_files"
                            type="file"
                            multiple
                            accept="image/*,audio/*,video/*"
                            @input="handleFileChange"
                        />
                        <p class="text-sm text-muted-foreground mt-1">
                            Upload additional images, audio, or video files (max
                            10MB per file)
                        </p>
                        <InputError :message="form.errors.media_files" />

                        <!-- Display new files -->
                        <div
                            v-if="mediaFiles.length > 0"
                            class="mt-2 space-y-2"
                        >
                            <div
                                v-for="(file, index) in mediaFiles"
                                :key="index"
                                class="flex items-center justify-between p-2 border rounded"
                            >
                                <span class="text-sm">{{ file.name }}</span>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    @click="removeNewFile(index)"
                                >
                                    <Icon icon="lucide:x" class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <Label for="target_url">Target URL</Label>
                        <Input
                            id="target_url"
                            v-model="form.target_url"
                            type="url"
                            placeholder="https://example.com"
                        />
                        <InputError :message="form.errors.target_url" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="start_date">Start Date</Label>
                            <Input
                                id="start_date"
                                v-model="form.start_date"
                                type="datetime-local"
                            />
                            <InputError :message="form.errors.start_date" />
                        </div>

                        <div>
                            <Label for="end_date">End Date</Label>
                            <Input
                                id="end_date"
                                v-model="form.end_date"
                                type="datetime-local"
                            />
                            <InputError :message="form.errors.end_date" />
                        </div>
                    </div>

                    <div>
                        <Label for="priority">Priority *</Label>
                        <Select v-model="form.priority" required>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="high"> High </SelectItem>
                                <SelectItem value="medium"> Medium </SelectItem>
                                <SelectItem value="low"> Low </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.priority" />
                    </div>

                    <div>
                        <Label>Target Programs (Optional)</Label>
                        <p class="text-sm text-muted-foreground mb-2">
                            Select programs where this advertisement should
                            appear. Leave empty to show on all programs.
                        </p>
                        <div
                            class="space-y-2 max-h-48 overflow-y-auto border rounded p-3"
                        >
                            <label
                                v-for="program in programs"
                                :key="program.id"
                                class="flex items-center space-x-2 cursor-pointer hover:bg-muted p-2 rounded"
                            >
                                <input
                                    type="checkbox"
                                    :value="program.id"
                                    v-model="form.program_ids"
                                    class="rounded"
                                />
                                <span>{{ program.name }}</span>
                            </label>
                            <p
                                v-if="!programs || programs.length === 0"
                                class="text-sm text-muted-foreground"
                            >
                                No active programs available
                            </p>
                        </div>
                        <InputError :message="form.errors.program_ids" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <Button type="button" variant="outline" as-child>
                        <Link :href="route('advertisements.index')">
                            Cancel
                        </Link>
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 mr-2 animate-spin"
                        />
                        Update Advertisement
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
