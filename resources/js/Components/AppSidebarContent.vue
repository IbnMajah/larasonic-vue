<script setup>
import { Icon } from "@iconify/vue";
import { Link, usePage } from "@inertiajs/vue3";
import { computed, inject } from "vue";
import {
    SidebarContent,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from "@/Components/ui/sidebar";

const route = inject("route");
const page = usePage();

const userRole = computed(() => page.props.auth?.user?.role || "dj_host");

// Define which routes each role can access
const rolePermissions = {
    super_admin: {
        // All access
        programs: true,
        schedules: true,
        calendar: true,
        advertisements: true,
        banners: true,
        social_media_links: true,
        messages: true,
        track_requests: true,
        users: true,
    },
    station_manager: {
        // All access (limited user management)
        programs: true,
        schedules: true,
        calendar: true,
        advertisements: true,
        banners: true,
        social_media_links: true,
        messages: true,
        track_requests: true,
        users: true,
    },
    program_director: {
        programs: true,
        schedules: true,
        calendar: true,
        advertisements: false,
        banners: false,
        social_media_links: true,
        messages: true,
        track_requests: true,
        users: false,
    },
    dj_host: {
        programs: true, // View only
        schedules: true, // View only
        calendar: true, // View only
        advertisements: false,
        banners: false,
        social_media_links: true, // View only
        messages: true,
        track_requests: true,
        users: false,
    },
    sales_manager: {
        programs: false,
        schedules: false,
        calendar: false,
        advertisements: true,
        banners: true,
        social_media_links: false,
        messages: false,
        track_requests: false,
        users: false,
    },
    content_manager: {
        programs: false,
        schedules: false,
        calendar: false,
        advertisements: true, // View only
        banners: true,
        social_media_links: true,
        messages: false,
        track_requests: false,
        users: false,
    },
};

function canAccess(routeName) {
    const permissions =
        rolePermissions[userRole.value] || rolePermissions.dj_host;

    // Map route names to permission keys
    const routeMap = {
        "programs.index": "programs",
        "schedules.index": "schedules",
        "schedules.calendar": "calendar",
        "advertisements.index": "advertisements",
        "banners.index": "banners",
        "social-media-links.index": "social_media_links",
        "messages.index": "messages",
        "track-requests.index": "track_requests",
        "users.index": "users",
    };

    const permissionKey = routeMap[routeName];
    return permissionKey ? permissions[permissionKey] : true; // Default to true for routes not in map (like dashboard, settings)
}

const navigationConfig = [
    {
        label: "Main",
        items: [
            {
                name: "Dashboard",
                icon: "lucide:layout-dashboard",
                route: "dashboard",
            },
        ],
    },
    {
        label: "Program Management",
        items: [
            {
                name: "Programs",
                icon: "lucide:radio",
                route: "programs.index",
            },
            {
                name: "Schedules",
                icon: "lucide:calendar",
                route: "schedules.index",
            },
            {
                name: "Calendar",
                icon: "lucide:calendar-days",
                route: "schedules.calendar",
            },
        ],
    },
    {
        label: "Content & Advertising",
        items: [
            {
                name: "Advertisements",
                icon: "lucide:megaphone",
                route: "advertisements.index",
            },
            {
                name: "Banners",
                icon: "lucide:image",
                route: "banners.index",
            },
            {
                name: "Social Media Links",
                icon: "lucide:share-2",
                route: "social-media-links.index",
            },
        ],
    },
    {
        label: "Listener Interactions",
        items: [
            {
                name: "Messages",
                icon: "lucide:mail",
                route: "messages.index",
                external: false,
            },
            {
                name: "Track Requests",
                icon: "lucide:music",
                route: "track-requests.index",
            },
            // {
            //     name: "Program Favorites",
            //     icon: "lucide:heart",
            //     href: "/admin/program-favorites",
            //     external: false,
            // },
        ],
    },
    {
        label: "System",
        items: [
            {
                name: "Users",
                icon: "lucide:users",
                route: "users.index",
            },
            {
                name: "Settings",
                icon: "lucide:settings",
                route: "profile.show",
            },
        ],
    },
];

// Filter navigation config based on role
const filteredNavigationConfig = computed(() => {
    return navigationConfig
        .map((group) => ({
            ...group,
            items: group.items.filter(
                (item) =>
                    !item.route || canAccess(item.route),
            ),
        }))
        .filter((group) => group.items.length > 0);
});

function renderLink(item) {
    if (item.external) {
        return {
            is: "a",
            href: item.href || route(item.route),
            target: "_blank",
            rel: "noopener noreferrer",
        };
    }
    if (item.href) {
        return {
            is: Link,
            href: item.href,
        };
    }
    return {
        is: Link,
        href: route(item.route),
    };
}
</script>

<template>
    <SidebarContent>
        <SidebarGroup
            v-for="(group, index) in filteredNavigationConfig"
            :key="index"
            :class="group.class"
        >
            <SidebarGroupLabel v-if="group.label">
                {{ group.label }}
            </SidebarGroupLabel>
            <SidebarMenu>
                <SidebarMenuItem
                    v-for="item in group.items"
                    :key="item.name"
                    :class="{
                        'desk-nav-active':
                            !item.external &&
                            (item.route
                                ? route().current(item.route)
                                : item.href && $page.url.startsWith(item.href)),
                    }"
                >
                    <SidebarMenuButton as-child>
                        <component
                            v-bind="renderLink(item)"
                            :is="item.external ? 'a' : Link"
                            :prefetch="!item.external"
                        >
                            <Icon :icon="item.icon" />
                            {{ item.name }}
                        </component>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarGroup>
    </SidebarContent>
</template>
