<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// Recibimos el evento a editar, más los catálogos
const props = defineProps({
    evento: Object,
    categorias: Array,
    sedes: Array
});

// Función para que la fecha se vea bien en el input datetime-local
const formatDateTime = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toISOString().slice(0, 16);
};

// Inicializamos el formulario CON los datos del evento
const form = useForm({
    event_name: props.evento.event_name,
    event_date: formatDateTime(props.evento.event_date),
    event_max_capacity: props.evento.event_max_capacity,
    event_speaker_name: props.evento.event_speaker_name,
    categoria_id: props.evento.categoria_id,
    fk_venue_event: props.evento.fk_venue_event,
    codigo_barras: props.evento.codigo_barras,
    event_is_virtual: props.evento.event_is_virtual === 1 || props.evento.event_is_virtual === true,
});

// Enviamos por método PUT (Actualizar)
const submit = () => {
    // Nota: Usamos id_event porque así se llama tu llave primaria en la BD
    form.put(route('eventos.update', props.evento.id_event));
};
</script>

<template>
    <AppLayout title="Editar Evento">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Evento: {{ evento.event_name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    
                    <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nombre del Evento</label>
                            <input v-model="form.event_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha</label>
                            <input v-model="form.event_date" type="datetime-local" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacidad Máxima</label>
                            <input v-model="form.event_max_capacity" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre del Ponente</label>
                            <input v-model="form.event_speaker_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Código de Barras</label>
                            <input v-model="form.codigo_barras" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select v-model="form.categoria_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option disabled value="">Seleccione una categoría</option>
                                <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sede</label>
                            <select v-model="form.fk_venue_event" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option disabled value="">Seleccione una sede</option>
                                <option v-for="sede in sedes" :key="sede.id_venue" :value="sede.id_venue">{{ sede.venue_name }}</option>
                            </select>
                        </div>

                        <div class="col-span-2 flex items-center">
                            <input v-model="form.event_is_virtual" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-600">¿Es un evento virtual?</span>
                        </div>

                        <div class="col-span-2 flex justify-end gap-4 mt-4">
                            <Link :href="route('eventos.index')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancelar
                            </Link>
                            <button type="submit" :disabled="form.processing" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50">
                                Actualizar Evento
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </AppLayout>
</template>