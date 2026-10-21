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
import { Avatar, AvatarFallback } from "@/Components/ui/avatar";
import AvatarImage from "@/Components/ui/avatar/AvatarImage.vue";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";

const route = inject("route");

const props = defineProps({
    user: Object,
});

const deleteForm = useForm({});
const showDeleteDialog = ref(false);

function confirmDelete() {
    showDeleteDialog.value = true;
}

function deleteUser() {
    deleteForm.delete(route("users.destroy", props.user.id), {
        preserveScroll: true,
        onSuccess: () => {
            router.visit(route("users.index"));
        },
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
    <AppLayout :title="user.name">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="route('users.index')">
                        <Button variant="ghost" size="icon">
                            <Icon icon="lucide:arrow-left" class="h-4 w-4" />
                        </Button>
                    </Link>
                    <h2 class="text-xl font-semibold leading-tight">
                        {{ user.name }}
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <Link :href="route('users.edit', user.id)">
                        <Button variant="outline">
                            <Icon icon="lucide:edit" class="h-4 w-4" />
                            Edit
                        </Button>
                    </Link>
                    <Button variant="destructive" @click="confirmDelete">
                        <Icon icon="lucide:trash-2" class="h-4 w-4" />
                        Delete
                    </Button>
                </div>
            </div>
        </template>

        <div class="space-y-6">
            <!-- User Profile Card -->
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-4">
                        <Avatar class="h-20 w-20">
                            <AvatarImage
                                :src="user.profile_photo_path"
                                :alt="user.name"
                            />
                            <AvatarFallback class="text-lg">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </AvatarFallback>
                        </Avatar>
                        <div class="flex-1">
                            <CardTitle>{{ user.name }}</CardTitle>
                            <CardDescription>{{ user.email }}</CardDescription>
                        </div>
                        <div class="flex flex-col gap-2">
                            <Badge :variant="roleColors[user.role]">
                                {{ roleLabels[user.role] }}
                            </Badge>
                            <Badge
                                v-if="user.email_verified_at"
                                variant="outline"
                            >
                                Verified
                            </Badge>
                            <span v-else class="text-xs text-muted-foreground">
                                Unverified
                            </span>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <div
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Email
                            </div>
                            <div class="text-sm">{{ user.email }}</div>
                        </div>
                        <div>
                            <div
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Role
                            </div>
                            <div class="text-sm">
                                {{ roleLabels[user.role] }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Member Since
                            </div>
                            <div class="text-sm">
                                {{
                                    new Date(
                                        user.created_at,
                                    ).toLocaleDateString()
                                }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Last Updated
                            </div>
                            <div class="text-sm">
                                {{
                                    new Date(
                                        user.updated_at,
                                    ).toLocaleDateString()
                                }}
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Programs Created -->
            <Card v-if="user.created_programs?.length">
                <CardHeader>
                    <CardTitle>Programs Created</CardTitle>
                    <CardDescription>
                        Programs created by this user
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Name</TableHead>
                                <TableHead>Type</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Created</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="program in user.created_programs"
                                :key="program.id"
                            >
                                <TableCell>
                                    <Link
                                        :href="
                                            route('programs.show', program.id)
                                        "
                                        class="font-medium hover:underline"
                                    >
                                        {{ program.name }}
                                    </Link>
                                </TableCell>
                                <TableCell>
                                    <Badge variant="outline">
                                        {{ program.type }}
                                    </Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge>{{ program.status }}</Badge>
                                </TableCell>
                                <TableCell>
                                    {{
                                        new Date(
                                            program.created_at,
                                        ).toLocaleDateString()
                                    }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Hosted Programs -->
            <Card v-if="user.hosted_programs?.length">
                <CardHeader>
                    <CardTitle>Hosted Programs</CardTitle>
                    <CardDescription>
                        Programs where this user is a host/DJ
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Name</TableHead>
                                <TableHead>Type</TableHead>
                                <TableHead>Status</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="program in user.hosted_programs"
                                :key="program.id"
                            >
                                <TableCell>
                                    <Link
                                        :href="
                                            route('programs.show', program.id)
                                        "
                                        class="font-medium hover:underline"
                                    >
                                        {{ program.name }}
                                    </Link>
                                </TableCell>
                                <TableCell>
                                    <Badge variant="outline">
                                        {{ program.type }}
                                    </Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge>{{ program.status }}</Badge>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <!-- Schedules Created -->
            <Card v-if="user.created_schedules?.length">
                <CardHeader>
                    <CardTitle>Schedules Created</CardTitle>
                    <CardDescription>
                        Schedules created by this user
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="text-sm text-muted-foreground">
                        {{ user.created_schedules.length }} schedule(s) created
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Delete Confirmation Dialog -->
        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Are you sure?</AlertDialogTitle>
                    <AlertDialogDescription>
                        This will delete "{{ user.name }}". This action cannot
                        be undone.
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
