<template>
    <Head title="Katalog Aduan Management" />
    <MainLayout title="Katalog Aduan Management">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="ms_report_catalog_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn data-field="report_name" caption="Nama Aduan" :allowHeaderFiltering="false" />
                <DxColumn data-field="report_desc" caption="Deskripsi Aduan" :allowHeaderFiltering="false" />
                <!-- <DxColumn data-field="status" caption="Status" :allowHeaderFiltering="false" /> -->
                

                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('report_catalog.update|report_catalog.delete')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item @click="editReportCatalogAction(data.data)" v-if="can('report_catalog.update')">
                                    <BsIcon icon="pencil-square" class="mr-2" /> Edit Katalog Aduan
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('report_catalog.delete')" @click="deleteReportCatalogAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete Katalog Aduan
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
                                <BsButton type="primary" icon="plus" @click="addReportCatalogAction" v-if="can('report_catalog.create')">
                                    Add Katalog Aduan</BsButton>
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

        <!-- MODAL CREATE & EDIT -->
        <el-dialog v-model="dialogFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">{{ !editMode ? 'Tambah' : 'Ubah' }} Katalog Aduan</span>
            </template>
            <el-form ref="formReportCatalogRef" :model="formReportCatalog" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                
                <el-form-item :error="getFormError('report_name')" prop="report_name" label="Nama Aduan" :required="true">
                    <el-input v-model="formReportCatalog.report_name" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                
                <el-form-item :error="getFormError('report_desc')" prop="report_desc" label="Deskripsi Aduan" :required="true">
                    <el-input v-model="formReportCatalog.report_desc" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                
                <el-form-item :error="getFormError('catalog_status')" prop="catalog_status" label="Status" :required="true">
                    <el-switch v-model="formReportCatalog.catalog_status" active-color="#13ce66" inactive-color="#ff4949" :active-value="'1'" :inactive-value="'0'" />
                </el-form-item>

                <el-form-item label="Pertanyaan lanjutan">
                    <el-checkbox-group v-model="formReportCatalog.checkList" class="checkbox-group">
                            <el-checkbox v-for="(field, index) in pertanyaan" :key="index"  :label="field.value" :value="field.ms_pertanyaan_id" />
                    </el-checkbox-group>
                </el-form-item>

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Batalkan</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type=""
                        @click="addReportCatalogSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type=""
                        @click="editReportCatalogSubmitAction">Update</el-button>
                </span>
            </template>
        </el-dialog>

    </MainLayout>
</template>

<style scoped>
.checkbox-group {
  display: flex;
  flex-direction: column;
}
</style>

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
    DxToolbar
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

const pertanyaan = computed(() => usePage().props.pertanyaan);

// DIALOG FORM
const formReportCatalogRef = ref();
const dialogFormVisible = ref(false);
const editMode = ref(false);

const formReportCatalog = useForm({
    ms_report_catalog_id: '',
    report_name: '',
    report_desc: '',
    catalog_status: '',
    created_at: '',
    updated_at: '',
    deleted_at: '',
    created_by: '',
    updated_by: '',
    checkList: []
    
});
const formReportCatalogErrors = ref([]);

function getFormError(field, errors = formReportCatalogErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}

function closeDialog() {
    dialogFormVisible.value = false;
}
function addReportCatalogAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formReportCatalog.ms_report_catalog_id = '';
    formReportCatalog.report_name = '';
    formReportCatalog.report_desc = '';
    formReportCatalog.catalog_status = '1';
    formReportCatalog.created_at = '';
    formReportCatalog.updated_at = '';
    formReportCatalog.deleted_at = '';
    formReportCatalog.created_by = '';
    formReportCatalog.updated_by = '';
    formReportCatalog.checkList = [];
    
}
async function addReportCatalogSubmitAction() {
    await formReportCatalogRef.value.validate((valid, _) => {
        if (valid) {
            formReportCatalog.post(route('report_catalog.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formReportCatalogErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formReportCatalogErrors.value = errors;
                    if('message' in errors){
                        ElMessage({
                            message: errors.message,
                            type: 'error',
                        });
                    }
                }
            });
        }
    });
}
function editReportCatalogAction(dataReportCatalog) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formReportCatalog.ms_report_catalog_id = dataReportCatalog.ms_report_catalog_id;
    formReportCatalog.report_name = dataReportCatalog.report_name;
    formReportCatalog.report_desc = dataReportCatalog.report_desc;
    formReportCatalog.catalog_status = dataReportCatalog.catalog_status;
    formReportCatalog.created_at = dataReportCatalog.created_at;
    formReportCatalog.updated_at = dataReportCatalog.updated_at;
    formReportCatalog.deleted_at = dataReportCatalog.deleted_at;
    formReportCatalog.created_by = dataReportCatalog.created_by;
    formReportCatalog.updated_by = dataReportCatalog.updated_by;
    formReportCatalog.checkList = dataReportCatalog.pertanyaanCustom;
    
}
async function editReportCatalogSubmitAction() {
    await formReportCatalogRef.value.validate(async (valid, _) => {
        if (valid) {
            formReportCatalog.put(route('report_catalog.update', formReportCatalog.ms_report_catalog_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formReportCatalogErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formReportCatalogErrors.value = errors;
                    if('message' in errors){
                        ElMessage({
                            message: errors.message,
                            type: 'error',
                        });
                    }
                }
            });
        }
    });
}
function deleteReportCatalogAction(dataReportCatalog) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Katalog Aduan ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('report_catalog.delete', dataReportCatalog.ms_report_catalog_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formReportCatalogErrors.value = errors;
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
    key: "ms_report_catalog_id",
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
                return axios.get(route('report_catalog.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('report_catalog.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('ReportCatalog');
    var fileName = "data-ReportCatalog"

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
