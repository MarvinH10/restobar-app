<script setup lang="ts">
import CompanyController from '@/actions/App/Http/Controllers/CompanyController';
import { Head, Form } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import ConfigurationLayout from '@/layouts/configuration/Layout.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { type BreadcrumbItem } from '@/types';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Configuración de la empresa',
        href: "/settings/company",
    },
];

// Datos por defecto para timezones comunes
const timezones = [
    { value: 'America/Lima', label: 'Lima (UTC-5)' },
    { value: 'America/New_York', label: 'Nueva York (UTC-5/-4)' },
    { value: 'America/Mexico_City', label: 'Ciudad de México (UTC-6/-5)' },
    { value: 'America/Argentina/Buenos_Aires', label: 'Buenos Aires (UTC-3)' },
    { value: 'America/Santiago', label: 'Santiago (UTC-4/-3)' },
    { value: 'Europe/Madrid', label: 'Madrid (UTC+1/+2)' },
];

// Datos por defecto para monedas comunes
const currencies = [
    { value: 'PEN', label: 'Sol Peruano (PEN)' },
    { value: 'USD', label: 'Dólar Americano (USD)' },
    { value: 'EUR', label: 'Euro (EUR)' },
    { value: 'CLP', label: 'Peso Chileno (CLP)' },
    { value: 'ARS', label: 'Peso Argentino (ARS)' },
    { value: 'MXN', label: 'Peso Mexicano (MXN)' },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">

        <Head title="Configuración de la empresa" />

        <ConfigurationLayout>
            <div class="flex flex-col space-y-8">
                <HeadingSmall title="Información de la empresa"
                    description="Actualiza los datos básicos de tu empresa" />

                <Form v-bind="CompanyController.update.form(1)" class="space-y-6"
                    v-slot="{ errors, processing, recentlySuccessful }">
                    <!-- Información básica -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="grid gap-2">
                            <Label for="name">Nombre comercial *</Label>
                            <Input id="name" class="mt-1 block w-full" name="name" required autocomplete="organization"
                                placeholder="Nombre comercial de la empresa" />
                            <InputError class="mt-2" :message="errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="business_name">Razón social *</Label>
                            <Input id="business_name" class="mt-1 block w-full" name="business_name" required
                                placeholder="Razón social completa" />
                            <InputError class="mt-2" :message="errors.business_name" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="grid gap-2">
                            <Label for="ruc">RUC *</Label>
                            <Input id="ruc" class="mt-1 block w-full" name="ruc" required maxlength="11"
                                placeholder="12345678901" />
                            <InputError class="mt-2" :message="errors.ruc" />
                            <p class="text-xs text-muted-foreground">Registro Único de Contribuyentes (11 dígitos)</p>
                        </div>

                        <div class="grid gap-2">
                            <Label for="email">Correo electrónico</Label>
                            <Input id="email" type="email" class="mt-1 block w-full" name="email" autocomplete="email"
                                placeholder="empresa@ejemplo.com" />
                            <InputError class="mt-2" :message="errors.email" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="address">Dirección</Label>
                        <Input id="address" class="mt-1 block w-full" name="address"
                            placeholder="Dirección completa de la empresa" />
                        <InputError class="mt-2" :message="errors.address" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="phone">Teléfono</Label>
                        <Input id="phone" type="tel" class="mt-1 block w-full" name="phone" maxlength="20"
                            placeholder="+51 999 999 999" />
                        <InputError class="mt-2" :message="errors.phone" />
                    </div>

                    <!-- Configuración regional -->
                    <div class="pt-6">
                        <HeadingSmall title="Configuración regional"
                            description="Ajusta la zona horaria y moneda de tu empresa" />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div class="grid gap-2">
                                <Label for="timezone">Zona horaria</Label>
                                <select id="timezone" name="timezone"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                                    <option value="">Selecciona una zona horaria</option>
                                    <option v-for="timezone in timezones" :key="timezone.value" :value="timezone.value">
                                        {{ timezone.label }}
                                    </option>
                                </select>
                                <InputError class="mt-2" :message="errors.timezone" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="currency">Moneda</Label>
                                <select id="currency" name="currency"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                                    <option value="">Selecciona una moneda</option>
                                    <option v-for="currency in currencies" :key="currency.value"
                                        :value="currency.value">
                                        {{ currency.label }}
                                    </option>
                                </select>
                                <InputError class="mt-2" :message="errors.currency" />
                            </div>
                        </div>
                    </div>

                    <!-- Logo de la empresa -->
                    <div class="pt-6">
                        <HeadingSmall title="Logo de la empresa"
                            description="Sube el logo que representará tu empresa" />

                        <div class="grid gap-4 mt-6">
                            <div class="grid gap-2">
                                <Label for="logo">Logo</Label>
                                <Input id="logo" type="file" class="mt-1 block w-full" name="logo" accept="image/*" />
                                <InputError class="mt-2" :message="errors.logo" />
                                <p class="text-xs text-muted-foreground">
                                    Formatos aceptados: JPG, PNG, SVG. Tamaño máximo: 2MB
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex items-center gap-4 pt-6 border-t">
                        <Button :disabled="processing" data-test="update-company-button">
                            Guardar cambios
                        </Button>

                        <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                            <p v-show="recentlySuccessful" class="text-sm text-green-600 dark:text-green-400">
                                Configuración guardada correctamente.
                            </p>
                        </Transition>
                    </div>
                </Form>
            </div>
        </ConfigurationLayout>
    </AppLayout>
</template>