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
import Calendar from 'primevue/calendar'
import Checkbox from 'primevue/checkbox'

const props = defineProps({
    title: String,
    transactions: Array,
    masterChart: Array
})
console.log('pros', props);

const page = usePage()

const errors = computed(() => page.props.errors)

const form = useForm({
    id: null,
    tanggal_transaksi: null,
    master_chart_id: null,
    desc: '',
    is_debit: false,
    nilai: 0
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
    form.tanggal_transaksi = data.tanggal_transaksi
    form.master_chart_id = data.master_chart_id
    form.desc = data.desc
    form.is_debit = data.is_debit
    form.nilai = data.nilai
    isModal.value = true
}

const save = () => {
    if (isEdit.value) {
        form.put(`/transaction/${form.id}`, {
            onSuccess: () => {
                form.reset()
                isModal.value = false
            }
        })
    } else {
        form.post('/transaction', {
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

    router.delete(`/transaction/${e.id}`, {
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
                Transactions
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
                        <DataTable :value="props.transactions" tableStyle="min-width: 50rem">
                            <Column field="tanggal_transaksi" header="Tanggal" />
                            <Column header="COA Kode">
                                <template #body="{ data }">
                                    {{ data.master_chart?.kode }}
                                </template>
                            </Column>
                            <Column header="COA Name">
                                <template #body="{ data }">
                                    {{ data.master_chart?.nama }}
                                </template>
                            </Column>
                            <Column field="desc" header="Desc"></Column>
                            <Column header="Debit">
                                <template #body="{ data }">
                                    {{ data.is_debit == true ? data.nilai : 0 }}
                                </template>
                            </Column>
                            <Column header="Credit">
                                <template #body="{ data }">
                                    {{ data.is_debit == false ? data.nilai : 0 }}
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
                <label>Tanggal</label>
                <br>
                <Calendar v-model="form.tanggal_transaksi" dateFormat="dd-mm-yy" />
            </div>
            <div>
                <label>Master Chart</label>
                <Dropdown
                    v-model="form.master_chart_id"
                    :options="masterChart"
                    optionLabel="nama"
                    optionValue="id"
                    placeholder="Pilih Master Chart"
                    class="w-full"
                />
            </div>
            <div>
                <label>Deskripsi</label>
                <InputText v-model="form.desc" class="w-full" />
            </div>
            <div class="flex items-center gap-2">
                <Checkbox v-model="form.is_debit" :binary="true" />
                <label>Is Debit</label>
            </div>
            <div>
                <label>Nilai</label>
                <InputText v-model="form.nilai" type="number" class="w-full" />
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
