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
    link: Object,
    programs: Array,
});

const form = useForm({
    program_id: props.link.program_id?.toString() || null,
    platform: props.link.platform,
    url: props.link.url,
    display_name: props.link.display_name || "",
    order: props.link.order || 0,
    status: props.link.status,
});

const platformOptions = [
    { value: "facebook", label: "Facebook" },
    { value: "twitter", label: "Twitter" },
    { value: "instagram", label: "Instagram" },
    { value: "youtube", label: "YouTube" },
    { value: "tiktok", label: "TikTok" },
    { value: "linkedin", label: "LinkedIn" },
    { value: "snapchat", label: "Snapchat" },
    { value: "whatsapp", label: "WhatsApp" },
    { value: "telegram", label: "Telegram" },
    { value: "other", label: "Other" },
];

function submit() {
    form.put(route("social-media-links.update", props.link.id));
}
</script>

<template>
    <AppLayout title="Edit Social Media Link">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight">
                    Edit Social Media Link
                </h2>
                <Button variant="ghost" as-child>
                    <Link :href="route('social-media-links.index')">
                        <Icon icon="lucide:arrow-left" class="h-4 w-4 mr-2" />
                        Back
                    </Link>
                </Button>
            </div>
        </template>

        <div class="max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="space-y-4">
                    <div>
                        <Label for="program_id">Program (Optional)</Label>
                        <Select v-model="form.program_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Select a program (leave empty for station-wide)" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem :value="null">
                                    Station-wide (No Program)
                                </SelectItem>
                                <SelectItem
                                    v-for="program in programs"
                                    :key="program.id"
                                    :value="program.id.toString()"
                                >
                                    {{ program.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p class="text-sm text-muted-foreground mt-1">
                            Leave empty to create a station-wide link
                        </p>
                        <InputError :message="form.errors.program_id" />
                    </div>

                    <div>
                        <Label for="platform">Platform *</Label>
                        <Select v-model="form.platform" required>
                            <SelectTrigger>
                                <SelectValue placeholder="Select platform" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="option in platformOptions"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.platform" />
                    </div>

                    <div>
                        <Label for="url">URL *</Label>
                        <Input
                            id="url"
                            v-model="form.url"
                            type="url"
                            required
                            placeholder="https://example.com/profile"
                        />
                        <InputError :message="form.errors.url" />
                    </div>

                    <div>
                        <Label for="display_name">Display Name (Optional)</Label>
                        <Input
                            id="display_name"
                            v-model="form.display_name"
                            type="text"
                            placeholder="Custom display name"
                        />
                        <p class="text-sm text-muted-foreground mt-1">
                            Leave empty to use platform name
                        </p>
                        <InputError :message="form.errors.display_name" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <Label for="order">Display Order</Label>
                            <Input
                                id="order"
                                v-model.number="form.order"
                                type="number"
                                min="0"
                                placeholder="0"
                            />
                            <InputError :message="form.errors.order" />
                        </div>

                        <div>
                            <Label for="status">Status *</Label>
                            <Select v-model="form.status" required>
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="active"> Active </SelectItem>
                                    <SelectItem value="inactive">
                                        Inactive
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <Button
                        type="button"
                        variant="outline"
                        as-child
                    >
                        <Link :href="route('social-media-links.index')">
                            Cancel
                        </Link>
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Icon
                            v-if="form.processing"
                            icon="lucide:loader-2"
                            class="h-4 w-4 mr-2 animate-spin"
                        />
                        Update Link
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

