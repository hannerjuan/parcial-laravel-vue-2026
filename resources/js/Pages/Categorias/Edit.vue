<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    categoria: Object,
});

const form = useForm({
    nombre: props.categoria.nombre,
    prioridad: props.categoria.prioridad,
    // Convertimos el 1 o 0 de la base de datos a un true o false para el checkbox
    estado: props.categoria.estado === 1 || props.categoria.estado === true, 
});

const submit = () => {
    form.put(route('categorias-web.update', props.categoria.id));
};
</script>

<template>
    <AppLayout title="Editar Categoría">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Categoría: {{ categoria.nombre }}</h2>
        </template>
        <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-6">
            
            <form @submit.prevent="submit" class="flex flex-col gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input v-model="form.nombre" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Prioridad</label>
                    <input v-model="form.prioridad" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                </div>
                <div class="flex items-center mt-2">
                    <input v-model="form.estado" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500">
                    <span class="ml-2 text-sm text-gray-600">Categoría Activa</span>
                </div>
                <div class="flex justify-end gap-4 mt-4">
                    <Link :href="route('categorias-web.index')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancelar</Link>
                    <button type="submit" :disabled="form.processing" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Actualizar</button>
                </div>
            </form>

        </div></div></div>
    </AppLayout>
</template>