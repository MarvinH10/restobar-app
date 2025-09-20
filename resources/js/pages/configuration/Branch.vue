<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import ConfigurationLayout from '@/layouts/configuration/Layout.vue';
import { type BreadcrumbItem } from '@/types';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Configuración de la sucursal',
        href: '/settings/branch',
    },
];

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">

        <Head title="Configuración de la sucursal" />

        <ConfigurationLayout>
            <div class="flex flex-col space-y-6">
                Hola Sucursal
            </div>
        </ConfigurationLayout>
    </AppLayout>
</template>
