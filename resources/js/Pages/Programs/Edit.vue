<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject, ref } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";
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
    program: Object,
    users: Array,
});

const form = useForm({
    name: props.program.name,
    description: props.program.description || "",
    image: null,
    type: props.program.type,
    status: props.program.status,
    host_ids: props.program.hosts?.map((h) => h.id) || [],
    _method: "PUT",
});

function submit() {
    // Ensure host_ids are integers
    const hostIds = form.host_ids
        .map((id) => parseInt(id, 10))
        .filter((id) => !isNaN(id));

    form.transform((data) => ({
        ...data,
        host_ids: hostIds,
    })).post(route("programs.update", props.program.id), {
        forceFormData: true,
    });
}
</script>

<template>
    <AppLayout :title="`Edit ${program.name}`">
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('programs.show', program.id)">
                    <Button variant="ghost" size="icon">
                        <Icon icon="lucide:arrow-left" class="h-4 w-4" />
                    </Button>
                </Link>
                <h2 class="text-xl font-semibold leading-tight">
                    Edit Program
                </h2>
            </div>
        </template>

        <div class="max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-4">
                    <div>
                        <Label for="name">Program Name *</Label>
                        <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Enter program name"
                        />
                        <InputError :message="form.errors.name" />
                    </div>

                    <div>
                        <Label for="description">Description</Label>
                        <Textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            placeholder="Enter program description"
                        />
                        <InputError :message="form.errors.description" />
                    </div>

                    <div>
                        <Label for="image">Program Image</Label>
                        <div class="mt-2 space-y-2">
                            <div
                                v-if="program.image"
                                class="flex items-center gap-4"
                            >
                                <img
                                    :src="`/storage/${program.image}`"
                                    :alt="program.name"
                                    class="h-20 w-20 rounded-lg object-cover"
                                />
                                <div class="text-sm text-muted-foreground">
                                    Current image
                                </div>
                            </div>
                            <Input
                                id="image"
                                type="file"
                                accept="image/*"
                                @input="form.image = $event.target.files[0]"
                            />
                            <p class="text-sm text-muted-foreground">
                                Leave empty to keep current image
                            </p>
                        </div>
                        <InputError :message="form.errors.image" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="type">Type *</Label>
                            <Select v-model="form.type" required>
                                <SelectTrigger>
                                    <SelectValue placeholder="Select type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="live"> Live </SelectItem>
                                    <SelectItem value="pre-recorded">
                                        Pre-recorded
                                    </SelectItem>
                                    <SelectItem value="automated">
                                        Automated
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.type" />
                        </div>

                        <div>
                            <Label for="status">Status *</Label>
                            <Select v-model="form.status" required>
                                <SelectTrigger>
                                    <SelectValue placeholder="Select status" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="active">
                                        Active
                                    </SelectItem>
                                    <SelectItem value="inactive">
                                        Inactive
                                    </SelectItem>
                                    <SelectItem value="archived">
                                        Archived
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>

                    <div>
                        <Label>Hosts/DJs</Label>
                        <div
                            class="mt-2 space-y-2 max-h-48 overflow-y-auto border rounded-md p-4"
                        >
                            <div
                                v-for="user in users"
                                :key="user.id"
                                class="flex items-center space-x-2"
                            >
                                <input
                                    type="checkbox"
                                    :id="`user-${user.id}`"
                                    :value="parseInt(user.id)"
                                    v-model="form.host_ids"
                                    class="rounded border-gray-300 text-primary focus:ring-primary"
                                />
                                <Label
                                    :for="`user-${user.id}`"
                                    class="font-normal cursor-pointer"
                                >
                                    {{ user.name }} ({{ user.email }})
                                </Label>
                            </div>
                            <p
                                v-if="!users.length"
                                class="text-sm text-muted-foreground"
                            >
                                No users available
                            </p>
                        </div>
                        <InputError :message="form.errors.host_ids" />
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>Update Program</span>
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        :href="route('programs.show', program.id)"
                        as="a"
                    >
                        Cancel
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
