<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3'; // Importamos Link para navegar y router para eliminar

// Recibimos los datos que nos mandó la ruta de Laravel
defineProps({
    eventos: Array,
});

// Función para confirmar y eliminar un evento
const eliminarEvento = (id) => {
    if (confirm('¿Estás seguro de que deseas eliminar este evento permanentemente?')) {
        // Hacemos una petición DELETE a la ruta que creamos en web.php
        router.delete(route('eventos.destroy', id));
    }
};
</script>

<template>
    <AppLayout title="Eventos">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Listado de Eventos
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    
                    <div class="flex justify-end mb-4">
                        <Link :href="route('eventos.create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block">
                            Crear Nuevo Evento
                        </Link>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sede</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="evento in eventos" :key="evento.id_event">
                                <td class="px-6 py-4 whitespace-nowrap">{{ evento.event_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ new Date(evento.event_date).toLocaleDateString() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ evento.categoria?.nombre || 'Sin categoría' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ evento.venue?.venue_name || 'Sin sede' }}</td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    
                                    <Link :href="route('eventos.edit', evento.id_event)" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                        Editar
                                    </Link>
                                    
                                    <button @click="eliminarEvento(evento.id_event)" class="text-red-600 hover:text-red-900 font-bold">
                                        Eliminar
                                    </button>
                                    
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </AppLayout>
</template>