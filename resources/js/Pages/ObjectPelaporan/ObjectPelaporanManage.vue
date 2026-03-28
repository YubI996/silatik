<template>
    <Head title="Object Pelaporan Management" />
    <MainLayout title="Object Pelaporan Management">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="ms_object_pelaporan_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn data-field="object_pelaporan" caption="Object Pelaporan" :allowHeaderFiltering="false" />
                <DxColumn data-field="report_name" caption="Katalog Aduan" :allowHeaderFiltering="false" />
                
                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('object_pelaporan.update|object_pelaporan.delete')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item @click="editObjectPelaporanAction(data.data)" v-if="can('object_pelaporan.update')">
                                    <BsIcon icon="pencil-square" class="mr-2" /> Edit Object Pelaporan
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('object_pelaporan.delete')" @click="deleteObjectPelaporanAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete Object Pelaporan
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
                                <BsButton type="primary" icon="plus" @click="addObjectPelaporanAction" v-if="can('object_pelaporan.create')">
                                    Add Object Pelaporan</BsButton>
                                <BsButton type="primary" icon="arrow-path" @click="refreshDatagrid">Refresh</BsButton>
                                <BsButton type="primary" icon="pencil" disabled>Tambahkan ke Katalog</BsButton>
                            </div>
                            <div v-else class="h-auto flex items-center px-4">
                                <BsIconButton icon="x-mark" class="mr-2" @click="clearSelection" />
                                <span class="font-bold mr-4">{{ dataSelected.length }} dipilih</span>
                                <BsButton type="primary" icon="pencil" @click="addCatalogObjectPelaporanAction" v-if="can('object_pelaporan.create')">Tambahkan ke Katalog</BsButton>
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
                <span class="font-bold text-lg">{{ !editMode ? 'Tambah' : 'Ubah' }} Object Pelaporan</span>
            </template>
            <el-form ref="formObjectPelaporanRef" :model="formObjectPelaporan" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                
                <el-form-item :error="getFormError('object_pelaporan')" prop="object_pelaporan" label="Object Pelaporan" :required="true">
                    <el-input v-model="formObjectPelaporan.object_pelaporan" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type=""
                        @click="addObjectPelaporanSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type=""
                        @click="editObjectPelaporanSubmitAction">Update</el-button>
                </span>
            </template>
        </el-dialog>

        <!-- /// add catalog -->
        <el-dialog v-model="dialogCatalogFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Add Katalog Aduan</span>
            </template>
            <el-form ref="formCatalogObjectPelaporanRef" :model="formCatalogObjectPelaporan" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                
                <el-form-item :error="getCatalogFormError('ms_report_catalog_id')" prop="ms_report_catalog_id" label="report catalogs" :required="true">
                    <el-select v-model="formCatalogObjectPelaporan.ms_report_catalog_id" filterable clearable placeholder="Select Katalog Aduan" class="!w-full">
                        <el-option v-for="catalog in report_catalogs" :key="catalog.ms_report_catalog_id" :label="catalog.report_name" :value="catalog.ms_report_catalog_id" />
                    </el-select>
                </el-form-item> 
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" type=""
                        @click="addCatalogObjectPelaporanSubmitAction">Submit</el-button>
                </span>
            </template>
        </el-dialog>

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

const report_catalogs = computed(() => usePage().props.report_catalogs);

// DIALOG FORM
const formObjectPelaporanRef = ref();
const formCatalogObjectPelaporanRef = ref();
const dialogFormVisible = ref(false);
const dialogCatalogFormVisible = ref(false);
const editMode = ref(false);

const formObjectPelaporan = useForm({
    ms_object_pelaporan_id: '',
    object_pelaporan: '',
    created_at: '',
    updated_at: '',
    deleted_at: '',
    
});
const formCatalogObjectPelaporan = useForm({
    ms_report_catalog_id:'',
    object_pelaporan:[]
});
const formObjectPelaporanErrors = ref([]);
const formCatalogObjectPelaporanErrors = ref([]);

function getFormError(field, errors = formObjectPelaporanErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}
function getCatalogFormError(field, errors = formCatalogObjectPelaporanErrors.value) {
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
function addObjectPelaporanAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formObjectPelaporan.ms_object_pelaporan_id = '';
    formObjectPelaporan.object_pelaporan = '';
    formObjectPelaporan.created_at = '';
    formObjectPelaporan.updated_at = '';
    formObjectPelaporan.deleted_at = '';
    
}
function addCatalogObjectPelaporanAction() {
    dialogCatalogFormVisible.value = true;

    formCatalogObjectPelaporan.ms_report_catalog_id = '';
    
}
async function addObjectPelaporanSubmitAction() {
    await formObjectPelaporanRef.value.validate((valid, _) => {
        if (valid) {
            formObjectPelaporan.post(route('object_pelaporan.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formObjectPelaporanErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formObjectPelaporanErrors.value = errors;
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
async function addCatalogObjectPelaporanSubmitAction() {
    await formCatalogObjectPelaporanRef.value.validate((valid, _) => {
        if (valid) {

            formCatalogObjectPelaporan.object_pelaporan = dataSelected.value;
            formCatalogObjectPelaporan.post(route('object_pelaporan.create_catalog'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });

                    clearSelection();
                    refreshDatagrid();

                    formCatalogObjectPelaporanErrors.value = [];
                    dialogCatalogFormVisible.value = false;
                },
                onError: (errors) => {
                    formCatalogObjectPelaporanErrors.value = errors;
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
function editObjectPelaporanAction(dataObjectPelaporan) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formObjectPelaporan.ms_object_pelaporan_id = dataObjectPelaporan.ms_object_pelaporan_id;
    formObjectPelaporan.object_pelaporan = dataObjectPelaporan.object_pelaporan;
    formObjectPelaporan.created_at = dataObjectPelaporan.created_at;
    formObjectPelaporan.updated_at = dataObjectPelaporan.updated_at;
    formObjectPelaporan.deleted_at = dataObjectPelaporan.deleted_at;
    
}
async function editObjectPelaporanSubmitAction() {
    await formObjectPelaporanRef.value.validate(async (valid, _) => {
        if (valid) {
            formObjectPelaporan.put(route('object_pelaporan.update', formObjectPelaporan.ms_object_pelaporan_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formObjectPelaporanErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formObjectPelaporanErrors.value = errors;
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
function deleteObjectPelaporanAction(dataObjectPelaporan) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Object Pelaporan ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('object_pelaporan.delete', dataObjectPelaporan.ms_object_pelaporan_id), {
                onSuccess: (response) => {
                    console.log('testse');
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formObjectPelaporanErrors.value = errors;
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
    key: "ms_object_pelaporan_id",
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
                return axios.get(route('object_pelaporan.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('object_pelaporan.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('ObjectPelaporan');
    var fileName = "data-ObjectPelaporan"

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
