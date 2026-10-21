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
    link: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

const platformIcons = {
    facebook: "lucide:facebook",
    twitter: "lucide:twitter",
    instagram: "lucide:instagram",
    youtube: "lucide:youtube",
    tiktok: "lucide:music",
    linkedin: "lucide:linkedin",
    snapchat: "lucide:camera",
    whatsapp: "lucide:message-circle",
    telegram: "lucide:send",
    other: "lucide:link",
};

const platformLabels = {
    facebook: "Facebook",
    twitter: "Twitter",
    instagram: "Instagram",
    youtube: "YouTube",
    tiktok: "TikTok",
    linkedin: "LinkedIn",
    snapchat: "Snapchat",
    whatsapp: "WhatsApp",
    telegram: "Telegram",
    other: "Other",
};

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteLink() {
    deleteForm.delete(route("social-media-links.destroy", props.link.id), {
        onSuccess: () => {
            router.visit(route("social-media-links.index"));
        },
    });
}
</script>

<template>
    <AppLayout title="Social Media Link Details">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Social Media Link Details
                </h2>
                <div class="flex gap-2">
                    <Button variant="outline" as-child>
                        <Link :href="route('social-media-links.index')">
                            <Icon
                                icon="lucide:arrow-left"
                                class="h-4 w-4 mr-2"
                            />
                            Back
                        </Link>
                    </Button>
                    <Button variant="outline" as-child>
                        <Link :href="route('social-media-links.edit', link.id)">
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
                    <div class="flex items-center gap-3">
                        <Icon
                            :icon="platformIcons[link.platform]"
                            class="h-8 w-8"
                        />
                        <div>
                            <CardTitle>
                                {{ platformLabels[link.platform] }}
                            </CardTitle>
                            <CardDescription>
                                Social Media Link Details
                            </CardDescription>
                        </div>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Platform
                            </label>
                            <p class="mt-1 flex items-center gap-2">
                                <Icon
                                    :icon="platformIcons[link.platform]"
                                    class="h-5 w-5"
                                />
                                {{ platformLabels[link.platform] }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Status
                            </label>
                            <p class="mt-1">
                                <Badge
                                    :variant="
                                        link.status === 'active'
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{ link.status }}
                                </Badge>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Display Name
                            </label>
                            <p class="mt-1">
                                {{ link.display_name || "Not set" }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Display Order
                            </label>
                            <p class="mt-1">{{ link.order }}</p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Program
                            </label>
                            <p class="mt-1">
                                <Badge v-if="link.program" variant="outline">
                                    {{ link.program.name }}
                                </Badge>
                                <span v-else class="text-muted-foreground">
                                    Station-wide
                                </span>
                            </p>
                        </div>

                        <div>
                            <label
                                class="text-sm font-medium text-muted-foreground"
                            >
                                URL
                            </label>
                            <p class="mt-1">
                                <a
                                    :href="link.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-blue-600 hover:underline break-all"
                                >
                                    {{ link.url }}
                                    <Icon
                                        icon="lucide:external-link"
                                        class="h-4 w-4 inline ml-1"
                                    />
                                </a>
                            </p>
                        </div>
                    </div>

                    <div v-if="link.creator" class="pt-4 border-t">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    Created By
                                </label>
                                <p class="mt-1">
                                    {{ link.creator.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            link.created_at,
                                        ).toLocaleString()
                                    }}
                                </p>
                            </div>
                            <div v-if="link.updater">
                                <label
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    Last Updated By
                                </label>
                                <p class="mt-1">
                                    {{ link.updater.name }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            link.updated_at,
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
                    <AlertDialogTitle
                        >Delete Social Media Link</AlertDialogTitle
                    >
                    <AlertDialogDescription>
                        Are you sure you want to delete this social media link?
                        This action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel>Cancel</AlertDialogCancel>
                    <AlertDialogAction
                        @click="deleteLink"
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
