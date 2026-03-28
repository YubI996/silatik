<template>
    <Head title="Report Management" />
    <MainLayout title="Report Management">
        <div class="w-full bg-gray-200 p-4 border-gray-300 shadow rounded-lg overflow-hidden">
            <div class="m-8 grid grid-cols-4 gap-4 mb-6" v-if="all_aduan.length">
                <div class="bg-green-200 shadow rounded-lg p-6">
                    <div class="text-blue-900 font-semibold">Aduan Diterima</div>
                    <div class="text-3xl font-bold text-blue-900">{{ all_aduan[0].total }}</div>
                </div>
                <div class="bg-red-200 shadow rounded-lg p-6">
                    <div class="text-blue-900 font-semibold">Menunggu Penugasan</div>
                    <div class="text-3xl font-bold text-blue-900">{{ all_aduan[1].total }}</div>
                </div>
                <div class="bg-yellow-200 shadow rounded-lg p-6">
                    <div class="text-blue-900 font-semibold">Dalam Pengerjaan</div>
                    <div class="text-3xl font-bold text-blue-900">{{ all_aduan[2].total }}</div>
                </div>
                <div class="bg-blue-200 shadow rounded-lg p-6">
                    <div class="text-blue-900 font-semibold">Selesai</div>
                    <div class="text-3xl font-bold text-blue-900">{{ all_aduan[3].total }}</div>
                </div>
            </div>
        </div>
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="tr_request_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxColumnChooser :enabled="false" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn
                    :fixed="true" fixed-position="left"
                    data-field="ms_report_catalog_id" caption="Katalog Aduan">
                    <DxLookup
                        :data-source="report_catalogs"
                        value-expr="ms_report_catalog_id"
                        display-expr="report_name"
                    />
                </DxColumn>
                <DxColumn
                    :fixed="true" fixed-position="left"
                    data-field="ms_object_pelaporan_id" caption="Object Pelaporan">
                    <DxLookup
                        :data-source="object_pelaporan"
                        value-expr="ms_object_pelaporan_id"
                        display-expr="object_pelaporan"
                    />
                </DxColumn>

                <DxColumn data-field="no_ticket" caption="No Ticket" :allowHeaderFiltering="false" />
                <DxColumn data-field="subject" caption="Subject" :allowHeaderFiltering="false" />
                <DxColumn data-field="description" caption="Deskripsi" :allowHeaderFiltering="false" />
                <DxColumn data-field="no_telephone" caption="No Telephone" :allowHeaderFiltering="false" />
                <DxColumn data-field="pelapor" caption="Pelapor" :allowHeaderFiltering="false" />
                <DxColumn data-field="pengawas" caption="Pengawas" :allowHeaderFiltering="false" />
                <DxColumn data-field="anggota" caption="Anggota" :allowHeaderFiltering="false" />
                
                <!-- <DxColumn
                    data-field="status" caption="Status">
                    <DxLookup
                        :data-source="vl_status_desc"
                        value-expr="id"
                        display-expr="status_desc"
                    />
                </DxColumn> -->
                
                <DxColumn data-field="catatan_close" caption="Catatan" :allowHeaderFiltering="false" />
                <DxColumn data-field="status_close" caption="Hasil tindak lanjut" :allowHeaderFiltering="false" />

            </DxDataGrid>
        </div>

    </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { can } from '@/Core/Helpers/permission-check';
import {
    DxColumn,
    DxColumnChooser,
    DxDataGrid,
    DxExport,
    DxHeaderFilter,
    DxFilterRow,
    DxItem,
    DxPager,
    DxPaging,
    DxSelection,
    DxToolbar,
    DxLookup
} from 'devextreme-vue/data-grid';
import { exportDataGrid } from 'devextreme/excel_exporter';

import CustomStore from "devextreme/data/custom_store";
import axios from 'axios';
import { computed } from 'vue';
import BsButton from '@/Components/BsButton.vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { Workbook } from 'exceljs';
import { saveAs } from 'file-saver';
import BsIcon from '@/Components/BsIcon.vue';
import BsIconButton from '@/Components/BsIconButton.vue';

// DEVEXTREME DATAGRID
const datagridRef = ref();
const allMode = ref("page");
const dataGridAction = ref("index");
const btnEditVisible = ref(false);
const btnDeleteVisible = ref(false);
const dataSelected = ref([]);

var itemSelected = computed(() => dataSelected.value.length > 0);

const remoteOperations = ref({
    paging: false,
    filtering: false,
    sorting: false,
});

function isNotEmpty(value) {
    return value !== undefined && value !== null && value !== "";
};

const all_aduan = ref(usePage().props.all_aduan);
const report_catalogs = computed(() => usePage().props.report_catalogs);
const object_pelaporan = computed(() => usePage().props.object_pelaporan);
const vl_status_desc = computed(() => usePage().props.vl_status_desc);
const dataSource = computed(() => usePage().props.report);

function refreshDatagrid() {
    datagridRef.value.instance.refresh();
};

function onExporting(e) {
    const workbook = new Workbook();
    const worksheet = workbook.addWorksheet('Report');
    var fileName = "data-Report"

    exportDataGrid({
        component: e.component,
        worksheet,
        autoFilterEnabled: true,
    }).then(() => {
        workbook.xlsx.writeBuffer().then((buffer) => {
            saveAs(new Blob([buffer], { type: 'application/octet-stream' }), fileName + '.xlsx');
        });
    });

    e.cancel = true;
};

function clearSelection() {
    const dataGrid = datagridRef.value.instance;
    dataGrid.clearSelection();
    dataSelected.value = [];
}

const downloadPDF = async () => {
    try {
        const response = await axios.get('/generate-pdf', {
            responseType: 'blob', // Ensure the response is treated as a file
        });

        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'report silatik.pdf');
        document.body.appendChild(link);
        link.click();
    } catch (error) {
        console.error('Error generating PDF:', error);
    }
};

</script>
