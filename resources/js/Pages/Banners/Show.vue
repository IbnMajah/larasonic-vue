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
    banner: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

const positionLabels = {
    top: "Top",
    bottom: "Bottom",
    sidebar: "Sidebar",
    "in-stream": "In-Stream",
};

const statusColors = {
    active: "default",
    inactive: "secondary",
};

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteBanner() {
    deleteForm.delete(route("banners.destroy", props.banner.id), {
        onSuccess: () => {
            router.visit(route("banners.index"));
        },
    });
}
</script>

<template>
    <AppLayout title="Banner Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Banner Details
                </h2>
                <div class="flex gap-2">
                    <Button variant="outline" as-child>
                        <Link :href="route('banners.index')">
                            <Icon
                                icon="lucide:arrow-left"
                                class="h-4 w-4 mr-2"
                            />
                            Back
                        </Link>
                    </Button>
                    <Button variant="outline" as-child>
                        <Link :href="route('banners.edit', banner.id)">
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
                            <CardTitle>{{ banner.title }}</CardTitle>
                            <CardDescription
                                >Banner Information</CardDescription
                            >
                        </div>
                        <div class="flex gap-2">
                            <Badge :variant="statusColors[banner.status]">
                                {{ banner.status }}
                            </Badge>
                            <Badge variant="outline">
                                {{ positionLabels[banner.position] }}
                            </Badge>
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <!-- Banner Image -->
                    <div v-if="banner.image_url">
                        <label
                            class="text-sm font-medium text-muted-foreground"
                        >
                            Banner Image
                        </label>
                        <div class="mt-2">
                            <img
                                :src="banner.image_url"
                                :alt="banner.title"
                                class="max-w-full h-auto rounded border"
                            />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Link URL
                            </label>
                            <p class="mt-1">
                                <a
                                    v-if="banner.link_url"
                                    :href="banner.link_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-blue-600 hover:underline break-all"
                                >
                                    {{ banner.link_url }}
                                    <Icon
                                        icon="lucide:external-link"
                                        class="h-4 w-4 inline ml-1"
                                    />
                                </a>
                                <span v-else class="text-muted-foreground">
                                    No link URL
                                </span>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Display Order
                            </label>
                            <p class="mt-1">{{ banner.display_order }}</p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Start Date
                            </label>
                            <p class="mt-1">
                                {{
                                    banner.start_date
                                        ? new Date(
                                              banner.start_date,
                                          ).toLocaleString()
                                        : "Not set"
                                }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                End Date
                            </label>
                            <p class="mt-1">
                                {{
                                    banner.end_date
                                        ? new Date(
                                              banner.end_date,
                                          ).toLocaleString()
                                        : "Not set"
                                }}
                            </p>
                        </div>
                    </div>

                    <!-- Target Programs -->
                    <div>
                        <label
                            class="text-sm font-medium text-muted-foreground"
                        >
                            Target Programs
                        </label>
                        <div class="mt-1 flex flex-wrap gap-2">
                            <Badge
                                v-for="program in banner.programs"
                                :key="program.id"
                                variant="outline"
                            >
                                {{ program.name }}
                            </Badge>
                            <span
                                v-if="
                                    !banner.programs ||
                                    banner.programs.length === 0
                                "
                                class="text-muted-foreground"
                            >
                                All Programs
                            </span>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div v-if="banner.creator" class="pt-4 border-t">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    Created By
                                </label>
                                <p class="mt-1">{{ banner.creator.name }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            banner.created_at,
                                        ).toLocaleString()
                                    }}
                                </p>
                            </div>
                            <div v-if="banner.updater">
                                <label
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    Last Updated By
                                </label>
                                <p class="mt-1">{{ banner.updater.name }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            banner.updated_at,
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
                    <AlertDialogTitle>Delete Banner</AlertDialogTitle>
                    <AlertDialogDescription>
                        Are you sure you want to delete this banner? This action
                        cannot be undone and will delete the associated image
                        file.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Cancel</AlertDialogCancel>
                    <AlertDialogAction
                        @click="deleteBanner"
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
