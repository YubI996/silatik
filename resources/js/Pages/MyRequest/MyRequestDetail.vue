<template>
    <Head title="Detail Aduan Saya" />
    <MainLayout title="Detail Aduan Saya">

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
                        <el-descriptions-item v-if="details.status == 4" label="Catatan Close">{{ details.catatan_close }}</el-descriptions-item>

                        <!-- ///////// attachment -->
                        <el-descriptions-item v-if="details.attachment" label="Attachment"><el-link type="primary" :href="details.linkUrl" target="_blank">klik untuk melihat lampiran</el-link></el-descriptions-item>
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
            <!-- Show Image Preview (Optional) -->
            <!-- <div v-if="details.imageUrl">
                <h5>Lampiran Image:</h5>
                <img :src="details.imageUrl" alt="Attachment" style="max-width: 40%; height: auto;" />
            </div>
            <div v-if="details.pdfUrl">
                <h5>Lampiran PDF:</h5>
                <iframe :src="details.pdfUrl" width="60%" height="600px"></iframe>
            </div> -->
            <div>
                <h5>Lampiran:</h5>
                <div v-for="(attachment, index) in details.file_attachment" :key="index">
                    <el-link type="primary" :href="'/storage/uploads/' + attachment.file_attachment" target="_blank">{{attachment.file_attachment}}</el-link>
                </div>
            </div>
        </div>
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

</script>
