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
    advertisements: Object,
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
    type: props.filters?.type || "all",
    status: props.filters?.status || "all",
    priority: props.filters?.priority || "all",
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);
const advertisementToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("advertisements.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.type = "all";
    searchForm.status = "all";
    searchForm.priority = "all";
    searchForm.get(route("advertisements.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(advertisement) {
    advertisementToDelete.value = advertisement;
    showDeleteDialog.value = true;
}

function deleteAdvertisement() {
    if (advertisementToDelete.value) {
        deleteForm.delete(
            route("advertisements.destroy", advertisementToDelete.value.id),
            {
                preserveScroll: true,
                onSuccess: () => {
                    showDeleteDialog.value = false;
                    advertisementToDelete.value = null;
                },
            },
        );
    }
}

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
</script>

<template>
    <AppLayout title="Advertisements">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Advertisements
                </h2>
                <Link v-if="canCreate" :href="route('advertisements.create')">
                    <Button>
                        <Icon icon="lucide:plus" class="h-4 w-4" />
                        New Advertisement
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
                        placeholder="Search advertisements..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select v-model="searchForm.type" placeholder="All Types">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Type" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Types </SelectItem>
                        <SelectItem value="banner"> Banner </SelectItem>
                        <SelectItem value="audio"> Audio </SelectItem>
                        <SelectItem value="video"> Video </SelectItem>
                        <SelectItem value="text"> Text </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="searchForm.status" placeholder="All Statuses">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Statuses </SelectItem>
                        <SelectItem value="draft"> Draft </SelectItem>
                        <SelectItem value="active"> Active </SelectItem>
                        <SelectItem value="paused"> Paused </SelectItem>
                        <SelectItem value="expired"> Expired </SelectItem>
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
                        <SelectItem value="high"> High </SelectItem>
                        <SelectItem value="medium"> Medium </SelectItem>
                        <SelectItem value="low"> Low </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Advertisements Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Advertisements</h3>
                    <Link v-if="canCreate" :href="route('advertisements.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New Advertisement
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Title</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Priority</TableHead>
                            <TableHead>Programs</TableHead>
                            <TableHead>Performance</TableHead>
                            <TableHead>Dates</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="advertisements.data.length === 0"
                            :colspan="8"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:megaphone"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No advertisements found
                                </p>
                                <Link
                                    :href="route('advertisements.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first advertisement
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="advertisement in advertisements.data"
                            :key="advertisement.id"
                        >
                            <TableCell>
                                <div>
                                    <Link
                                        :href="
                                            route(
                                                'advertisements.show',
                                                advertisement.id,
                                            )
                                        "
                                        class="font-medium hover:underline"
                                    >
                                        {{ advertisement.title }}
                                    </Link>
                                    <p
                                        v-if="advertisement.description"
                                        class="text-sm text-muted-foreground line-clamp-1"
                                    >
                                        {{ advertisement.description }}
                                    </p>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ typeLabels[advertisement.type] }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        statusColors[advertisement.status]
                                    "
                                >
                                    {{ advertisement.status }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        priorityColors[advertisement.priority]
                                    "
                                >
                                    {{ advertisement.priority }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <div class="flex flex-wrap gap-1">
                                    <Badge
                                        v-for="program in advertisement.programs"
                                        :key="program.id"
                                        variant="outline"
                                        class="text-xs"
                                    >
                                        {{ program.name }}
                                    </Badge>
                                    <span
                                        v-if="
                                            !advertisement.programs ||
                                            advertisement.programs.length === 0
                                        "
                                        class="text-sm text-muted-foreground"
                                    >
                                        All Programs
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">
                                    <div>
                                        <span class="text-muted-foreground"
                                            >Impressions:</span
                                        >
                                        {{ advertisement.impressions || 0 }}
                                    </div>
                                    <div>
                                        <span class="text-muted-foreground"
                                            >Clicks:</span
                                        >
                                        {{ advertisement.clicks || 0 }}
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm text-muted-foreground">
                                    <div v-if="advertisement.start_date">
                                        Start:
                                        {{
                                            new Date(
                                                advertisement.start_date,
                                            ).toLocaleDateString()
                                        }}
                                    </div>
                                    <div v-if="advertisement.end_date">
                                        End:
                                        {{
                                            new Date(
                                                advertisement.end_date,
                                            ).toLocaleDateString()
                                        }}
                                    </div>
                                    <span v-if="!advertisement.start_date">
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
                                                        'advertisements.show',
                                                        advertisement.id,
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
                                                        'advertisements.edit',
                                                        advertisement.id,
                                                    )
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canDelete"
                                            @click="
                                                confirmDelete(advertisement)
                                            "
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
                v-if="advertisements.links && advertisements.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ advertisements.from }} to
                    {{ advertisements.to }} of
                    {{ advertisements.total }} results
                </div>
                <div class="flex gap-2">
                    <Button
                        v-for="link in advertisements.links"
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
                    <AlertDialogTitle>Delete Advertisement</AlertDialogTitle>
                    <AlertDialogDescription>
                        Are you sure you want to delete this advertisement? This
                        action cannot be undone and will delete all associated
                        media files.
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
