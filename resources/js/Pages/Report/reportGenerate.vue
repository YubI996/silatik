<template>
    <Head title="Report Generate" />
    <MainLayout title="Report Generate">
        <div class="bg-gray-100 border-gray-200 shadow rounded-lg p-6">
            <el-form v-model="form" label-width="150px" style="max-width: 600px">
                <el-form-item label="pilih user">
                    <el-select
                        v-model="form.selectedUser"
                        placeholder="Select"
                        style="width: 240px"
                    >
                        <el-option
                            v-for="item in user"
                            :key="item.user_id"
                            :label="item.name"
                            :value="item.user_id"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="jarak tanggal">
                    <el-col :span="11">
                        <el-date-picker
                            v-model="form.selectedStartdate"
                            type="date"
                            placeholder="start date"
                            style="width: 100%"
                        />
                    </el-col>
                    <el-col :span="2" class="text-center">
                        <span class="text-gray-500">-</span>
                    </el-col>
                    <el-col :span="11">
                        <el-date-picker
                            v-model="form.selectedEnddate"
                            type="date"
                            placeholder="end date"
                            style="width: 100%"
                        />
                    </el-col>
                </el-form-item>
                <el-form-item>
                    <el-button plain type="danger" @click="downloadPDF">Generate PDF</el-button>
                    <el-button plain type="success" @click="downloadXlsx">Generate XLSX</el-button>
                    <el-button>Cancel</el-button>
                </el-form-item>
            </el-form>
        </div>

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

const form = useForm({
    selectedStartdate: '',
    selectedEnddate: '',
    selectedUser: '',
});

const user = computed(() => usePage().props.user);

const downloadPDF = async () => {
    try {
        const response = await axios.post('/generate-pdf', form, {
            responseType: 'blob', // Ensure the response is treated as a file
        });

        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'report silatik.pdf');
        document.body.appendChild(link);
        link.click();
    } catch (error) {
        console.error('Error generating PDF:', error);
    }
};
const downloadXlsx = async () => {
    try {
        const response = await axios.post('/generate-xlsx', form, {
            responseType: 'blob', // Ensure the response is treated as a file
        });

        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'report silatik.xlsx');
        document.body.appendChild(link);
        link.click();
    } catch (error) {
        console.error('Error generating xlsx:', error);
    }
};

</script>
