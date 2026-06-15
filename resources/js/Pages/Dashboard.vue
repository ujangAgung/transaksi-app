<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue'

import InputText from 'primevue/inputtext'
import Button from 'primevue/button'
import {utils, write} from 'xlsx'
import { saveAs } from 'file-saver'

const props = defineProps({
    months: Array,
    data: Object,
    filters: Object
})
console.log('props', props);

const form = reactive({
  start_month: props.filters.start_month ?? '',
  end_month: props.filters.end_month ?? ''
})

const submit = () => {
  router.get(route('dashboard'), {
    start_month: form.start_month,
    end_month: form.end_month
  }, {
    preserveState: true,
    replace: true
  })
}

// const exportExcel = () => {
//     // console.log('naon', props.value);
//     console.log('naon2', props.data.Salary);
//     return
//     // 1. mapping data (rapikan kolom)
//     const exportData = props.value.data.map(item => ({
//         Kategori: item.category,
//         Bulan: item.bulan,
//         Amount: Number(item.amount)
//     }))

//     // 2. buat worksheet
//     const worksheet = XLSX.utils.json_to_sheet(exportData)

//     // 3. buat workbook
//     const workbook = XLSX.utils.book_new()
//     XLSX.utils.book_append_sheet(workbook, worksheet, 'Laporan')

//     // 4. convert ke buffer
//     const excelBuffer = XLSX.write(workbook, {
//         bookType: 'xlsx',
//         type: 'array'
//     })

//     // 5. download file
//     const blob = new Blob([excelBuffer], {
//         type: 'application/octet-stream'
//     })

//     saveAs(blob, `laporan-transaksi.xlsx`)
// }

const exportExcel = () => {
    // 1. Buat header row: ['Category', '2026-01', '2026-02', ...]
    const headerRow = ['Category', ...props.months]

    // 2. Buat data rows dari tiap category
    const dataRows = Object.entries(props.data).map(([category, monthsData]) => {
        const row = [category]
        props.months.forEach(m => {
        row.push(Number(monthsData[m] ?? 0))
        })
        return row
    })

    // 3. Gabungkan jadi array of arrays
    const wsData = [headerRow, ...dataRows]

    // 4. Buat worksheet & workbook
    const ws = utils.aoa_to_sheet(wsData)
    const wb = utils.book_new()
    utils.book_append_sheet(wb, ws, 'Report')

    // 5. Export
    const excelBuffer = write(wb, { bookType: 'xlsx', type: 'array' })
    const blob = new Blob([excelBuffer], {
        type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    })
    saveAs(blob, 'report.xlsx')
}

</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Laporan Profit / Loss
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden"
                >
                    <div class="flex gap-3 mb-4">

                    <InputText
                        v-model="form.start_month"
                        type="month"
                        placeholder="Bulan awal"
                    />

                    <InputText
                        v-model="form.end_month"
                        type="month"
                        placeholder="Bulan akhir"
                    />

                    <Button label="Filter" icon="pi pi-search" @click="submit" />

                    </div>
                    <div class="p-6">
                        <Button
                        label="Export Excel"
                        icon="pi pi-file-excel"
                        class="p-button-success mb-5"
                        @click="exportExcel"
                        />
                        <table class="w-full border border-gray-300 text-sm">
                            <thead class="bg-green-500">
                                <tr>
                                    <th class="border p-2">Category</th>

                                    <th
                                        v-for="m in months"
                                        :key="m"
                                        class="border p-2"
                                    >
                                        {{ m }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(monthsData, category) in data"
                                    :key="category"
                                >
                                    <td class="border p-2 font-bold">
                                        {{ category }}
                                    </td>

                                    <td
                                        v-for="m in months"
                                        :key="m"
                                        class="border p-2 text-right"
                                    >
                                        {{ monthsData[m] ?? 0 }}
                                    </td>
                                </tr>
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
