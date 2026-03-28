<template>
    <Head title="User Management" />
    <MainLayout title="User Management">
        <div class="flex flex-col">
            <DxDataGrid ref="datagridRef" :data-source="dataSource" key="user_id" :column-auto-width="true"
                :remote-operations="remoteOperations" :item-per-page="10" @selection-changed="onSelectionChanged"
                @exporting="onExporting">
                <DxFilterRow :visible="true" />
                <DxExport :enabled="true" />
                <DxSelection select-all-mode="page" show-check-boxes-mode="always" mode="multiple" />
                <DxColumnChooser :enabled="true" mode="select" />
                <DxHeaderFilter :visible="true" />
                <DxPaging :page-size="10" />
                <DxPager :visible="true" :allowed-page-sizes="[10, 20, 50]" :show-page-size-selector="true" />
                <DxColumn data-field="username" caption="Username" :allowHeaderFiltering="false" />
                <DxColumn data-field="name" caption="Nama" :allowHeaderFiltering="false" />
                <DxColumn
                    data-field="nomor_opd" caption="OPD">
                    <DxLookup
                        :data-source="data_opd"
                        value-expr="nomor_opd"
                        display-expr="desc_opd"
                    />
                </DxColumn>
                <DxColumn
                    data-field="nomor_bagian" caption="Bagian">
                    <DxLookup
                        :data-source="data_bagian"
                        value-expr="nomor_bagian"
                        display-expr="bagian"
                    />
                </DxColumn>
                <DxColumn data-field="email" caption="Email" :allowHeaderFiltering="false" />
                <DxColumn caption="Role" cell-template="role" width="200" :allowExporting="false" />
                <template #role="{ data }">
                    <div class="flex flex-row justify-start items-center" v-if="data.data.roles.length > 0">
                        <div class="bg-primary rounded-full px-3 py-1 text-white m-px w-min text-xs">
                            {{ data.data.roles[0].name }}
                        </div>

                        <el-popover placement="top" :width="150" trigger="hover" v-if="data.data.roles.length > 1">
                            <template #reference>
                                <div
                                    class=" bg-primary-hover rounded-full px-2 py-1 text-white m-px w-min text-xs cursor-pointer">
                                    + {{ data.data.roles.length - 1 }}
                                </div>
                            </template>
                            <template #default>
                                <div class="w-full flex flex-col justify-center items-center">
                                    <div class="bg-primary rounded-full px-3 py-1 text-white m-px text-xs w-fit"
                                        v-for="role in data.data.roles.slice(1, data.data.roles.length)" :key="role.name">
                                        {{ role.name }}
                                    </div>
                                </div>
                            </template>
                        </el-popover>
                    </div>
                </template>
                <DxColumn data-field="is_active" caption="Status" cell-template="user-status" width="110" alignment="center" :allowFiltering="true" :allowHeaderFiltering="false" data-type="boolean" false-text="Inactive" true-text="Active" :filter-values="[0, 1]"/>
                <template #user-status="{ data }">
                    <span v-if="data.data.is_active"
                        class="px-4 py-2 rounded-md bg-success text-white text-xs">Active</span>
                    <span v-else class="px-4 py-2 rounded-md bg-danger text-white text-xs">Inactive</span>
                </template>
                <DxColumn cell-template="action" width="60" alignment="center" :allowExporting="false"
                    :showInColumnChooser="false" />
                <template #action="{ data }">
                    <el-dropdown trigger="click" placement="bottom-end" :disabled="!can('user.update|user.delete')">
                        <span class="el-dropdown-link">
                            <BsIcon icon="ellipsis-vertical" />
                        </span>
                        <template #dropdown>
                            <el-dropdown-menu>
                                <el-dropdown-item @click="editUserAction(data.data)" v-if="can('user.update')">
                                    <BsIcon icon="pencil-square" class="mr-2" /> Edit User
                                </el-dropdown-item>
                                <el-dropdown-item @click="changePasswordAction(data.data)" v-if="can('user.update')">
                                    <BsIcon icon="key" class="mr-2" /> Change Local Password
                                </el-dropdown-item>
                                <el-dropdown-item v-if="!data.data.is_active && can('user.update')"
                                    @click="switchUserStatus(data.data, true)">
                                    <BsIcon icon="arrow-path-rounded-square" class="mr-2" /> Enable User
                                </el-dropdown-item>
                                <el-dropdown-item v-else-if="can('user.update')"
                                    @click="switchUserStatus(data.data, false)">
                                    <BsIcon icon="arrow-path-rounded-square" class="mr-2" /> Disable User
                                </el-dropdown-item>
                                <el-dropdown-item v-if="can('user.delete')" @click="deleteUserAction(data.data)">
                                    <BsIcon icon="trash" class="mr-2" /> Delete User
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
                                <BsButton type="primary" icon="plus" @click="addUserAction" v-if="can('user.create')">Add User</BsButton>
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
        <el-dialog v-model="dialogFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">{{ !editMode ? 'Tambah' : 'Ubah' }} User</span>
            </template>
            <el-form ref="formUserRef" :model="formUser" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">
                <el-form-item :error="getFormError('username')" prop="username" label="Username" :required="true">
                    <el-input v-model="formUser.username" autocomplete="one-time-code" autocorrect="off"
                        spellcheck="false" />
                </el-form-item>
                <el-form-item :error="getFormError('name')" prop="name" label="Nama" :required="true">
                    <el-input v-model="formUser.name" autocomplete="one-time-code" autocorrect="off"
                        spellcheck="false" />
                </el-form-item>

                <el-form-item :error="getFormError('nomor_opd')" prop="nomor_opd" label="OPD" :required="false">
                    <el-select v-model="formUser.nomor_opd" filterable clearable placeholder="Select OPD" class="!w-full">
                        <el-option v-for="opd in data_opd" :key="opd.nomor_opd" :label="opd.desc_opd" :value="opd.nomor_opd" />
                    </el-select>
                </el-form-item>

                <el-form-item :error="getFormError('nomor_bagian')" prop="nomor_bagian" label="Bagian" :required="false">
                    <el-select v-model="formUser.nomor_bagian" filterable clearable placeholder="Select Bagian" class="!w-full">
                        <el-option v-for="bagian in data_bagian" :key="bagian.nomor_bagian" :label="bagian.bagian" :value="bagian.nomor_bagian" />
                    </el-select>
                </el-form-item>

                <el-form-item :error="getFormError('email')" prop="email" label="Email">
                    <el-input type="email" v-model="formUser.email" autocomplete="one-time-code" autocorrect="off"
                        spellcheck="false" />
                </el-form-item>
                <el-form-item :error="getFormError('role')" props="role" label="Role">
                    <el-select v-model="formUser.role" multiple placeholder="Select" class="w-full">
                        <el-option v-for="role in roles" :key="role.id" :label="role.name" :value="role.id" />
                    </el-select>
                </el-form-item>
                <el-form-item :error="getFormError('password')" prop="password" label="Password" :required="true" v-if="!editMode">
                    <el-input type="password" v-model="formUser.password" autocomplete="one-time-code" autocorrect="off"
                        spellcheck="false" />
                </el-form-item>
                <div class="ml-4" v-if="!editMode">
                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtionAddUser[0]},{'text-gray-600':!passwordCondtionAddUser[0]}]">
                        <BsIcon icon="check-circle"/>
                        <span>8-50 Character</span>
                    </div>
                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtionAddUser[1]},{'text-gray-600':!passwordCondtionAddUser[1]}]">
                        <BsIcon icon="check-circle"/>
                        <span>A lowercase character</span>
                    </div>
                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtionAddUser[2]},{'text-gray-600':!passwordCondtionAddUser[2]}]">
                        <BsIcon icon="check-circle"/>
                        <span>An uppercase character</span>
                    </div>
                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtionAddUser[3]},{'text-gray-600':!passwordCondtionAddUser[3]}]">
                        <BsIcon icon="check-circle"/>
                        <span>A number</span>
                    </div>
                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtionAddUser[4]},{'text-gray-600':!passwordCondtionAddUser[4]}]">
                        <BsIcon icon="check-circle"/>
                        <span>A special character / symbol</span>
                    </div>
                </div>
            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Cancel</el-button>
                    <el-button class=" flex-grow" v-if="!editMode" type=""
                        @click="addUserSubmitAction">Submit</el-button>
                    <el-button class=" flex-grow" v-if="editMode" type=""
                        @click="editUserSubmitAction">Update</el-button>
                </span>
            </template>
        </el-dialog>

        <el-dialog v-model="dialogChangePasswordVisible" width="500px" :append-to-body="true" :destroy-on-close="true" class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Change User Password</span>
            </template>
            <el-form ref="formPasswordRef" :model="formPassword" label-width="200px" label-position="top" require-asterisk-position="right" autocomplete="off">
                <el-form-item label="Username">
                    <el-input v-model="formPassword.username" disabled/>
                </el-form-item>
                <el-form-item label="Name">
                    <el-input v-model="formPassword.name" disabled/>
                </el-form-item>
                <el-form-item :error="getFormPasswordError('new_password')" prop="new_password" label="New Password" :required="true" :rules=" { required: true, message: 'Field must not be empty', trigger: 'blur' }">
                    <el-input type="password" v-model="formPassword.new_password" autocomplete="new-password" spellcheck="false" />
                </el-form-item>
                <el-form-item :error="getFormPasswordError('confirm_password')" prop="confirm_password" label="Confirm Password" :required="true" :rules=" { required: true, message: 'Field must not be empty', trigger: 'blur' }">
                    <el-input type="password" v-model="formPassword.confirm_password" autocomplete="new-password" spellcheck="false" />
                </el-form-item>
            </el-form>
            <div class="ml-4">
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[0]},{'text-gray-600':!passwordCondtion[0]}]">
                    <BsIcon icon="check-circle"/>
                    <span>8-50 Character</span>
                </div>
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[1]},{'text-gray-600':!passwordCondtion[1]}]">
                    <BsIcon icon="check-circle"/>
                    <span>A lowercase character</span>
                </div>
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[2]},{'text-gray-600':!passwordCondtion[2]}]">
                    <BsIcon icon="check-circle"/>
                    <span>An uppercase character</span>
                </div>
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[3]},{'text-gray-600':!passwordCondtion[3]}]">
                    <BsIcon icon="check-circle"/>
                    <span>A number</span>
                </div>
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[4]},{'text-gray-600':!passwordCondtion[4]}]">
                    <BsIcon icon="check-circle"/>
                    <span>A special character / symbol</span>
                </div>
                <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[5]},{'text-gray-600':!passwordCondtion[5]}]">
                    <BsIcon icon="check-circle"/>
                    <span>Password Match</span>
                </div>
            </div>
            <template #footer>
                <span class="dialog-footer flex">
                    <BsButton class="flex-grow" type="primary-outline" @click="closePasswordDialog">Cancel</BsButton>
                    <BsButton class="flex-grow" type="primary" @click="changePasswordSubmitAction">Submit</BsButton>
                </span>
            </template>
        </el-dialog>
    </MainLayout>
</template>
<script setup>
import { ref, reactive } from 'vue';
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
import { ElLoading } from 'element-plus';

const data_opd = computed(() => usePage().props.data_opd);
const data_bagian = computed(() => usePage().props.data_bagian);

// DIALOG FORM
const formUserRef = ref();
const dialogFormVisible = ref(false);
const editMode = ref(false);
const roles = computed(() => usePage().props.roles);
const btnSyncLeaderVisible = computed(()=>usePage().props.leader_enabled);

const formUser = useForm({
    user_id: '',
    username: '',
    nomor_opd: '',
    nomor_bagian: '',
    name: '',
    email: '',
    password: '',
    role: [],
});
const formUserErrors = ref([]);

function getFormError(field, errors = formUserErrors.value) {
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

var passwordCondtionAddUser = computed(()=>{
    return [
        formUser.password.length >= 8 && formUser.password.length <= 50,    
        /[a-z]/.test(formUser.password),                                            
        /[A-Z]/.test(formUser.password),                                            
        /[0-9]/.test(formUser.password),                                            
        /[^a-zA-Z0-9]/.test(formUser.password),                                     
    ];
})

function addUserAction() {
    editMode.value = false;
    dialogFormVisible.value = true;

    formUser.user_id = '';
    formUser.username = '';
    formUser.nomor_opd = '';
    formUser.nomor_bagian = '';
    formUser.name = '';
    formUser.email = '';
    formUser.password = '';
    formUser.role = [];
}
async function addUserSubmitAction() {
    var formUserErrorsPointer = formUserErrors;
    formUserErrorsPointer.value = [];
    await formUserRef.value.validate((valid, _) => {
        if (valid) {
            if (!passwordCondtionAddUser.value.every(element => element === true)){
                formUserErrorsPointer.value = { password: 'The password does not meet the criteria.' };
                return;
            }

            formUser.post(route('user.create'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formUserErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formUserErrors.value = errors;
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
function editUserAction(dataUser) {
    editMode.value = true;
    dialogFormVisible.value = true;

    formUser.user_id = dataUser.user_id;
    formUser.username = dataUser.username;
    formUser.nomor_opd = dataUser.nomor_opd;
    formUser.nomor_bagian = dataUser.nomor_bagian;
    formUser.name = dataUser.name;
    formUser.email = dataUser.email;
    formUser.password = '';
    formUser.role = dataUser.roles.map(role => role.id);
}
async function editUserSubmitAction() {
    await formUserRef.value.validate(async (valid, _) => {
        if (valid) {
            formUser.post(route('user.update',formUser.user_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    formUserErrors.value = [];
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formUserErrors.value = errors;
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
function deleteUserAction(dataUser) {
    ElMessageBox.confirm(
        'Apakah anda yakin untuk mengahapus user ini ?',
        'Warning',
        {
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel',
            type: 'warning',
        }
    )
        .then(() => {
            router.delete(route('user.delete',dataUser.user_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    refreshDatagrid();
                    dialogFormVisible.value = false;
                },
                onError: (errors) => {
                    formUserErrors.value = errors;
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
function switchUserStatus(dataUser, status) {
    useForm({
        is_active : status
    }).put(route('user.switch_status', dataUser.user_id), {
        onSuccess: (response) => {
            ElMessage({
                message: response.props.flash.message,
                type: 'success',
            });
            refreshDatagrid();
            dialogFormVisible.value = false;
        },
        onError: (errors) => {
            formUserErrors.value = errors;
        },
        onFinish: () => {
        }
    });
}

// DIALOG CHANGE PASSWORD
const dialogChangePasswordVisible = ref(false);

const formPasswordRef = ref();
const formPassword = reactive({
    user_id: '',
    user_id: '',
    username: '',
    name: '',
    new_password: '',
    confirm_password: ''
});

const formPasswordErrors = ref([]);

var passwordCondtion = computed(()=>{
    return [
        formPassword.new_password.length >= 8 && formPassword.new_password.length <= 50,    
        /[a-z]/.test(formPassword.new_password),                                            
        /[A-Z]/.test(formPassword.new_password),                                            
        /[0-9]/.test(formPassword.new_password),                                            
        /[^a-zA-Z0-9]/.test(formPassword.new_password),                                     
        formPassword.new_password === formPassword.confirm_password && formPassword.new_password != '',
    ];
})

function getFormPasswordError(field, errors = formPasswordErrors.value) {
    if (!errors && !errors.length) {
        return false;
    }
    if (errors[field]) {
        return errors[field];
    }
}

function closePasswordDialog() {
    dialogChangePasswordVisible.value = false;
}

function changePasswordAction(dataUser) {
    formPassword.user_id = dataUser.user_id;
    formPassword.user_id = dataUser.user_id;
    formPassword.name = dataUser.name;
    formPassword.username = dataUser.username;
    dialogChangePasswordVisible.value = true;
    formPassword.new_password = '';
    formPassword.confirm_password = '';
}

async function changePasswordSubmitAction() {
    var formPasswordErrorsPointer = formPasswordErrors;
    formPasswordErrorsPointer.value = [];
    await formPasswordRef.value.validate((valid) => {
        if (valid) {
            if (formPassword.new_password !== formPassword.confirm_password) {
                formPasswordErrorsPointer.value = { confirm_password: 'Passwords do not match' };
                return;
            }
            if (!passwordCondtion.value.every(element => element === true)){
                formPasswordErrorsPointer.value = { new_password: 'The password does not meet the criteria.' };
                return;
            }

            const formSubmit = useForm({
                user_id: formPassword.user_id,
                new_password: formPassword.new_password
            });

            formSubmit.post(route('user.change_password',formPassword.user_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    dialogChangePasswordVisible.value = false;
                },
                onError: (errors) => {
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
    key: "user_id",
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
                return axios.get(route('user.data_processing'), { params: params })
                    .then((response) => {
                        dataGridAction.value = "index";
                        data = response.data;
                    })
                    .catch((error) => { });
            } else {
                dataGridAction.value = "index";
            }
        } else {
            return axios.get(route('user.data_processing') + params)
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
    const worksheet = workbook.addWorksheet('Employees');
    var fileName = "data-users"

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