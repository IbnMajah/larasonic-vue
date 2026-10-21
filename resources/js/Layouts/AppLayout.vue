<script setup>
import AppSidebarContent from '@/components/AppSidebarContent.vue'
import AppTeamManager from '@/components/AppTeamManager.vue'
import AppUserManager from '@/components/AppUserManager.vue'
import {
  Sidebar,
  SidebarFooter,
  SidebarHeader,
  SidebarInset,
} from '@/components/ui/sidebar'
import SidebarMenu from '@/components/ui/sidebar/SidebarMenu.vue'
import SidebarMenuItem from '@/components/ui/sidebar/SidebarMenuItem.vue'
import SidebarProvider from '@/components/ui/sidebar/SidebarProvider.vue'
import SidebarTrigger from '@/components/ui/sidebar/SidebarTrigger.vue'
import { Toaster } from '@/components/ui/sonner'
import { Link } from '@inertiajs/vue3'
import { useSeoMetaTags } from '@/composables/useSeoMetaTags.js'
import 'vue-sonner/style.css'

const props = defineProps({
  title: String,
})

useSeoMetaTags({
  title: props.title,
})
</script>

<template>
  <div>
    <Toaster position="top-center" />
    <SidebarProvider>
      <Sidebar collapsible="icon">
        <SidebarHeader>
          <Link href="/dashboard" class="desk-brand">
            <img src="/images/logo.jpeg" alt="HillTop FM" />
            <span class="desk-brand-copy">
              <strong>104.7</strong>
              <span class="desk-wordmark">HILL <em>TOP</em> FM</span>
            </span>
          </Link>
          <SidebarMenu>
            <SidebarMenuItem>
              <AppTeamManager
                v-if="$page.props?.jetstream?.hasTeamFeatures"
              />
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarHeader>

        <AppSidebarContent />

        <SidebarFooter>
          <SidebarMenu>
            <SidebarMenuItem>
              <AppUserManager />
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarFooter>
      </Sidebar>

      <SidebarInset class="bg-transparent">
        <div class="desk-frame">
          <header class="desk-titlebar">
            <SidebarTrigger />
            <h1>{{ title }}</h1>
            <span class="desk-lights" aria-hidden="true"><i /><i /><i /></span>
          </header>
          <div class="flex flex-1 flex-col gap-4 p-4">
            <slot />
          </div>
        </div>
      </SidebarInset>
    </SidebarProvider>
  </div>
</template>
