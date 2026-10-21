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
import { Avatar, AvatarFallback } from "@/Components/ui/avatar";
import AvatarImage from "@/Components/ui/avatar/AvatarImage.vue";

const route = inject("route");

const props = defineProps({
    users: Object,
    filters: Object,
    canCreate: Boolean,
});

const searchForm = useForm({
    search: props.filters?.search || "",
    role: props.filters?.role || "all",
    approval_status: props.filters?.approval_status || "all",
});

const deleteForm = useForm({});
const approveForm = useForm({});
const rejectForm = useForm({});
const showDeleteDialog = ref(false);
const userToDelete = ref(null);

function applyFilters() {
    searchForm.get(route("users.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchForm.search = "";
    searchForm.role = "all";
    searchForm.approval_status = "all";
    searchForm.get(route("users.index"), {
        preserveState: true,
        preserveScroll: true,
    });
}

function confirmDelete(user) {
    userToDelete.value = user;
    showDeleteDialog.value = true;
}

function deleteUser() {
    if (userToDelete.value) {
        deleteForm.delete(route("users.destroy", userToDelete.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showDeleteDialog.value = false;
                userToDelete.value = null;
            },
        });
    }
}

function approveUser(user) {
    approveForm.post(route("users.approve", user.id), {
        preserveScroll: true,
    });
}

function rejectUser(user) {
    rejectForm.post(route("users.reject", user.id), {
        preserveScroll: true,
    });
}

const roleColors = {
    super_admin: "destructive",
    station_manager: "default",
    program_director: "secondary",
    dj_host: "outline",
    sales_manager: "default",
    content_manager: "secondary",
};

const roleLabels = {
    super_admin: "Super Admin",
    station_manager: "Station Manager",
    program_director: "Program Director",
    dj_host: "DJ/Host",
    sales_manager: "Sales Manager",
    content_manager: "Content Manager",
};
</script>

<template>
    <AppLayout title="Users">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">Users</h2>
                <Link v-if="canCreate" :href="route('users.create')">
                    <Button>
                        <Icon icon="lucide:plus" class="h-4 w-4" />
                        New User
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
                        placeholder="Search users..."
                        class="w-full pl-9"
                        @keyup.enter="applyFilters"
                    />
                </div>
                <Select v-model="searchForm.role" placeholder="All Roles">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Role" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Roles </SelectItem>
                        <SelectItem value="super_admin">
                            Super Admin
                        </SelectItem>
                        <SelectItem value="station_manager">
                            Station Manager
                        </SelectItem>
                        <SelectItem value="program_director">
                            Program Director
                        </SelectItem>
                        <SelectItem value="dj_host"> DJ/Host </SelectItem>
                        <SelectItem value="sales_manager">
                            Sales Manager
                        </SelectItem>
                        <SelectItem value="content_manager">
                            Content Manager
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Select
                    v-model="searchForm.approval_status"
                    placeholder="All Status"
                >
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="Approval Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all"> All Status </SelectItem>
                        <SelectItem value="approved"> Approved </SelectItem>
                        <SelectItem value="pending"> Pending </SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" @click="applyFilters">
                    <Icon icon="lucide:filter" class="h-4 w-4" />
                    Filter
                </Button>
                <Button variant="ghost" @click="resetFilters"> Reset </Button>
            </div>

            <!-- Users Table -->
            <div class="rounded-md border">
                <div class="flex items-center justify-between border-b p-4">
                    <h3 class="text-lg font-semibold">All Users</h3>
                    <Link v-if="canCreate" :href="route('users.create')">
                        <Button>
                            <Icon icon="lucide:plus" class="h-4 w-4 mr-2" />
                            New User
                        </Button>
                    </Link>
                </div>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>User</TableHead>
                            <TableHead>Email</TableHead>
                            <TableHead>Role</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead>Verified</TableHead>
                            <TableHead>Created</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty v-if="users.data.length === 0" :colspan="7">
                            <div
                                class="flex flex-col items-center justify-center py-8"
                            >
                                <Icon
                                    icon="lucide:users"
                                    class="h-12 w-12 text-muted-foreground mb-4"
                                />
                                <p class="text-muted-foreground">
                                    No users found
                                </p>
                                <Link
                                    v-if="canCreate"
                                    :href="route('users.create')"
                                    class="mt-4"
                                >
                                    <Button variant="outline">
                                        Create your first user
                                    </Button>
                                </Link>
                            </div>
                        </TableEmpty>
                        <TableRow v-for="user in users.data" :key="user.id">
                            <TableCell>
                                <div class="flex items-center gap-3">
                                    <Avatar class="h-10 w-10">
                                        <AvatarImage
                                            :src="user.profile_photo_path"
                                            :alt="user.name"
                                        />
                                        <AvatarFallback>
                                            {{
                                                user.name
                                                    .charAt(0)
                                                    .toUpperCase()
                                            }}
                                        </AvatarFallback>
                                    </Avatar>
                                    <div>
                                        <Link
                                            :href="route('users.show', user.id)"
                                            class="font-medium hover:underline"
                                        >
                                            {{ user.name }}
                                        </Link>
                                    </div>
                                </div>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm">{{ user.email }}</div>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="roleColors[user.role]">
                                    {{ roleLabels[user.role] }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    v-if="user.is_approved"
                                    variant="default"
                                    class="bg-green-500"
                                >
                                    Approved
                                </Badge>
                                <Badge v-else variant="destructive">
                                    Pending
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge
                                    v-if="user.email_verified_at"
                                    variant="outline"
                                >
                                    Verified
                                </Badge>
                                <span
                                    v-else
                                    class="text-sm text-muted-foreground"
                                >
                                    Unverified
                                </span>
                            </TableCell>
                            <TableCell>
                                <div class="text-sm text-muted-foreground">
                                    {{
                                        new Date(
                                            user.created_at,
                                        ).toLocaleDateString()
                                    }}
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
                                                    route('users.show', user.id)
                                                "
                                            >
                                                View
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem as-child>
                                            <Link
                                                :href="
                                                    route('users.edit', user.id)
                                                "
                                            >
                                                Edit
                                            </Link>
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="!user.is_approved"
                                            @click="approveUser(user)"
                                            class="text-green-600"
                                        >
                                            Approve
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            v-if="user.is_approved"
                                            @click="rejectUser(user)"
                                            class="text-orange-600"
                                        >
                                            Reject
                                        </DropdownMenuItem>
                                        <DropdownMenuItem
                                            class="text-destructive"
                                            @click="confirmDelete(user)"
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
                v-if="users.links.length > 3"
                class="flex items-center justify-between"
            >
                <div class="text-sm text-muted-foreground">
                    Showing {{ users.from }} to {{ users.to }} of
                    {{ users.total }} results
                </div>
                <div class="flex gap-2">
                    <Link
                        v-for="link in users.links"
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
                        This will delete "{{ userToDelete?.name }}". This action
                        cannot be undone.
                    </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel @click="showDeleteDialog = false">
                        Cancel
                    </AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteUser"
                    >
                        Delete
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </AppLayout>
</template>
