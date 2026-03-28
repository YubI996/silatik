<template>
    <Head title="Aduan Masyarakat" />
    <MainLayout title="Aduan Masyarakat">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="tr_request_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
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
                        :data-source="object_pelaporans"
                        value-expr="ms_object_pelaporan_id"
                        display-expr="object_pelaporan"
                    />
                </DxColumn>

                <DxColumn data-field="no_ticket" caption="No Ticket" :allowHeaderFiltering="false" />
                <DxColumn data-field="subject" caption="Subject" :allowHeaderFiltering="false" />
                <DxColumn data-field="description" caption="Deskripsi" :allowHeaderFiltering="false" />
                <DxColumn data-field="no_telephone" caption="No Telephone" :allowHeaderFiltering="false" />
                
                <DxColumn
                    data-field="status" caption="Status" cell-template="temp_status">
                    <DxLookup
                        :data-source="vl_status_desc"
                        value-expr="id"
                        display-expr="status_desc"
                    />
                </DxColumn>
                <template #temp_status="{ data }">
                    <span v-if="data.data.status == 1"
                        class="px-4 py-2 rounded-md bg-gray-800 text-white text-xs">Submit</span>
                    <span v-if="data.data.status == 2"
                        class="px-4 py-2 rounded-md bg-yellow-500 text-white text-xs">Tunggu Penugasan</span>
                    <span v-if="data.data.status == 3"
                        class="px-4 py-2 rounded-md bg-success text-white text-xs">Dalam Pengerjaan</span>
                    <span v-if="data.data.status == 4"
                        class="px-4 py-2 rounded-md bg-primary text-white text-xs">Selesai</span>
                    <span v-if="data.data.status == 98"
                        class="px-4 py-2 rounded-md bg-danger text-white text-xs">Cancel</span>
                    <span v-if="data.data.status == 99"
                        class="px-4 py-2 rounded-md bg-error text-white text-xs">Tolak</span>
                </template>
                
                <DxColumn :fixed="true" fixed-position="right" cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('request.browse|request.assign')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item v-if="can('request.browse')" @click="viewMyRequestAction(data.data)">
                                    <BsIcon icon="eye" class="mr-2" /> Lihat Aduan
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('request.transfer') && data.data.status == 2" @click="cancelMyRequestAction(data.data)">
                                    <BsIcon icon="hand-raised" class="mr-2" /> Batalkan Aduan
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('request.reject')" @click="deleteMyRequestAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete Aduan
                                </el-dropdown-item>
                            </el-dropdown-menu>
                        </template>
                    </el-dropdown>
                </template>

                <DxToolbar>
                    <DxItem location="before" template="buttonTemplate" />
                    <DxItem name="columnChooserButton" />
                    <DxItem name="exportButton" />
                </DxToolbar>
                <template #buttonTemplate>
                    <div class="flex flex-row w-full">
                        <Transition name="fadetransition" mode="out-in" appear>
                            <div v-if="!itemSelected">
                                <!-- <BsButton type="primary" icon="plus" @click="addMyRequestAction" v-if="can('my_request.create')">
                                    Add My Request</BsButton> -->
                                <BsButton type="primary" icon="arrow-path" @click="refreshDatagrid">Refresh</BsButton>
                            </div>
                            <div v-else class="h-auto flex items-center px-4">
                                <BsIconButton icon="x-mark" class="mr-2" @click="clearSelection" />
                                <span class="font-bold mr-4">{{ dataSelected.length }} dipilih</span>
                            </div>
                        </Transition>
                    </div>
                </template>

            </DxDataGrid>
        </div>

    </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, usePage, router,Link } from '@inertiajs/vue3';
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

const report_catalogs = computed(() => usePage().props.report_catalogs);
const object_pelaporans = computed(() => usePage().props.object_pelaporans);
const vl_status_desc = computed(() => usePage().props.vl_status_desc);

// DIALOG FORM
function viewMyRequestAction(dataMyRequest) {
    router.visit(`/requests/show/${dataMyRequest.tr_request_id}`);
}
function cancelMyRequestAction(dataMyRequest) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk membatalkan Aduan ini ?',
        'Warning',
        {
            confirmButtonText: 'YA, Batalkan',
            cancelButtonText: 'Tidak',
            type: 'warning',
        }
    )
        .then(() => {
            router.get(route('my_request.cancel', dataMyRequest.tr_request_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                },
                onError: (errors) => {
                    formMyRequestErrors.value = errors;
                }
            });
        })
        .catch(() => {
            ElMessage({
                type: 'info',
                message: 'Aksi dibatalkan',
            })
        })
}

function deleteMyRequestAction(dataMyRequest) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Aduan ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('my_request.delete', dataMyRequest.tr_request_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formMyRequestErrors.value = errors;
                }
            });
        })
        .catch(() => {
            ElMessage({
                type: 'info',
                message: 'Action Canceled',
            })
        })
}

function handleCatalogChange(value) {
    console.log('Selected catalog ID:', value);
    // Perform additional actions here based on the selected provider

    // Reset additional fields
    formMyRequest.fields = [];
    axios.get(route('report_catalog.getCatalogPertanyaan',value))
        .then((response) => {
            var responseData = response.data;
            responseData.data.forEach(function (data) {
                formMyRequest.fields.push({ label: data.value, model: data.param, value: '' });
            });
        })
        .catch((error) => {
            var errorResponseData = error.response.data;
            ElMessage({
                message: errorResponseData.message,
                type: 'error',
            });
        });
}

// DEVEXTREME DATAGRID
const datagridRef = ref();
const allMode = ref("page");
const dataGridAction = ref("index");
const btnEditVisible = ref(false);
const btnDeleteVisible = ref(false);
const dataSelected = ref([]);

var itemSelected = computed(() => dataSelected.value.length > 0);

const remoteOperations = ref({
    paging: true,
    filtering: true,
    sorting: true,
});

function isNotEmpty(value) {
    return value !== undefined && value !== null && value !== "";
};

const dataSource = new CustomStore({
    key: "tr_request_id",
    load: function (loadOptions) {
        let params = "?";
        ["skip", "take", "requireTotalCount", "sort", "filter"].forEach(
            function (i) {
                if (i in loadOptions && isNotEmpty(loadOptions[i])) {
                    params += `${i}=${JSON.stringify(loadOptions[i])}&`;
                }
            }
        );
        params = params.slice(0, -1);

        if (dataGridAction.value == "select.all") {
            if (allMode.value == "allPages") {
                return axios.get(route('request.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('request.data_processing') + params)
                .then((response) => {
                    dataGridAction.value = "index";
                    return response.data;
                })
                .catch((error) => { });
        }
    }.bind(this),
});

function refreshDatagrid() {
    datagridRef.value.instance.refresh();
};

function onSelectionChanged(data) {
    dataSelected.value = data.selectedRowsData;

    if (data.selectedRowKeys.length < 1) {
        btnEditVisible.value = false;
        btnDeleteVisible.value = false;
    } else if (data.selectedRowKeys.length == 1) {
        btnEditVisible.value = true;
        btnDeleteVisible.value = true;
    } else {
        btnEditVisible.value = false;
        btnDeleteVisible.value = false;
    }
};

function onExporting(e) {
    const workbook = new Workbook();
    const worksheet = workbook.addWorksheet('Request');
    var fileName = "data-Request"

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

</script>
