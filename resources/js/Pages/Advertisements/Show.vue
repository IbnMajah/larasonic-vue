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

const route = inject("route");

const props = defineProps({
    advertisement: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

const typeLabels = {
    banner: "Banner",
    audio: "Audio",
    video: "Video",
    text: "Text",
};

const statusColors = {
    draft: "secondary",
    active: "default",
    paused: "outline",
    expired: "destructive",
};

const priorityColors = {
    high: "destructive",
    medium: "default",
    low: "secondary",
};

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteAdvertisement() {
    deleteForm.delete(route("advertisements.destroy", props.advertisement.id), {
        onSuccess: () => {
            router.visit(route("advertisements.index"));
        },
    });
}
</script>

<template>
    <AppLayout title="Advertisement Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Advertisement Details
                </h2>
                <div class="flex gap-2">
                    <Button variant="outline" as-child>
                        <Link :href="route('advertisements.index')">
                            <Icon icon="lucide:arrow-left" class="h-4 w-4 mr-2" />
                            Back
                        </Link>
                    </Button>
                    <Button variant="outline" as-child>
                        <Link
                            :href="route('advertisements.edit', advertisement.id)"
                        >
                            <Icon icon="lucide:edit" class="h-4 w-4 mr-2" />
                            Edit
                        </Link>
                    </Button>
                    <Button variant="destructive" @click="confirmDelete">
                        <Icon icon="lucide:trash-2" class="h-4 w-4 mr-2" />
                        Delete
                    </Button>
                </div>
            </div>
        </template>

        <div class="space-y-6">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>{{ advertisement.title }}</CardTitle>
                            <CardDescription>
                                Advertisement Information
                            </CardDescription>
                        </div>
                        <div class="flex gap-2">
                            <Badge
                                :variant="statusColors[advertisement.status]"
                            >
                                {{ advertisement.status }}
                            </Badge>
                            <Badge
                                :variant="priorityColors[advertisement.priority]"
                            >
                                {{ advertisement.priority }}
                            </Badge>
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">
                            Description
                        </label>
                        <p class="mt-1">
                            {{
                                advertisement.description || "No description"
                            }}
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">
                                Type
                            </label>
                            <p class="mt-1">
                                <Badge variant="outline">
                                    {{
                                        typeLabels[advertisement.type]
                                    }}
                                </Badge>
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-muted-foreground">
                                Target URL
                            </label>
                            <p class="mt-1">
                                <a
                                    v-if="advertisement.target_url"
                                    :href="advertisement.target_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-blue-600 hover:underline break-all"
                                >
                                    {{ advertisement.target_url }}
                                    <Icon
                                        icon="lucide:external-link"
                                        class="h-4 w-4 inline ml-1"
                                    />
                                </a>
                                <span v-else class="text-muted-foreground">
                                    No target URL
                                </span>
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-muted-foreground">
                                Start Date
                            </label>
                            <p class="mt-1">
                                {{
                                    advertisement.start_date
                                        ? new Date(
                                              advertisement.start_date,
                                          ).toLocaleString()
                                        : "Not set"
                                }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-muted-foreground">
                                End Date
                            </label>
                            <p class="mt-1">
                                {{
                                    advertisement.end_date
                                        ? new Date(
                                              advertisement.end_date,
                                          ).toLocaleString()
                                        : "Not set"
                                }}
                            </p>
                        </div>
                    </div>

                    <!-- Media Files -->
                    <div v-if="advertisement.media_files && advertisement.media_files.length > 0">
                        <label class="text-sm font-medium text-muted-foreground">
                            Media Files
                        </label>
                        <div class="mt-2 grid gap-4 md:grid-cols-2">
                            <div
                                v-for="(file, index) in advertisement.media_files"
                                :key="index"
                                class="border rounded p-3"
                            >
                                <div class="flex items-center justify-between">
                                    <a
                                        :href="file"
                                        target="_blank"
                                        class="text-sm text-blue-600 hover:underline flex items-center gap-2"
                                    >
                                        <Icon icon="lucide:file" class="h-4 w-4" />
                                        {{ file.split("/").pop() }}
                                    </a>
                                </div>
                                <div
                                    v-if="file.match(/\.(jpg|jpeg|png|gif|webp)$/i)"
                                    class="mt-2"
                                >
                                    <img
                                        :src="file"
                                        :alt="file"
                                        class="w-full h-32 object-cover rounded"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Target Programs -->
                    <div>
                        <label class="text-sm font-medium text-muted-foreground">
                            Target Programs
                        </label>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <Badge
                                v-for="program in advertisement.programs"
                                :key="program.id"
                                variant="outline"
                            >
                                {{ program.name }}
                            </Badge>
                            <span
                                v-if="
                                    !advertisement.programs ||
                                    advertisement.programs.length === 0
                                "
                                class="text-muted-foreground"
                            >
                                All Programs
                            </span>
                        </div>
                    </div>

                    <!-- Performance Metrics -->
                    <div class="pt-4 border-t">
                        <label class="text-sm font-medium text-muted-foreground mb-2 block">
                            Performance Metrics
                        </label>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <div class="text-2xl font-bold">
                                    {{ advertisement.impressions || 0 }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    Impressions
                                </div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold">
                                    {{ advertisement.clicks || 0 }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    Clicks
                                </div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold">
                                    {{
                                        advertisement.impressions > 0
                                            ? (
                                                  (advertisement.clicks /
                                                      advertisement.impressions) *
                                                  100
                                              ).toFixed(2)
                                            : 0
                                    }}%
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    CTR (Click-Through Rate)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div v-if="advertisement.creator" class="pt-4 border-t">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-muted-foreground">
                                    Created By
                                </label>
                                <p class="mt-1">
                                    {{ advertisement.creator.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            advertisement.created_at,
                                        ).toLocaleString()
                                    }}
                                </p>
                            </div>
                            <div v-if="advertisement.updater">
                                <label class="text-sm font-medium text-muted-foreground">
                                    Last Updated By
                                </label>
                                <p class="mt-1">
                                    {{ advertisement.updater.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            advertisement.updated_at,
                                        ).toLocaleString()
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Delete Advertisement</AlertDialogTitle>
                    <AlertDialogDescription>
                        Are you sure you want to delete this advertisement?
                        This action cannot be undone and will delete all
                        associated media files.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Cancel</AlertDialogCancel>
                    <AlertDialogAction
                        @click="deleteAdvertisement"
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>

