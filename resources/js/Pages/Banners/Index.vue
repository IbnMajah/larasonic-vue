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
    banners: Object,
    filters: Object,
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

const searchForm = useForm({
    search: props.filters?.search || "",
    position: props.filters?.position || "all",
    status: props.filters?.status || "all",
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);
const bannerToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("banners.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.position = "all";
    searchForm.status = "all";
    searchForm.get(route("banners.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(banner) {
    bannerToDelete.value = banner;
    showDeleteDialog.value = true;
}

function deleteBanner() {
    if (bannerToDelete.value) {
        deleteForm.delete(route("banners.destroy", bannerToDelete.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                bannerToDelete.value = null;
            },
        });
    }
}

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
</script>

<template>
    <AppLayout title="Banners">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">Banners</h2>
                <Link v-if="canCreate" :href="route('banners.create')">
                    <Button>
                        <Icon icon="lucide:plus" class="h-4 w-4" />
                        New Banner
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
                        placeholder="Search banners..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select
                    v-model="searchForm.position"
                    placeholder="All Positions"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Position" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Positions </SelectItem>
                        <SelectItem value="top"> Top </SelectItem>
                        <SelectItem value="bottom"> Bottom </SelectItem>
                        <SelectItem value="sidebar"> Sidebar </SelectItem>
                        <SelectItem value="in-stream"> In-Stream </SelectItem>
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

            <!-- Banners Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Banners</h3>
                    <Link v-if="canCreate" :href="route('banners.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New Banner
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Image</TableHead>
                            <TableHead>Title</TableHead>
                            <TableHead>Position</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Programs</TableHead>
                            <TableHead>Display Order</TableHead>
                            <TableHead>Dates</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="banners.data.length === 0"
                            :colspan="8"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:image"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No banners found
                                </p>
                                <Link
                                    :href="route('banners.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first banner
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="banner in banners.data"
                            :key="banner.id"
                        >
                            <TableCell>
                                <img
                                    v-if="banner.image_url"
                                    :src="banner.image_url"
                                    :alt="banner.title"
                                    class="h-16 w-24 object-cover rounded"
                                />
                                <span v-else class="text-muted-foreground">
                                    No image
                                </span>
                            </TableCell>
                            <TableCell>
                                <div>
                                    <Link
                                        :href="route('banners.show', banner.id)"
                                        class="font-medium hover:underline"
                                    >
                                        {{ banner.title }}
                                    </Link>
                                    <p
                                        v-if="banner.link_url"
                                        class="text-sm text-muted-foreground"
                                    >
                                        <a
                                            :href="banner.link_url"
                                            target="_blank"
                                            class="text-blue-600 hover:underline"
                                        >
                                            {{ banner.link_url }}
                                            <Icon
                                                icon="lucide:external-link"
                                                class="h-3 w-3 inline ml-1"
                                            />
                                        </a>
                                    </p>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ positionLabels[banner.position] }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[banner.status]">
                                    {{ banner.status }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <div class="flex flex-wrap gap-1">
                                    <Badge
                                        v-for="program in banner.programs"
                                        :key="program.id"
                                        variant="outline"
                                        class="text-xs"
                                    >
                                        {{ program.name }}
                                    </Badge>
                                    <span
                                        v-if="
                                            !banner.programs ||
                                            banner.programs.length === 0
                                        "
                                        class="text-sm text-muted-foreground"
                                    >
                                        All Programs
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <span class="text-sm">
                                    {{ banner.display_order }}
                                </span>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm text-muted-foreground">
                                    <div v-if="banner.start_date">
                                        Start:
                                        {{
                                            new Date(
                                                banner.start_date,
                                            ).toLocaleDateString()
                                        }}
                                    </div>
                                    <div v-if="banner.end_date">
                                        End:
                                        {{
                                            new Date(
                                                banner.end_date,
                                            ).toLocaleDateString()
                                        }}
                                    </div>
                                    <span v-if="!banner.start_date">
                                        No dates set
                                    </span>
                                </div>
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
                                                        'banners.show',
                                                        banner.id,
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
                                                        'banners.edit',
                                                        banner.id,
                                                    )
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canDelete"
                                            @click="confirmDelete(banner)"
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
                v-if="banners.links && banners.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ banners.from }} to {{ banners.to }} of
                    {{ banners.total }} results
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in banners.links"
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
