<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({
    categorias: Array,
});

const eliminarCategoria = (id) => {
    if (confirm('¿Estás seguro de eliminar esta categoría? Si tiene eventos asociados podría dar error si no configuraste eliminación en cascada.')) {
        router.delete(route('categorias-web.destroy', id));
    }
};
</script>

<template>
    <AppLayout title="Categorías">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestión de Categorías
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    
                    <div class="flex justify-end mb-4">
                        <Link :href="route('categorias-web.create')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block">
                            Crear Nueva Categoría
                        </Link>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prioridad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="categoria in categorias" :key="categoria.id">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ categoria.id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium">{{ categoria.nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ categoria.prioridad }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="categoria.estado" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activa</span>
                                    <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactiva</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    <Link :href="route('categorias-web.edit', categoria.id)" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                        Editar
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </AppLayout>
</template>