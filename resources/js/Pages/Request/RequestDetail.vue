<template>
    <Head title="Detail Aduan" />
    <MainLayout title="Detail Aduan">
        <div v-if="$page.props.flash.message">
            <el-alert :title="$page.props.flash.message" type="success" />
        </div>
        <div v-if="$page.props.errors.message">
            <el-alert :title="$page.props.errors.message" type="error" />
        </div>

        <BsButton class="mx-0" type="primary" icon="pencil" @click="transferRequestAction(details.tr_request_id)" v-if="can('request.transfer') && details.status == 1">Kirim ke Pengawas</BsButton>
        <BsButton class="mx-2" type="success" icon="pencil" @click="assignRequestAction(details.tr_request_id)" v-if="can('request.assign') && details.status == 2">Kirim ke Petugas</BsButton>
        <BsButton class="mx-2" type="danger" icon="pencil" @click="closeRequestAction(details.tr_request_id)" v-if="can('request.transfer')&& details.status != 4">Tutup Aduan</BsButton>

        <div class="flex flex-col mt-4">
            <el-row :gutter="20">
                <el-col :span="16">
                    <el-descriptions
                        title="Detail Aduan"
                        size="small"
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
                        <el-descriptions-item v-if="details.attachment" label="Lampiran"><el-link type="primary" :href="details.linkUrl" target="_blank">klik untuk melihat lampiran</el-link></el-descriptions-item>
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
            <h5 class="mb-2">Daftar Tugas: </h5>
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
                                    <el-link type="primary" v-if="task.attachment" :href="`/storage/uploads/${task.attachment}`" target="_blank">klik untuk melihat lampiran</el-link>
                                </el-card>
                            </el-timeline-item>
                        </el-timeline>
                    </el-collapse-item>
                </el-collapse>
            </div> -->
            <br>
            <el-divider />
            <!-- <br> -->
            <div>
                <h5>Lampiran:</h5>
                <div v-for="(attachment, index) in details.file_attachment" :key="index">
                    <el-link type="primary" :href="'/storage/uploads/' + attachment.file_attachment" target="_blank">{{attachment.file_attachment}}</el-link>
                </div>
            </div>
        </div>

        <!-- ////////Transfer Dialog -->
        <el-dialog v-model="dialogTransferFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Kirim Aduan ke Pengawas</span>
            </template>
            <el-form ref="formTransferRequestRef" :model="formTransferRequest" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item prop="catalog" label="Kategori Aduan">
                    <el-input readonly :value="details.catalog" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="subject" label="Subject">
                    <el-input readonly :value="details.subject" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="description" label="Deskripsi">
                    <el-input readonly type="textarea" :value="details.description" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>

                <el-form-item :error="getTransferFormError('job_owner')" prop="job_owner" label="Pengawas" :required="true">
                    <el-select v-model="formTransferRequest.job_owner" filterable clearable placeholder="Pilih pengawas" class="!w-full">
                        <el-option v-for="owner in job_owner" :key="owner.user_id" :label="owner.name" :value="owner.user_id" />
                    </el-select>
                </el-form-item> 
                

            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeTransferDialog">Batalkan</el-button>
                    <el-button class=" flex-grow" type=""
                        @click="transferRequestSubmitAction">Kirim Aduan</el-button>
                </span>
            </template>
        </el-dialog>

        <!-- ////////Assign Dialog -->
        <el-dialog v-model="dialogAssignFormVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">kirim ke petugas</span>
            </template>
            <el-form ref="formAssignRequestRef" :model="formAssignRequest" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">

                <el-form-item prop="catalog" label="Kategori Aduan">
                    <el-input readonly :value="details.catalog" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="subject" label="Subject">
                    <el-input readonly :value="details.subject" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="description" label="Deskripsi">
                    <el-input readonly type="textarea" :value="details.description" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>

                <el-form-item :error="getAssignFormError('ketua')" prop="ketua" label="Ketua Tim" :required="true">
                    <el-select v-model="formAssignRequest.ketua" filterable clearable placeholder="Pilih Ketua Tim" class="!w-full">
                        <el-option v-for="pelaksana in list_pelaksana" :key="pelaksana.user_id" :label="pelaksana.name" :value="pelaksana.user_id" />
                    </el-select>
                </el-form-item> 
                <el-form-item :error="getAssignFormError('anggota')" prop="anggota" label="Anggota" :required="false">
                    <el-select v-model="formAssignRequest.anggota" multiple filterable clearable placeholder="Pilih Anggota" class="!w-full">
                        <el-option v-for="pelaksana in list_pelaksana" :key="pelaksana.user_id" :label="pelaksana.name" :value="pelaksana.user_id" />
                    </el-select>
                </el-form-item>
                
            </el-form>
            <template #footer>
                <span class="dialog-footer flex">
                    <el-button class=" flex-grow" @click="closeAssignDialog">Batalkan</el-button>
                    <el-button class=" flex-grow" type=""
                        @click="assignRequestSubmitAction">Kirim Aduan</el-button>
                </span>
            </template>
        </el-dialog>

        <el-dialog v-model="dialogFormCloseVisible" width="500px" :append-to-body="true" :destroy-on-close="true"
            class="!rounded-xl">
            <template #header>
                <span class="font-bold text-lg">Tutup Aduan</span>
            </template>
            <el-form ref="formCloseRef" :model="formTaskClose" label-width="200px" label-position="top"
                require-asterisk-position="right" autocomplete="off">
                <div>Tutup laporan aduan sekarang?</div>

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
                        @click="closeRequestSubmitAction">Tutup Aduan</el-button>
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
const job_owner = computed(() => usePage().props.job_owner);
const list_pelaksana = computed(() => usePage().props.list_pelaksana);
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

/////////////// DIALOG TRANSFER ACTION
const dialogTransferFormVisible = ref(false);
const formTransferRequestRef = ref();
const formTransferRequest = useForm({
    job_owner: '',    
    tr_request_id: '',    
});
const formTransferRequestErrors = ref([]);
function getTransferFormError(field, errors = formTransferRequestErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}
function closeTransferDialog() {
    dialogTransferFormVisible.value = false;
}
function transferRequestAction(id) {
    dialogTransferFormVisible.value = true;

    formTransferRequest.job_owner = '';
    formTransferRequest.tr_request_id = id;
}
async function transferRequestSubmitAction() {
    await formTransferRequestRef.value.validate(async (valid, _) => {
        if (valid) {
            formTransferRequest.post(route('request.transfer', formTransferRequest.tr_request_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    formTransferRequestErrors.value = [];
                    dialogTransferFormVisible.value = false;

                    router.visit('/requests');
                },
                onError: (errors) => {
                    formTransferRequestErrors.value = errors;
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
/////////////// DIALOG ASSIGN ACTION
const dialogAssignFormVisible = ref(false);
const formAssignRequestRef = ref();
const formAssignRequest = useForm({
    tr_request_id: '',    
    ketua: '',    
    anggota: '',    
});
const formAssignRequestErrors = ref([]);
function getAssignFormError(field, errors = formAssignRequestErrors.value) {
    if (!errors && !errors.length) {
        return false
    }
    if (errors[field]) {
        return errors[field]
    }
}
function closeAssignDialog() {
    dialogAssignFormVisible.value = false;
}
function assignRequestAction(id) {
    dialogAssignFormVisible.value = true;

    formAssignRequest.tr_request_id = id;
    formAssignRequest.ketua = '';
    formAssignRequest.anggota = [];
}
async function assignRequestSubmitAction() {
    await formAssignRequestRef.value.validate(async (valid, _) => {
        if (valid) {
            formAssignRequest.post(route('request.assign', formAssignRequest.tr_request_id), {
                onSuccess: (response) => {
                    ElMessage({
                        message: response.props.flash.message,
                        type: 'success',
                    });
                    formAssignRequestErrors.value = [];
                    dialogAssignFormVisible.value = false;

                    router.visit('/requests');
                },
                onError: (errors) => {
                    formAssignRequestErrors.value = errors;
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

///////////////////
function closeDialog() {
    dialogFormCloseVisible.value = false;
}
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
            formTaskClose.post(route('request.bypassclose'), {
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
