<template>
    <Head title="Detail Penugasan" />
    <MainLayout title="Detail Penugasan">

        <div v-if="$page.props.flash.message">
            <el-alert :title="$page.props.flash.message" type="success" />
        </div>
        <div v-if="$page.props.errors.message">
            <el-alert :title="$page.props.errors.message" type="error" />
        </div>

        <BsButton class="mx-0" type="primary" icon="pencil" @click="closeRequestAction(details.tr_request_id)" v-if="details.isLeader && details.status == 3">Tutup</BsButton>
        <BsButton class="mx-2" type="success" icon="pencil" @click="addTaskAction(details.tr_request_id)" v-if="can('assignment.browse') && details.status == 3">Tambah Tugas</BsButton>
        
        <div class="flex flex-col mt-4">
            <el-row :gutter="20">
                <el-col :span="16">
                    <el-descriptions
                        title="Detail Aduan"
                        size="default"
                        :column="1"
                        border
                    >
                        <el-descriptions-item label="Kategori Aduan">{{ details.catalog }}</el-descriptions-item>
                        <el-descriptions-item label="Object Pelaporan">{{ details.object_pelaporan }}</el-descriptions-item>
                        <el-descriptions-item label="Subject">{{ details.subject }}</el-descriptions-item>
                        <el-descriptions-item label="Deskripsi">{{ details.description }}</el-descriptions-item>
                        <el-descriptions-item label="No Telp / Phone">{{ details.no_telephone }}</el-descriptions-item>
                        <el-descriptions-item label="Pengawas">{{ details.job_owner_name }}</el-descriptions-item>
                        <!-- /// custom field -->
                        <el-descriptions-item v-for="(field, index) in details.fields" :key="index" :label="details.fields[index].field_model">{{ details.fields[index].field_value }}</el-descriptions-item>

                        <el-descriptions-item v-if="details.status == 4" label="Hasil Tindak lanjut">{{ details.status_close }}</el-descriptions-item>
                        <el-descriptions-item v-if="details.status == 4" label="Catatan">{{ details.catatan_close }}</el-descriptions-item>
                        <!-- ///////// attachment -->
                        <el-descriptions-item v-if="details.attachment" label="Lampiran"><el-link type="primary" :href="details.linkUrl" target="_blank">lihat lampiran</el-link></el-descriptions-item>
                    </el-descriptions>
                </el-col>
                <el-col :span="8">
                    <el-text class="">Catatan Histori</el-text>
                    <el-timeline style="max-width: 600px;margin-top: 15px">
                        <el-timeline-item
                        v-for="(logz, index) in log_detail"
                        :key="index"
                        :timestamp="logz.created_at"
                        >
                        {{ logz.status_desc }}
                        </el-timeline-item>
                    </el-timeline>
                </el-col>
            </el-row>
            
            <br>
            <el-divider />
            <h5>List Tugas: </h5>
            <div class="border-t"
                v-for="(task, index) in user_task"
                :key="task.user_id">
                
                <p class="text-l font-semibold">
                    {{ task.name }} | 
                    {{ new Date(task.created_at).toLocaleString('id-ID', {
                        day: 'numeric', month: 'long', year: 'numeric',
                        hour: '2-digit', minute: '2-digit'}) 
                    }}
                </p>
                <p>{{ task.task }}</p>
                <el-link type="primary" v-if="task.attachment" :href="`/storage/uploads/${task.attachment}`" target="_blank">klik untuk melihat lampiran</el-link>
                <br>
            </div>
            <!-- <div class="demo-collapse">
                <el-collapse>
                    <el-collapse-item v-for="list in task_list" :key="list.user_id" :title="list.name" :name="list.user_id">
                        <el-timeline>
                            <el-timeline-item v-for="task in list.tasks" :key="task.tr_request_task_id" :timestamp="task.created_at" placement="top">
                                <el-card>
                                    <p>{{ task.task }}</p>
                                    <el-link type="primary" v-if="task.attachment" :href="`/storage/uploads/${task.attachment}`" target="_blank">lihat lampiran</el-link>
                                </el-card>
                            </el-timeline-item>
                        </el-timeline>
                    </el-collapse-item>
                </el-collapse>
            </div>
            <br> -->
            <el-divider />
            <div>
                <h5>lampiran:</h5>
                <div v-for="(attachment, index) in details.file_attachment" :key="index">
                    <el-link type="primary" :href="'/storage/uploads/' + attachment.file_attachment" target="_blank">{{attachment.file_attachment}}</el-link>
                </div>
            </div>
        </div>

        <!-- MODAL CREATE TASK -->
        <el-dialog v-model="dialogFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Tambah tugas</span>
            </template>
            <el-form ref="formTaskRef" :model="formTask" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item :error="getFormError('task')" prop="task" label="Deskripsi Tugas" :required="true">
                    <el-input type="textarea" v-model="formTask.task" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>

                <el-form-item prop="attachment" label="Lampiran">
                    <el-upload
                        drag
                        v-model:file-list="formTask.attachment"
                        class="!w-full"
                        :auto-upload="false"
                        :limit="1"
                        accept="image/jpeg,image/png,application/pdf"
                    >
                        <el-icon class="el-icon--upload"><upload-filled /></el-icon>
                        <div class="el-upload__text">
                        Seret kesini atau <em>klik untuk mengunggah</em>
                        </div>
                        <template #tip>
                        <div class="el-upload__tip">
                            format jpg/png/pdf, maksimal ukuran file 2 MB
                        </div>
                        </template>
                    </el-upload>
                </el-form-item>

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Batalkan</el-button>
                    <el-button class=" flex-grow" type=""
                        @click="addTaskSubmitAction">Tambah Tugas</el-button>
                </span>
            </template>
        </el-dialog>

        <el-dialog v-model="dialogFormCloseVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Tutup Permintaan</span>
            </template>
            <el-form ref="formCloseRef" :model="formTaskClose" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item :error="getFormCloseError('status_close')" prop="status_close" label="Status" :required="false">
                    <el-select v-model="formTaskClose.status_close" filterable clearable placeholder="pilih status" class="!w-full">
                        <el-option v-for="formClose in data_formClose" :key="formClose.value" :label="formClose.value" :value="formClose.value" />
                    </el-select>
                </el-form-item>

                <el-form-item :error="getFormCloseError('catatan_close')" prop="catatan_close" label="keterangan" :required="true">
                    <el-input type="textarea" v-model="formTaskClose.catatan_close" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeDialog">Batalkan</el-button>
                    <el-button class=" flex-grow" type=""
                        @click="closeRequestSubmitAction">Tutup Permintaan</el-button>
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
import axios from 'axios';
import { computed } from 'vue';
import BsButton from '@/Components/BsButton.vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { Workbook } from 'exceljs';
import { saveAs } from 'file-saver';
import BsIcon from '@/Components/BsIcon.vue';
import BsIconButton from '@/Components/BsIconButton.vue';

const details = computed(() => usePage().props.details);
const log_detail = computed(() => usePage().props.log_detail);
// const task_list = computed(() => usePage().props.task_list);
const user_task = computed(() => usePage().props.user_task);
const data_formClose = [
  {
    value: 'Selesai',
    label: 'Selesai',
  },
  {
    value: 'Ditunda',
    label: 'Ditunda',
  },
  {
    value: 'Tidak bisa dilanjutkan',
    label: 'Tidak bisa dilanjutkan',
  },
  {
    value: 'Lainnya',
    label: 'Lainnya',
  }
]

/////////////////////////
// function closeRequestAction(id) {
//     ElMessageBox.confirm(
//         'Apakah anda yakin untuk menutup pekerjaan ini ?',
//         'Warning',
//         {
//             confirmButtonText: 'OK',
//             cancelButtonText: 'Cancel',
//             type: 'warning',
//         }
//     )
//         .then(() => {
//             router.get(route('assignment.close', id), {
//                 onSuccess: (response) => {
//                     console.log('testse');
//                     ElMessage({
//                         message: response.props.flash.message,
//                         type: 'success',
//                     });
//                 },
//                 onError: (errors) => {
//                     console.log(errors);
//                     console.log('tes');
//                     ElMessage({
//                         type: 'error',
//                         message: errors,
//                     })
//                 }
//             });
//         })
//         .catch(() => {
//             ElMessage({
//                 type: 'info',
//                 message: 'Action Canceled',
//             })
//         })
// }

function closeDialog() {
    dialogFormVisible.value = false;
    dialogFormCloseVisible.value = false;
}

const formTaskRef = ref();
const dialogFormVisible = ref(false);

const formTask = useForm({
    tr_request_id: '',
    task: '',
    attachment: [],
});
const formTaskErrors = ref([]);

function getFormError(field, errors = formTaskErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}

function addTaskAction(tr_request_id) {
    dialogFormVisible.value = true;
    console.log(tr_request_id);
    formTask.tr_request_id = tr_request_id;
}
async function addTaskSubmitAction() {
    await formTaskRef.value.validate((valid, _) => {
        if (valid) {
            formTask.post(route('assignment.task'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    formTaskErrors.value = [];
                    dialogFormVisible.value = false;

                    // Refresh the page after success
                    // router.reload();
                },
                onError: (errors) => {
                    formTaskErrors.value = errors;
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
//////////////
////////////// close 
const formCloseRef = ref();
const dialogFormCloseVisible = ref(false);

const formTaskClose = useForm({
    tr_request_id: '',
    catatan_close: '',
    status_close: '',
});
const formTaskCloseErrors = ref([]);

function getFormCloseError(field, errors = formTaskCloseErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}

function closeRequestAction(tr_request_id) {
    dialogFormCloseVisible.value = true;
    formTaskClose.tr_request_id = tr_request_id;
}
async function closeRequestSubmitAction() {
    await formCloseRef.value.validate((valid, _) => {
        if (valid) {
            formTaskClose.post(route('assignment.close'), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    formTaskCloseErrors.value = [];
                    dialogFormCloseVisible.value = false;

                    // Refresh the page after success
                    // router.reload();
                },
                onError: (errors) => {
                    formTaskCloseErrors.value = errors;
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
</script>
