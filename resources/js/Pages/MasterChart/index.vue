<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue';

import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button'
import Dialog from 'primevue/dialog'
import InputText from 'primevue/inputtext'
import Dropdown from 'primevue/dropdown'

const props = defineProps({
    title: String,
    masterChart: Array,
    coa: Array
})

const page = usePage()

const errors = computed(() => page.props.errors)

const form = useForm({
    id: null,
    nama: '',
    kode: '',
    coa_id: null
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
    form.kode = data.kode
    form.coa_id = data.coa_id
    isModal.value = true
}

const save = () => {
    if (isEdit.value) {
        form.put(`/master-chart/${form.id}`, {
            onSuccess: () => {
                form.reset()
                isModal.value = false
            }
        })
    } else {
        form.post('/master-chart', {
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

    router.delete(`/master-chart/${e.id}`, {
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
                Master Chart of Account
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
                        <DataTable :value="props.masterChart" tableStyle="min-width: 50rem">
                            <Column field="kode" header="Kode"></Column>
                            <Column field="nama" header="Nama"></Column>
                            <Column header="Kategori">
                                <template #body="{ data }">
                                    {{ data.coa?.nama }}
                                </template>
                            </Column>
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

        <div class="text-center" v-show="errors?.kode">
            <p class="text-red-500">Acakan</p>
        </div>
        <div class="flex flex-col gap-4">
            <div>
                <label>Nama</label>
                <InputText v-model="form.nama" class="w-full" />
            </div>
            <div>
                <label>Kode</label>
                <InputText v-model="form.kode" class="w-full" />
            </div>
            <div>
                <label>COA</label>
                <Dropdown
                    v-model="form.coa_id"
                    :options="coa"
                    optionLabel="nama"
                    optionValue="id"
                    placeholder="Pilih COA"
                    class="w-full"
                />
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
