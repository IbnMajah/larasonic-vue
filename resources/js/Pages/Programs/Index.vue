<script setup>
import { Link, router, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { computed, inject, ref } from "vue";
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
    programs: Object,
    filters: Object,
    users: Array,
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
    status: props.filters?.status || "all",
    type: props.filters?.type || "all",
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);
const programToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("programs.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.status = "all";
    searchForm.type = "all";
    searchForm.get(route("programs.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(program) {
    programToDelete.value = program;
    showDeleteDialog.value = true;
}

function deleteProgram() {
    if (programToDelete.value) {
        deleteForm.delete(route("programs.destroy", programToDelete.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                programToDelete.value = null;
            },
        });
    }
}

const statusColors = {
    active: "default",
    inactive: "secondary",
    archived: "outline",
};

const typeLabels = {
    live: "Live",
    "pre-recorded": "Pre-recorded",
    automated: "Automated",
};
</script>

<template>
    <AppLayout title="Programs">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">Programs</h2>
                <Link v-if="canCreate" :href="route('programs.create')">
                    <Button>
                        <Icon icon="lucide:plus" class="h-4 w-4" />
                        New Program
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
                        placeholder="Search programs..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select v-model="searchForm.status" placeholder="All Statuses">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Statuses </SelectItem>
                        <SelectItem value="active"> Active </SelectItem>
                        <SelectItem value="inactive"> Inactive </SelectItem>
                        <SelectItem value="archived"> Archived </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="searchForm.type" placeholder="All Types">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Type" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Types </SelectItem>
                        <SelectItem value="live"> Live </SelectItem>
                        <SelectItem value="pre-recorded">
                            Pre-recorded
                        </SelectItem>
                        <SelectItem value="automated"> Automated </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Programs Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Programs</h3>
                    <Link v-if="canCreate" :href="route('programs.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New Program
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Name</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Hosts</TableHead>
                            <TableHead>Schedules</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="programs.data.length === 0"
                            :colspan="6"
                        >
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:radio"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No programs found
                                </p>
                                <Link
                                    v-if="canCreate"
                                    :href="route('programs.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first program
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow
                            v-for="program in programs.data"
                            :key="program.id"
                        >
                            <TableCell>
                                <div class="flex items-center gap-3">
                                    <img
                                        v-if="program.image"
                                        :src="`/storage/${program.image}`"
                                        :alt="program.name"
                                        class="h-10 w-10 rounded-lg object-cover"
                                    />
                                    <div
                                        v-else
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-muted"
                                    >
                                        <Icon
                                            icon="lucide:radio"
                                            class="h-5 w-5 text-muted-foreground"
                                        />
                                    </div>
                                    <div>
                                        <Link
                                            :href="
                                                route(
                                                    'programs.show',
                                                    program.id,
                                                )
                                            "
                                            class="font-medium hover:underline"
                                        >
                                            {{ program.name }}
                                        </Link>
                                        <p
                                            v-if="program.description"
                                            class="text-sm text-muted-foreground line-clamp-1"
                                        >
                                            {{ program.description }}
                                        </p>
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ typeLabels[program.type] }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="statusColors[program.status]">
                                    {{ program.status }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <div class="flex -space-x-2">
                                    <div
                                        v-for="host in program.hosts?.slice(
                                            0,
                                            3,
                                        )"
                                        :key="host.id"
                                        class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-background bg-muted text-xs font-medium"
                                        :title="host.name"
                                    >
                                        {{ host.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div
                                        v-if="program.hosts?.length > 3"
                                        class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-background bg-muted text-xs font-medium"
                                    >
                                        +{{ program.hosts.length - 3 }}
                                    </div>
                                    <span
                                        v-if="!program.hosts?.length"
                                        class="text-sm text-muted-foreground"
                                    >
                                        No hosts
                                    </span>
                                </div>
                            </TableCell>
                            <TableCell>
                                <Badge variant="secondary">
                                    {{ program.schedules_count || 0 }}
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
                                                        'programs.show',
                                                        program.id,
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
                                                        'programs.edit',
                                                        program.id,
                                                    )
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="canDelete"
                                            class="text-destructive"
                                            @click="confirmDelete(program)"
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
                v-if="programs.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ programs.from }} to {{ programs.to }} of
                    {{ programs.total }} results
                </div>
                <div class="flex gap-2">
                    <Link
                        v-for="link in programs.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'px-3 py-2 rounded-md text-sm',
                            link.active
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-background hover:bg-accent',
                            !link.url && 'pointer-events-none opacity-50',
                        ]"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                    <AlertDialogDescription>
                        This will delete "{{ programToDelete?.name }}". This
                        action cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="showDeleteDialog = false">
                        Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteProgram"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
