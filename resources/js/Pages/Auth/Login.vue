<script setup>
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { inject, onMounted } from "vue";
import { toast } from "vue-sonner";
import InputError from "@/components/InputError.vue";
import AuthenticationCardLogo from "@/Components/LogoRedirect.vue";
import { Button } from "@/components/ui/button";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/Components/ui/card";
import { Checkbox } from "@/Components/ui/checkbox";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Toaster } from "@/Components/ui/sonner";
import { useSeoMetaTags } from "@/composables/useSeoMetaTags.js";
import "vue-sonner/style.css";

const props = defineProps({
    canResetPassword: Boolean,
    status: String,
});

const page = usePage();
const route = inject("route");

// Form state
const form = useForm({
    email: "",
    password: "",
    remember: false,
});

// Methods
function handleLogin() {
    form.transform((data) => ({
        ...data,
        remember: data.remember ? "on" : "",
    })).post(route("login"), {
        onFinish: () => form.reset("password"),
    });
}

// Lifecycle
onMounted(() => {
    if (page.props.flash.error) {
        toast.error(page.props.flash.error);
    }

    if (page.props.flash.success) {
        toast.success(page.props.flash.success);
    }
});

// SEO
useSeoMetaTags({
    title: "Log in",
});
</script>

<template>
    <Toaster position="top-center" />

    <div
        class="flex min-h-screen flex-col items-center justify-center p-6"
    >
        <Card class="mx-auto w-[420px] max-w-full">
            <CardHeader>
                <CardTitle class="flex flex-col items-center gap-3">
                    <AuthenticationCardLogo />
                    <span class="desk-wordmark text-base">HILL <em>TOP</em> FM</span>
                </CardTitle>
                <CardDescription class="text-center text-sm font-bold uppercase tracking-wide text-foreground">
                    Station desk
                </CardDescription>
            </CardHeader>

            <CardContent>
                <!-- Status Message -->
                <div
                    v-if="status"
                    class="mb-4 text-sm font-medium text-green-600"
                >
                    {{ status }}
                </div>

                <div
                    v-if="page.props.flash?.error"
                    class="mb-4 text-sm font-medium text-red-600"
                >
                    {{ page.props.flash.error }}
                </div>

                <!-- Login Form -->
                <form @submit.prevent="handleLogin" class="space-y-4">
                    <div class="grid gap-4">
                        <!-- Email -->
                        <div class="grid gap-2">
                            <Label for="email">Email</Label>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                placeholder="name@example.com"
                                required
                                autofocus
                                autocomplete="username"
                            />
                            <InputError :message="form.errors.email" />
                        </div>

                        <!-- Password -->
                        <div class="grid gap-2">
                            <div class="flex items-center justify-between">
                                <Label for="password">Password</Label>
                                <Link
                                    v-if="canResetPassword"
                                    :href="route('password.request')"
                                    class="text-sm text-muted-foreground hover:text-primary hover:underline underline-offset-4"
                                >
                                    Forgot password?
                                </Link>
                            </div>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                autocomplete="current-password"
                            />
                            <InputError :message="form.errors.password" />
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="remember"
                                v-model:checked="form.remember"
                                name="remember"
                            />
                            <label
                                for="remember"
                                class="text-sm text-muted-foreground"
                            >
                                Remember me
                            </label>
                        </div>

                        <Button
                            type="submit"
                            class="w-full"
                            :class="{
                                'opacity-75': form.processing,
                            }"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? "Signing in..." : "Sign in" }}
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
