<template>
    <Head title="Survei Management" />
    <MainLayout title="Survei Management">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="tr_survei_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />

                <DxColumn data-field="created_at" data-type="date" format="dd/MM/yyyy" width="180" caption="Tanggal" :allowHeaderFiltering="false" />
                <DxColumn data-field="saran" caption="Saran" :allowHeaderFiltering="false" />
                <DxColumn data-field="rating" caption="Rating" :allowHeaderFiltering="false" width="130" :fixed="true" fixed-position="right"/>

                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" :fixed="true" fixed-position="right"/>
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item v-if="can('request.browse')" @click="viewSurveiAction(data.data)">
                                    <BsIcon icon="eye" class="mr-2" /> Lihat Survei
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
                                <BsButton type="primary" icon="plus" @click="addSurveiAction" v-if="can('survei.create')">
                                    Berikan Survei Anda</BsButton>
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
                <span class="font-bold text-lg">Form Survei</span>
            </template>
            <el-form ref="formSurveiRef" :model="formSurvei" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item v-for="(pertanyaan, index) in pertanyaan_survei" :key="pertanyaan.ms_pertanyaan_survei_id" :error="getFormError(pertanyaan.ms_pertanyaan_survei_id)" :prop="pertanyaan.ms_pertanyaan_survei_id" :label="pertanyaan.pertanyaan" :required="false">
                    <el-select v-model="formSurvei.pertanyaan_survei[index].jawaban" filterable clearable placeholder="Select Jawaban" class="!w-full">
                        <el-option label="Sangat Setuju (5)" value="5" />
                        <el-option label="Setuju (4)" value="4" />
                        <el-option label="Netral (3)" value="3" />
                        <el-option label="Tidak Setuju (2)" value="2" />
                        <el-option label="Sangat Tidak Setuju (1)" value="1" />
                    </el-select>
                </el-form-item>
                
                <el-form-item :error="getFormError('saran')" prop="saran" label="Saran" :required="true">
                    <el-input type="textarea" v-model="formSurvei.saran" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type="primary"
                        @click="addSurveiSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type="primary"
                        @click="editSurveiSubmitAction">Update</el-button>
                </span>
            </template>
        </el-dialog>

        <el-dialog v-model="dialogFormViewVisible" width="600px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Detail Survei</span>
            </template>
            <el-form ref="formSurveiRef" :model="formSurvei" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item v-for="(pertanyaan, index) in formSurvei.view_pertanyaan_survei" :key="index" :label="pertanyaan.pertanyaan" >
                    <el-select v-model="pertanyaan.jawaban" disabled class="!w-full">
                        <el-option label="Sangat Setuju (5)" value="5" />
                        <el-option label="Setuju (4)" value="4" />
                        <el-option label="Netral (3)" value="3" />
                        <el-option label="Tidak Setuju (2)" value="2" />
                        <el-option label="Sangat Tidak Setuju (1)" value="1" />
                    </el-select>
                </el-form-item>
                
                <el-form-item label="Saran">
                    <el-input type="textarea" :rows="4" disabled v-model="formSurvei.saran" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Tutup</el-button>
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

const pertanyaan_survei = computed(() => usePage().props.pertanyaan_survei);

// DIALOG FORM
const formSurveiRef = ref();
const dialogFormVisible = ref(false);
const dialogFormViewVisible = ref(false);
const editMode = ref(false);

const formSurvei = useForm({
    tr_survei_id: '',
    tr_survei_uuid: '',
    saran: '',
    pertanyaan_survei: pertanyaan_survei,
    view_pertanyaan_survei: [],
    created_at: '',
    updated_at: '',
    deleted_at: '',
    
});
const formSurveiErrors = ref([]);

function getFormError(field, errors = formSurveiErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}

function closeDialog() {
    dialogFormVisible.value = false;
    dialogFormViewVisible.value = false;
}
function addSurveiAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formSurvei.tr_survei_id = '';
    formSurvei.tr_survei_uuid = '';
    formSurvei.saran = '';
    formSurvei.created_at = '';
    formSurvei.updated_at = '';
    formSurvei.deleted_at = '';
    
}
async function addSurveiSubmitAction() {
    await formSurveiRef.value.validate((valid, _) => {
        if (valid) {
            formSurvei.post(route('survei.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formSurveiErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formSurveiErrors.value = errors;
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
function editSurveiAction(dataSurvei) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formSurvei.tr_survei_id = dataSurvei.tr_survei_id;
    formSurvei.tr_survei_uuid = dataSurvei.tr_survei_uuid;
    formSurvei.saran = dataSurvei.saran;
    formSurvei.created_at = dataSurvei.created_at;
    formSurvei.updated_at = dataSurvei.updated_at;
    formSurvei.deleted_at = dataSurvei.deleted_at;
    
}
async function editSurveiSubmitAction() {
    await formSurveiRef.value.validate(async (valid, _) => {
        if (valid) {
            formSurvei.put(route('survei.update', formSurvei.tr_survei_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formSurveiErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formSurveiErrors.value = errors;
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
function viewSurveiAction(dataSurvei) {
    formSurvei.tr_survei_id = dataSurvei.tr_survei_id;
    formSurvei.tr_survei_uuid = dataSurvei.tr_survei_uuid;
    formSurvei.saran = dataSurvei.saran;
    formSurvei.created_at = dataSurvei.created_at;
    formSurvei.updated_at = dataSurvei.updated_at;
    formSurvei.deleted_at = dataSurvei.deleted_at;

    formSurvei.view_pertanyaan_survei = [],
    axios.get(route('survei.view', dataSurvei.tr_survei_id))
        .then((response) => {
            var responseData = response.data;
            responseData.data.forEach(function (data) {
                formSurvei.view_pertanyaan_survei.push({ pertanyaan: data.pertanyaan, jawaban: data.jawaban});
            });

            console.log('view');
            console.log(formSurvei.view_pertanyaan_survei);
            dialogFormViewVisible.value = true;
        })
        .catch((error) => {
            var errorResponseData = error.response.data;
            ElMessage({
                message: errorResponseData.message,
                type: 'error',
            });
        });
    
}
function deleteSurveiAction(dataSurvei) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus Survei ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('survei.delete', dataSurvei.tr_survei_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formSurveiErrors.value = errors;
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
    paging: false,
    filtering: false,
    sorting: false,
});

function isNotEmpty(value) {
    return value !== undefined && value !== null && value !== "";
};

const dataSource = new CustomStore({
    key: "tr_survei_id",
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
                return axios.get(route('survei.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('survei.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('Survei');
    var fileName = "data-Survei"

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
