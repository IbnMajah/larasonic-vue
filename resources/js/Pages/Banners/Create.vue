<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/Components/ui/input";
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
    programs: Array,
});

const form = useForm({
    title: "",
    image: null,
    link_url: "",
    position: "top",
    status: "active",
    start_date: "",
    end_date: "",
    display_order: 0,
    program_ids: [],
});

const imagePreview = ref(null);

function handleImageChange(event) {
    const file = event.target.files[0];
    if (file) {
        form.image = file;
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    form.image = null;
    imagePreview.value = null;
}

function submit() {
    // Ensure program_ids are integers
    const programIds = form.program_ids
        .map((id) => parseInt(id, 10))
        .filter((id) => !isNaN(id));

    form.transform((data) => ({
        ...data,
        program_ids: programIds,
    })).post(route("banners.store"), {
        forceFormData: true,
    });
}
</script>

<template>
    <AppLayout title="Create Banner">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Create Banner
                </h2>
                <Button variant="ghost" as-child>
                    <Link :href="route('banners.index')">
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
                            placeholder="Enter banner title"
                        />
                        <InputError :message="form.errors.title" />
                    </div>

                    <div>
                        <Label for="image">Banner Image *</Label>
                        <Input
                            id="image"
                            type="file"
                            accept="image/*"
                            @input="handleImageChange"
                        />
                        <p class="text-sm text-muted-foreground mt-1">
                            Upload an image file (max 5MB)
                        </p>
                        <InputError :message="form.errors.image" />

                        <!-- Image Preview -->
                        <div v-if="imagePreview" class="mt-4">
                            <div class="relative inline-block">
                                <img
                                    :src="imagePreview"
                                    alt="Preview"
                                    class="h-48 w-auto rounded border"
                                />
                                <Button
                                    type="button"
                                    variant="destructive"
                                    size="sm"
                                    class="absolute top-2 right-2"
                                    @click="removeImage"
                                >
                                    <Icon icon="lucide:x" class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <Label for="link_url">Link URL</Label>
                        <Input
                            id="link_url"
                            v-model="form.link_url"
                            type="url"
                            placeholder="https://example.com"
                        />
                        <InputError :message="form.errors.link_url" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="position">Position *</Label>
                            <Select v-model="form.position" required>
                                <SelectTrigger>
                                    <SelectValue placeholder="Select position" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="top"> Top </SelectItem>
                                    <SelectItem value="bottom">
                                        Bottom
                                    </SelectItem>
                                    <SelectItem value="sidebar">
                                        Sidebar
                                    </SelectItem>
                                    <SelectItem value="in-stream">
                                        In-Stream
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.position" />
                        </div>

                        <div>
                            <Label for="status">Status *</Label>
                            <Select v-model="form.status" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="active">
                                        Active
                                    </SelectItem>
                                    <SelectItem value="inactive">
                                        Inactive
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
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
                        <Label for="display_order">Display Order</Label>
                        <Input
                            id="display_order"
                            v-model.number="form.display_order"
                            type="number"
                            min="0"
                            placeholder="0"
                        />
                        <p class="text-sm text-muted-foreground mt-1">
                            Lower numbers appear first
                        </p>
                        <InputError :message="form.errors.display_order" />
                    </div>

                    <div>
                        <Label>Target Programs (Optional)</Label>
                        <p class="text-sm text-muted-foreground mb-2">
                            Select programs where this banner should appear.
                            Leave empty to show on all programs.
                        </p>
                        <div class="space-y-2 max-h-48 overflow-y-auto border rounded p-3">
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
                        <Link :href="route('banners.index')"> Cancel </Link>
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 mr-2 animate-spin"
                        />
                        Create Banner
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

