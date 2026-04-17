<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    nombre: '',
    prioridad: 1,
    estado: true, // Por defecto la creamos activa
});

const submit = () => {
    form.post(route('categorias-web.store'));
};
</script>

<template>
    <AppLayout title="Crear Categoría">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nueva Categoría</h2>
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
                    <input v-model="form.estado" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-600">Categoría Activa</span>
                </div>
                <div class="flex justify-end gap-4 mt-4">
                    <Link :href="route('categorias-web.index')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancelar</Link>
                    <button type="submit" :disabled="form.processing" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>
                </div>
            </form>

        </div></div></div>
    </AppLayout>
</template>