<script setup>
import { useForm } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import { inject } from "vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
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
    availableRoles: Object,
});

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    role: "dj_host",
});

function submit() {
    form.post(route("users.store"));
}
</script>

<template>
    <AppLayout title="Create User">
        <template #header>
            <h2 class="text-xl font-semibold leading-tight">Create User</h2>
        </template>

        <div class="max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-4">
                    <div>
                        <Label for="name">Full Name *</Label>
                        <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Enter full name"
                        />
                        <InputError :message="form.errors.name" />
                    </div>

                    <div>
                        <Label for="email">Email Address *</Label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="email@example.com"
                        />
                        <InputError :message="form.errors.email" />
                    </div>

                    <div>
                        <Label for="role">Role *</Label>
                        <Select v-model="form.role" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Select role" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="(label, value) in availableRoles"
                                    :key="value"
                                    :value="value"
                                >
                                    {{ label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.role" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="password">Password *</Label>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                placeholder="Min. 8 characters"
                            />
                            <p class="text-sm text-muted-foreground mt-1">
                                Minimum 8 characters
                            </p>
                            <InputError :message="form.errors.password" />
                        </div>

                        <div>
                            <Label for="password_confirmation"
                                >Confirm Password *</Label
                            >
                            <Input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                required
                                placeholder="Confirm password"
                            />
                            <InputError
                                :message="form.errors.password_confirmation"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>Create User</span>
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        :href="route('users.index')"
                        as="a"
                    >
                        Cancel
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
