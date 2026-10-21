<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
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

const props = defineProps({
    links: Object,
    filters: Object,
    programs: {
        type: Array,
        default: () => [],
    },
    canCreate: {
        type: Boolean,
        default: false,
    },
    canEdit: {
        type: Boolean,
        default: false,
    },
    canDelete: {
        type: Boolean,
        default: false,
    },
});

const route = inject("route");

// Ensure program_id is a valid string value
function getValidProgramId() {
    if (!props.filters?.program_id) return "all";
    const programId = String(props.filters.program_id);
    // Check if it's a valid option
    if (programId === "all" || programId === "station-wide") return programId;
    // Check if it exists in programs
    if (props.programs?.some((p) => p.id.toString() === programId))
        return programId;
    return "all";
}

const searchForm = useForm({
    search: props.filters?.search || "",
    program_id: getValidProgramId(),
    platform: props.filters?.platform || "all",
    status: props.filters?.status || "all",
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);
const linkToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("social-media-links.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.program_id = "all";
    searchForm.platform = "all";
    searchForm.status = "all";
    searchForm.get(route("social-media-links.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(link) {
    linkToDelete.value = link;
    showDeleteDialog.value = true;
}

function deleteLink() {
    if (linkToDelete.value) {
        deleteForm.delete(
            route("social-media-links.destroy", linkToDelete.value.id),
            {
                preserveScroll: true,
                onSuccess: () => {
                    showDeleteDialog.value = false;
                    linkToDelete.value = null;
                },
            },
        );
    }
}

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

const statusColors = {
    active: "default",
    inactive: "secondary",
};
</script>

<template>
    <AppLayout title="Social Media Links">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Social Media Links
                </h2>
                <Link
                    v-if="canCreate"
                    :href="route('social-media-links.create')"
                >
                    <Button>
                        <Icon icon="lucide:plus" class="h-4 w-4" />
                        New Link
                    </Button>
                </Link>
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
                        placeholder="Search links..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select
                    v-model="searchForm.program_id"
                    placeholder="All Programs"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Program" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Programs </SelectItem>
                        <SelectItem value="station-wide">
                            Station-wide
                        </SelectItem>
                        <template v-if="programs && programs.length > 0">
                            <SelectItem
                                v-for="program in programs"
                                :key="program.id"
                                :value="program.id.toString()"
                            >
                                {{ program.name }}
                            </SelectItem>
                        </template>
                    </SelectContent>
                </Select>
                <Select
                    v-model="searchForm.platform"
                    placeholder="All Platforms"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Platform" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Platforms </SelectItem>
                        <SelectItem
                            v-for="(label, platform) in platformLabels"
                            :key="platform"
                            :value="platform"
                        >
                            {{ label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="searchForm.status" placeholder="All Statuses">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Statuses </SelectItem>
                        <SelectItem value="active"> Active </SelectItem>
                        <SelectItem value="inactive"> Inactive </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Links Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Links</h3>
                    <Link
                        v-if="canCreate"
                        :href="route('social-media-links.create')"
                    >
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New Link
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Platform</TableHead>
                            <TableHead>Display Name</TableHead>
                            <TableHead>URL</TableHead>
                            <TableHead>Program</TableHead>
                            <TableHead>Order</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty v-if="links.data.length === 0" :colspan="7">
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:link"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No social media links found
                                </p>
                                <Link
                                    :href="route('social-media-links.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first link
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow v-for="link in links.data" :key="link.id">
                            <TableCell>
                                <div class="flex items-center gap-2">
                                    <Icon
                                        :icon="platformIcons[link.platform]"
                                        class="h-5 w-5"
                                    />
                                    <span class="font-medium">
                                        {{ platformLabels[link.platform] }}
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">
                                    {{ link.display_name || "-" }}
                                </div>
                            </TableCell>
                            <TableCell>
                                <a
                                    :href="link.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-sm text-blue-600 hover:underline truncate max-w-xs block"
                                >
                                    {{ link.url }}
                                </a>
                            </TableCell>
                            <TableCell>
                                <Badge v-if="link.program" variant="outline">
                                    {{ link.program.name }}
                                </Badge>
                                <span
                                    v-else
                                    class="text-sm text-muted-foreground"
                                >
                                    Station-wide
                                </span>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">{{ link.order }}</div>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[link.status]">
                                    {{ link.status }}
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
                                                        'social-media-links.show',
                                                        link.id,
                                                    )
                                                "
                                            >
                                                View
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canEdit"
                                            as-child
                                        >
                                            <Link
                                                :href="
                                                    route(
                                                        'social-media-links.edit',
                                                        link.id,
                                                    )
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canDelete"
                                            @click="confirmDelete(link)"
                                            class="text-destructive"
                                        >
                                            Delete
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
                v-if="links.links && links.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ links.from }} to {{ links.to }} of
                    {{ links.total }} results
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in links.links"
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
