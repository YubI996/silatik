<template>
    <Head title="Pertanyaan Aduan Management" />
    <MainLayout title="Pertanyaan Aduan Tambahan Management">
        <div class="w-full mb-2">
            <el-alert title="katalog aduan yang memerlukan pertanyaan tambahan dapat menambahkan pertanyaan tambahan di menu ini. pertanyaan tambahan yang sudah dibuat akan muncul di menu katalog aduan pada form katalog aduan." type="warning" show-icon :closable="false" />
        </div>
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="ms_pertanyaan_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn data-field="param" caption="Param" :allowHeaderFiltering="false" />
                <DxColumn data-field="value" caption="Value" :allowHeaderFiltering="false" />
                

                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('pertanyaan.update|pertanyaan.delete')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item @click="editPertanyaanAction(data.data)" v-if="can('pertanyaan.update')">
                                    <BsIcon icon="pencil-square" class="mr-2" /> Edit Pertanyaan
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('pertanyaan.delete')" @click="deletePertanyaanAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete Pertanyaan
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
                                <BsButton type="primary" icon="plus" @click="addPertanyaanAction" v-if="can('pertanyaan.create')">
                                    Add Pertanyaan Aduan</BsButton>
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
                <span class="font-bold text-lg">{{ !editMode ? 'Tambah' : 'Ubah' }} Pertanyaan Aduan</span>
            </template>
            <el-form ref="formPertanyaanRef" :model="formPertanyaan" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                
                <el-form-item :error="getFormError('param')" prop="param" label="Param" :required="true">
                    <el-input v-model="formPertanyaan.param" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                
                <el-form-item :error="getFormError('value')" prop="value" label="Value" :required="true">
                    <el-input v-model="formPertanyaan.value" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type=""
                        @click="addPertanyaanSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type=""
                        @click="editPertanyaanSubmitAction">Update</el-button>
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

// DIALOG FORM
const formPertanyaanRef = ref();
const dialogFormVisible = ref(false);
const editMode = ref(false);

const formPertanyaan = useForm({
    ms_pertanyaan_id: '',
    param: '',
    value: '',
    created_at: '',
    updated_at: '',
    deleted_at: '',
    
});
const formPertanyaanErrors = ref([]);

function getFormError(field, errors = formPertanyaanErrors.value) {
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
function addPertanyaanAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formPertanyaan.ms_pertanyaan_id = '';
    formPertanyaan.param = '';
    formPertanyaan.value = '';
    formPertanyaan.created_at = '';
    formPertanyaan.updated_at = '';
    formPertanyaan.deleted_at = '';
    
}
async function addPertanyaanSubmitAction() {
    await formPertanyaanRef.value.validate((valid, _) => {
        if (valid) {
            formPertanyaan.post(route('pertanyaan.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formPertanyaanErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanErrors.value = errors;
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
function editPertanyaanAction(dataPertanyaan) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formPertanyaan.ms_pertanyaan_id = dataPertanyaan.ms_pertanyaan_id;
    formPertanyaan.param = dataPertanyaan.param;
    formPertanyaan.value = dataPertanyaan.value;
    formPertanyaan.created_at = dataPertanyaan.created_at;
    formPertanyaan.updated_at = dataPertanyaan.updated_at;
    formPertanyaan.deleted_at = dataPertanyaan.deleted_at;
    
}
async function editPertanyaanSubmitAction() {
    await formPertanyaanRef.value.validate(async (valid, _) => {
        if (valid) {
            formPertanyaan.put(route('pertanyaan.update', formPertanyaan.ms_pertanyaan_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formPertanyaanErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanErrors.value = errors;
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
function deletePertanyaanAction(dataPertanyaan) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Pertanyaan ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('pertanyaan.delete', dataPertanyaan.ms_pertanyaan_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanErrors.value = errors;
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
    key: "ms_pertanyaan_id",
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
                return axios.get(route('pertanyaan.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('pertanyaan.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('Pertanyaan');
    var fileName = "data-Pertanyaan"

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
