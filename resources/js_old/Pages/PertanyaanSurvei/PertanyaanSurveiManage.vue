<template>
    <Head title="Pertanyaan Survei Management" />
    <MainLayout title="Pertanyaan Survei Management">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="ms_pertanyaan_survei_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn data-field="pertanyaan" caption="Pertanyaan" :allowHeaderFiltering="false" />
                <!-- <DxColumn data-field="is_active" caption="Is Active" :allowHeaderFiltering="false" /> -->
                <DxColumn data-field="is_active" caption="Status" cell-template="ps-status" width="110" alignment="center" :allowFiltering="true" :allowHeaderFiltering="false" data-type="boolean" false-text="Inactive" true-text="Active" :filter-values="[0, 1]"/>
                <template #ps-status="{ data }">
                    <span v-if="data.data.is_active"
                        class="px-4 py-2 rounded-md bg-success text-white text-xs">Active</span>
                    <span v-else class="px-4 py-2 rounded-md bg-danger text-white text-xs">Inactive</span>
                </template>
                

                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('pertanyaan_survei.update|pertanyaan_survei.delete')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item @click="editPertanyaanSurveiAction(data.data)" v-if="can('pertanyaan_survei.update')">
                                    <BsIcon icon="pencil-square" class="mr-2" /> Edit Pertanyaan Survei
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('pertanyaan_survei.delete')" @click="deletePertanyaanSurveiAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete Pertanyaan Survei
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
                                <BsButton type="primary" icon="plus" @click="addPertanyaanSurveiAction" v-if="can('pertanyaan_survei.create')">
                                    Tambah Pertanyaan Survei</BsButton>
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
                <span class="font-bold text-lg">{{ !editMode ? 'Tambah' : 'Ubah' }} Pertanyaan Survei</span>
            </template>
            <el-form ref="formPertanyaanSurveiRef" :model="formPertanyaanSurvei" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                
                <el-form-item :error="getFormError('pertanyaan')" prop="pertanyaan" label="Pertanyaan" :required="true">
                    <el-input type="textarea" v-model="formPertanyaanSurvei.pertanyaan" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item :error="getFormError('is_active')" prop="is_active" label="Is Active" :required="true">
                    <el-switch v-model="formPertanyaanSurvei.is_active" active-color="#13ce66" inactive-color="#ff4949" :active-value="'1'" :inactive-value="'0'" />
                </el-form-item>
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type="primary"
                        @click="addPertanyaanSurveiSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type="primary"
                        @click="editPertanyaanSurveiSubmitAction">Update</el-button>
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
const formPertanyaanSurveiRef = ref();
const dialogFormVisible = ref(false);
const editMode = ref(false);

const formPertanyaanSurvei = useForm({
    ms_pertanyaan_survei_id: '',
    ms_pertanyaan_survei_uuid: '',
    pertanyaan: '',
    is_active: '',
    created_at: '',
    updated_at: '',
    deleted_at: '',
    
});
const formPertanyaanSurveiErrors = ref([]);

function getFormError(field, errors = formPertanyaanSurveiErrors.value) {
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
function addPertanyaanSurveiAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formPertanyaanSurvei.ms_pertanyaan_survei_id = '';
    formPertanyaanSurvei.ms_pertanyaan_survei_uuid = '';
    formPertanyaanSurvei.pertanyaan = '';
    formPertanyaanSurvei.is_active = '1';
    formPertanyaanSurvei.created_at = '';
    formPertanyaanSurvei.updated_at = '';
    formPertanyaanSurvei.deleted_at = '';
    
}
async function addPertanyaanSurveiSubmitAction() {
    await formPertanyaanSurveiRef.value.validate((valid, _) => {
        if (valid) {
            formPertanyaanSurvei.post(route('pertanyaan_survei.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formPertanyaanSurveiErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanSurveiErrors.value = errors;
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
function editPertanyaanSurveiAction(dataPertanyaanSurvei) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formPertanyaanSurvei.ms_pertanyaan_survei_id = dataPertanyaanSurvei.ms_pertanyaan_survei_id;
    formPertanyaanSurvei.ms_pertanyaan_survei_uuid = dataPertanyaanSurvei.ms_pertanyaan_survei_uuid;
    formPertanyaanSurvei.pertanyaan = dataPertanyaanSurvei.pertanyaan;
    formPertanyaanSurvei.is_active = dataPertanyaanSurvei.is_active;
    formPertanyaanSurvei.created_at = dataPertanyaanSurvei.created_at;
    formPertanyaanSurvei.updated_at = dataPertanyaanSurvei.updated_at;
    formPertanyaanSurvei.deleted_at = dataPertanyaanSurvei.deleted_at;
    
}
async function editPertanyaanSurveiSubmitAction() {
    await formPertanyaanSurveiRef.value.validate(async (valid, _) => {
        if (valid) {
            formPertanyaanSurvei.put(route('pertanyaan_survei.update', formPertanyaanSurvei.ms_pertanyaan_survei_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formPertanyaanSurveiErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanSurveiErrors.value = errors;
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
function deletePertanyaanSurveiAction(dataPertanyaanSurvei) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Pertanyaan Survei ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('pertanyaan_survei.delete', dataPertanyaanSurvei.ms_pertanyaan_survei_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formPertanyaanSurveiErrors.value = errors;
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
    key: "ms_pertanyaan_survei_id",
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
                return axios.get(route('pertanyaan_survei.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('pertanyaan_survei.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('PertanyaanSurvei');
    var fileName = "data-PertanyaanSurvei"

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
