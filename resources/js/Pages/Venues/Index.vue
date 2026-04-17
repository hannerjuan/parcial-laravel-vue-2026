<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({
    venues: Array,
});

const eliminarVenue = (id) => {
    if (confirm('¿Estás seguro de eliminar esta sede?')) {
        router.delete(route('venues-web.destroy', id));
    }
};
</script>

<template>
    <AppLayout title="Sedes">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestión de Sedes (Venues)</h2>
        </template>
        <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-6">
            
            <div class="flex justify-end mb-4">
                <Link :href="route('venues-web.create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Crear Nueva Sede
                </Link>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacidad Máxima</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="venue in venues" :key="venue.id_venue">
                        <td class="px-6 py-4 whitespace-nowrap font-medium">{{ venue.venue_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ venue.venue_address }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ venue.venue_max_capacity }} personas</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <Link :href="route('venues-web.edit', venue.id_venue)" class="text-indigo-600 hover:text-indigo-900 font-bold">Editar</Link>
                            <button @click="eliminarVenue(venue.id_venue)" class="text-red-600 hover:text-red-900 font-bold">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div></div></div>
    </AppLayout>
</template>