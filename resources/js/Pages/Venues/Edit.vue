<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ venue: Object });

const form = useForm({
    venue_name: props.venue.venue_name,
    venue_address: props.venue.venue_address,
    venue_max_capacity: props.venue.venue_max_capacity,
});

const submit = () => {
    form.put(route('venues-web.update', props.venue.id_venue));
};
</script>

<template>
    <AppLayout title="Editar Sede">
        <template #header><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Sede: {{ venue.venue_name }}</h2></template>
        <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-xl sm:rounded-lg p-6">
            <form @submit.prevent="submit" class="flex flex-col gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre de la Sede</label>
                    <input v-model="form.venue_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dirección</label>
                    <input v-model="form.venue_address" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Capacidad Máxima</label>
                    <input v-model="form.venue_max_capacity" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div class="flex justify-end gap-4 mt-4">
                    <Link :href="route('venues-web.index')" class="bg-gray-300 px-4 py-2 rounded font-bold">Cancelar</Link>
                    <button type="submit" :disabled="form.processing" class="bg-green-500 text-white px-4 py-2 rounded font-bold">Actualizar</button>
                </div>
            </form>
        </div></div></div>
    </AppLayout>
</template>