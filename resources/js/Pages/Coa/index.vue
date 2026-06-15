<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button'
import { Head } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3'
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3'
import Dialog from 'primevue/dialog'
import InputText from 'primevue/inputtext'

const props = defineProps({
    title: String,
    coa: Array
})

const form = useForm({
    id: null,
    nama: ''
})

const isModal = ref(false)
const isEdit = ref(false)

const openAdd = () => {
    isEdit.value = false
    form.reset()
    isModal.value = true
}

const openEdit = (data) => {
    isEdit.value = true
    form.id = data.id
    form.nama = data.nama
    isModal.value = true
}

const save = () => {
    if (isEdit.value) {
        form.put(`/coa/${form.id}`, {
            onSuccess: () => {
                form.reset()
                isModal.value = false
            }
        })
    } else {
        form.post('/coa', {
            onSuccess: () => {
                form.reset()
                isModal.value = false
            }
        })
    }
}

const hapusData = (e) => {
    if (!confirm('Yakin hapus data?')) {
        return
    }

    router.delete(`/coa/${e.id}`, {
        onSuccess: () => {
            console.log('Berhasil dihapus')
        }
    })
}

</script>

<template>
    <Head :title="$props.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                COA
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden shadow-sm sm:rounded-lg"
                >
                    <div class="my-2">
                        <Button label="Tambah" @click="openAdd"/>
                    </div>
                    <div class="overflow-x-auto">
                        <DataTable :value="props.coa" tableStyle="min-width: 50rem">
                            <Column field="nama" header="Nama"></Column>
                            <Column header="Aksi">
                                <template #body="{ data }">
                                    <div class="flex gap-2">
                                        <button
                                            class="px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
                                            @click="openEdit(data)"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600"
                                            @click="hapusData(data)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </template>
                            </Column>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
    <Dialog
        v-model:visible="isModal"
        :header="isEdit ? 'Edit COA' : 'Tambah COA'"
        modal
        :style="{ width: '30rem' }"
    >

        <div class="flex flex-col gap-4">
            <div>
                <label>Nama</label>
                <InputText v-model="form.nama" class="w-full" />
            </div>
        </div>

        <template #footer>
            <Button
                label="Cancel"
                severity="secondary"
                @click="isModal = false"
            />

            <Button
                :label="isEdit ? 'Update' : 'Save'"
                @click="save"
                :loading="form.processing"
            />
        </template>

    </Dialog>
</template>
