<template>
    <Head title="Home" />
    <MainLayout title="Home">
      <!-- <Welcome class="mb-6" /> -->

      <div class="bg-white rounded-xl border border-gray-400 p-6 lg:p-8">
        <h3>Buat Aduan Baru</h3>
        <div class="p-4">

            <!-- Step navigation -->
            <el-steps :active="activeStep" finish-status="success">
                <el-step title="Step 1"></el-step>
                <el-step title="Step 2"></el-step>
                <el-step title="Step 3"></el-step>
            </el-steps>

            <!-- Step 1 form -->
            <el-form v-if="activeStep === 0" :model="formMyRequest" :rules="rules" ref="formRef" label-position="top">
                <br>
                <el-form-item prop="ms_report_catalog_id" label="Katalog Aduan" :required="true">
                    <el-radio-group v-model="formMyRequest.ms_report_catalog_id">
                      <el-radio v-for="catalog in report_catalogs" :key="catalog.ms_report_catalog_id" :value="catalog.ms_report_catalog_id" size="large" border @change="handleCatalogChange(formMyRequest.ms_report_catalog_id, catalog.report_name)">{{catalog.report_name}}</el-radio>
                  </el-radio-group>
                </el-form-item>
                <div>
                  <BsButton class="w-32" type="primary" @click="nextStep">Lanjut</BsButton>
                </div>
            </el-form>

            <!-- Step 2 form -->
            <el-form v-if="activeStep === 1" :model="formMyRequest" ref="formRef" label-position="top">    
                <br>      
                <el-form-item prop="ms_object_pelaporan_id" label="Object Pelaporan" :required="true">
                    <el-select v-model="formMyRequest.ms_object_pelaporan_id" filterable clearable placeholder="Select Object Pelaporan" class="!w-full">
                        <el-option v-for="object in Pelaporan" :key="object.ms_object_pelaporan_id" :label="object.object_pelaporan" :value="object.ms_object_pelaporan_id" />
                    </el-select>
                </el-form-item>     
                <el-form-item prop="subject" label="Subject" :required="true">
                    <el-input v-model="formMyRequest.subject" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="description" label="Deskripsi" :required="true">
                    <el-input type="textarea" v-model="formMyRequest.description" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item prop="no_telephone" label="No Telephone" :required="true">
                    <el-input type="number" v-model="formMyRequest.no_telephone" autocomplete="one-time-code" autocorrect="off" spellcheck="false" class="!w-full" />
                </el-form-item>
                <el-form-item
                    v-for="(field, index) in formMyRequest.fields"
                    :key="index"
                    :label="field.label"
                >
                    <el-input v-model="formMyRequest.fields[index].value" class="!w-full" type="text"/>
                </el-form-item>
                <el-form-item prop="attachment" label="Lampiran">
                    <el-upload
                        drag
                        v-model:file-list="formMyRequest.attachment"
                        class="!w-full"
                        multiple
                        :auto-upload="false"
                        :limit="5"
                        :on-preview="handlePreview"
                        :on-remove="handleRemove"
                        :before-remove="beforeRemove"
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

                <el-button @click="prevStep">Kembali</el-button>
                <BsButton class="w-32" type="primary" @click="nextStep">Lanjut</BsButton>
            </el-form>

            <!-- Step 3 confirmation -->
            <el-form v-if="activeStep === 2" :model="formMyRequest" ref="formRef">
                <br>
                <el-descriptions
                  title="Detail Aduan"
                  size="small"
                  :column="1"
                  border
                >
                  <el-descriptions-item label="Katalog Aduan">{{ formMyRequest.catalog }}</el-descriptions-item>
                  <el-descriptions-item label="Subject">{{ formMyRequest.subject }}</el-descriptions-item>
                  <el-descriptions-item label="Deskripsi">{{ formMyRequest.description }}</el-descriptions-item>
                  <el-descriptions-item label="No Telp / Phone">{{ formMyRequest.no_telephone }}</el-descriptions-item>
                  <!-- /// custom field -->
                  <el-descriptions-item v-for="(field, index) in formMyRequest.fields" :key="index" :label="formMyRequest.fields[index].label">{{ formMyRequest.fields[index].value }}</el-descriptions-item>
                </el-descriptions>
                <br>
                <!-- Show Image Preview (Optional) -->
                <h5>File Attachment:</h5>
                <div v-for="(attachment, index) in formMyRequest.attachment" :key="index" class="text-sm">
                    {{attachment.name}}
                </div>
                <br>
                <div class="sample-captcha flex mb-4">
                    <div class="mr-2">
                        <el-form-item prop="captcha" label="Captcha Code">
                            <el-input size="large" type="text" v-model="inputValue" />
                        </el-form-item>
                    </div>
                    <VueClientRecaptcha
                        :value="inputValue"
                        @getCode="getCaptchaCode"
                        @isValid="checkValidCaptcha"
                    />
                </div>
                <br>
                <el-button @click="prevStep">Kembali</el-button>
                <el-button @click="submitForm">Submit</el-button>
                <!-- <BsButton class="w-32" type="success" @click="submitForm">Submit</BsButton> -->
            </el-form>

        </div>
      </div>
      <br>
      <hr>
      <div v-if="can('dashboard.browse')" v-loading="loading" element-loading-text="Loading..." class="">
        <section class="bg-white py-14 bg-cover" style="">
                <div class="grid grid-cols-4 gap-4 mb-6 bg-white shadow rounded-lg border border-gray-400">
                    <div class="p-6">
                        <highcharts :options="chartSubmit" v-if="chartSubmit.series.length"></highcharts>
                    </div>
                    <div class="p-6">
                        <highcharts :options="chartWaiting" v-if="chartWaiting.series.length"></highcharts>
                    </div>
                    <div class="p-6">
                        <highcharts :options="chartInProgress" v-if="chartInProgress.series.length"></highcharts>
                    </div>
                    <div class="p-6">
                        <highcharts :options="chartClose" v-if="chartClose.series.length"></highcharts>
                    </div>
                </div>
        </section>
        <section class="bg-white pb-14 bg-cover" style="">
            <div class="w-full bg-white p-4 rounded-lg overflow-hidden border border-gray-400">
                <div class="flex justify-between">
                    <div class="text-xl font-semibold text-blue-900">Laporan aduan per kategori</div>
                    <div>
                        <el-select
                            v-model="selectedTahun"
                            @change="handleSelectedChange"
                            placeholder="Select"
                            size="large"
                            style="width: 240px"
                        >
                        <el-option
                            v-for="item in listTahun"
                            :key="item.value"
                            :label="item.label"
                            :value="item.value"
                        />
                        </el-select>
                    </div>
                </div>
                <div class="py-1 text-sm font-semibold">
                    <el-radio-group v-model="selectedKategori" @change="handleSelectedChange">
                        <el-radio value="0" size="large" border >All</el-radio>
                        <el-radio v-for="catalog in report_catalogs" :key="catalog.ms_report_catalog_id" :value="catalog.ms_report_catalog_id" size="large" border >{{catalog.report_name}}</el-radio>
                    </el-radio-group>
                </div>
                <br>
                <div class="text-center py-1 text-xl font-semibold">
                    100% ({{totalAllAduan}})
                </div>
                <!-- <div class="flex rounded-lg" v-for="(item, index) in all_aduan" :key="index"> -->
                <div class="flex rounded-lg" v-if="all_aduan.length">
                    <div class="bg-green-300 p-4 text-center text-sm text-black" :style="{ width: ((all_aduan[0].total * 100) / totalAllAduan) + '%' }">
                        {{((all_aduan[0].total * 100) / totalAllAduan).toFixed(2) + '%'}}
                    </div>
                    <div class="bg-red-300 p-4 text-center text-sm text-black" :style="{ width: ((all_aduan[1].total * 100) / totalAllAduan) + '%' }">
                        {{((all_aduan[1].total * 100) / totalAllAduan).toFixed(2) + '%'}}
                    </div>
                    <div class="bg-yellow-300 p-4 text-center text-sm text-black" :style="{ width: ((all_aduan[2].total * 100) / totalAllAduan) + '%' }">
                        {{((all_aduan[2].total * 100) / totalAllAduan).toFixed(2) + '%'}}
                    </div>
                    <div class="bg-blue-300 p-4 text-center text-sm text-black" :style="{ width: ((all_aduan[3].total * 100) / totalAllAduan) + '%' }">
                        {{((all_aduan[3].total * 100) / totalAllAduan).toFixed(2) + '%'}}
                    </div>
                </div>
            </div>
        </section>
        <section class="bg-white pb-14 bg-cover" style="">
                <div class="grid grid-cols-4 gap-4 mb-6" v-if="all_aduan.length">
                    <div class="bg-green-200 shadow rounded-lg p-6">
                        <div class="text-blue-900 font-semibold">Aduan Diterima</div>
                        <div class="text-3xl font-bold text-blue-900">{{ all_aduan[0].total }}</div>
                    </div>
                    <div class="bg-red-200 shadow rounded-lg p-6">
                        <div class="text-blue-900 font-semibold">Menunggu Penugasan</div>
                        <div class="text-3xl font-bold text-blue-900">{{ all_aduan[1].total }}</div>
                    </div>
                    <div class="bg-yellow-200 shadow rounded-lg p-6">
                        <div class="text-blue-900 font-semibold">Dalam Pengerjaan</div>
                        <div class="text-3xl font-bold text-blue-900">{{ all_aduan[2].total }}</div>
                    </div>
                    <div class="bg-blue-200 shadow rounded-lg p-6">
                        <div class="text-blue-900 font-semibold">Selesai</div>
                        <div class="text-3xl font-bold text-blue-900">{{ all_aduan[3].total }}</div>
                    </div>
                </div>
        </section>
        <section class="bg-white pb-14 bg-cover" style="">
            <div class="grid grid-cols-2 gap-2 mb-6 bg-white shadow rounded-lg ">
                    <div class="p-6 bg-gray-300">
                        <highcharts :options="barChart"></highcharts>
                    </div>
                    <div class="p-6 bg-gray-300">
                        <highcharts :options="barChart1"></highcharts>
                    </div>
                </div>
        </section>
      </div>
    </MainLayout>
</template>
<style>
@import url("/node_modules/vue-client-recaptcha/dist/style.css");
.vue_client_recaptcha {
    padding: 10px !important;
}
</style>
<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { can } from '@/Core/Helpers/permission-check';
import axios from 'axios';
import { computed } from 'vue';
import { UploadProps, UploadUserFile, UploadFile  } from 'element-plus';

import { ref, onMounted } from 'vue';
import { ElLoading } from "element-plus";
import BsButton from '@/Components/BsButton.vue';
import VueClientRecaptcha from 'vue-client-recaptcha'

const report_catalogs = computed(() => usePage().props.report_catalogs);
const object_pelaporan = computed(() => usePage().props.object_pelaporan);

const Pelaporan = ref(object_pelaporan.value);

//////////////////////////////
//////////////////////////////
//////////////////////////////

const activeStep = ref(0);
const imageUrl = ref('');  // To show the image preview
const pdfUrl = ref('');  // To show the image preview

const formMyRequest = useForm({
    tr_my_request_id: '',
    tr_my_request_uuid: '',
    ms_report_catalog_id: '',
    ms_object_pelaporan_id: '',
    catalog: '',
    subject: '',
    description: '',
    no_telephone: '',
    attachment: [],
    created_at: '',
    updated_at: '',
    deleted_at: '',
    created_by: '',
    updated_by: '',
    fields:[]
});

const rules = {
  // name: [{ required: true, message: 'Name is required', trigger: 'blur' }],
  // email: [{ required: true, message: 'Email is required', trigger: 'blur' }],
  ms_report_catalog_id: [
    {
      required: true,
      message: 'Please select report catalog',
      trigger: 'change',
    },
  ],
};

// Reference to the form component
const formRef = ref(null);

// Move to the next step after validation
const nextStep = () => {

  formRef.value.validate((valid) => {
    if (valid) {
      activeStep.value += 1;
    } else {
      console.log('Validation failed!');
      return false;
    }
  });
};

// Move to the previous step
const prevStep = () => {
  activeStep.value -= 1;
};

// Function to handle file change (upload)
const handleChange = (file) => {
  console.log('tes');
  console.log(file.raw.type);

  // Check if the file is an image
    if (file.raw.type.startsWith('image/')) {
      imageUrl.value = '';
      imageUrl.value = URL.createObjectURL(file.raw);
    } 
    // Check if the file is a PDF
    else if (file.raw.type === 'application/pdf') {
      pdfUrl.value = '';
      pdfUrl.value = URL.createObjectURL(file.raw);
    } 
    else {
      console.log('File type not supported for preview');
    }
};

/* pass value to captcha  */
const inputValue = ref(null);
const isCaptchaValid = ref(false);
const getCaptchaCode = (value) => {
    /* you can access captcha code */
    // console.log(value);
};
const checkValidCaptcha = (value) => {
    /* expected return boolean if your value and captcha code are same return True otherwise return False */
    console.log(value);
    if (value) {
        isCaptchaValid.value = true;
    } else {
        isCaptchaValid.value = false;
    }
};

// Submit the form in the last step
const submitForm = () => {
    if (isCaptchaValid.value === false) {
         ElMessage({
             message: 'Captcha tidak valid',
             type: 'error',
         });
         return;
         
    }
    formRef.value.validate((valid) => {
        if (valid) {
                formMyRequest.post(route('my_request.create'), {
                onSuccess: (response) => {
                    console.log(2);
                        ElMessage({
                            message: response.props.flash.message,
                            type: 'success',
                        });
                        router.visit('/my-requests');
                    },
                    onError: (errors) => {
                    console.log(3);
                        if('message' in errors){
                            ElMessage({
                                message: errors.message,
                                type: 'error',
                            });
                        }
                    }
                });
                // console.log(1);
        } else {
        console.log('Form validation failed!');
        return false;
        }
    });
};

function handleCatalogChange(value, catalog) {
    console.log('Selected catalog ID:', value);
    formMyRequest.catalog = catalog;
    // Perform additional actions here based on the selected provider

    // Reset additional fields
    formMyRequest.fields = [];
    axios.get(route('report_catalog.getCatalogPertanyaan',value))
        .then((response) => {
            var responseData = response.data;
            responseData.data.forEach(function (data) {
                formMyRequest.fields.push({ label: data.value, model: data.param, value: '' });
            });
        })
        .catch((error) => {
            var errorResponseData = error.response.data;
            ElMessage({
                message: errorResponseData.message,
                type: 'error',
            });
        });

    axios.get(route('report_catalog.getObjectPelaporan',value))
        .then((response) => {
            var responseData = response.data;
            console.log(responseData.data);
            Pelaporan.value = responseData.data;
        })
        .catch((error) => {
            var errorResponseData = error.response.data;
            ElMessage({
                message: errorResponseData.message,
                type: 'error',
            });
        });

  console.log(Pelaporan.value);
}

const beforeRemove = (uploadFile, uploadFiles) => {
  return ElMessageBox.confirm(
    `Cancel the transfer of ${uploadFile.name} ?`
  ).then(
    () => true,
    () => false
  )
}
//////////////////////////////
//////////////////////////////
//////////////////////////////
    const loading = ref(false);

    const selectedKategori = ref('0')
    const selectedTahun = ref('2024')

    const listTahun = [
      {
          value: '2024',
          label: '2024',
      },
      {
          value: '2025',
          label: '2025',
      },
      {
          value: '2026',
          label: '2026',
      },
      {
          value: '2027',
          label: '2027',
      },
      {
          value: '2028',
          label: '2028',
      },
    ]

    // Month name map
    const monthNames = {
      "01": "Januari",
      "02": "Februari",
      "03": "Maret",
      "04": "April",
      "05": "Mei",
      "06": "Juni",
      "07": "Juli",
      "08": "Agustus",
      "09": "September",
      "10": "Oktober",
      "11": "November",
      "12": "Desember",
    };

    const all_aduan = ref([]);
    const chartSubmit = ref({
        chart: {
            type: 'pie',
            height: 300,  // Set the height of the chart in pixels
            events: {
                render() {
                    const chart = this;
                    const total = chart.series[0].data.reduce((sum, point) => sum + point.y, 0);
                    // Add total value text in the center
                    if (!chart.customText) {
                        chart.customText = chart.renderer.text(
                            `Total: ${total}`,
                            chart.plotLeft + chart.plotWidth / 2,
                            chart.plotTop + chart.plotHeight / 2
                        )
                        .css({
                            fontSize: '16px',
                            fontWeight: 'bold',
                            color: '#333',
                            textAlign: 'center'
                        })
                        .attr({ align: 'center', zIndex: 5 })
                        .add();
                    } else {
                        chart.customText.attr({ text: `Total: ${total}` });
                    }
                }
            }
        },
        title: {
            text: 'Aduan Masuk'
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                borderRadius: 8,
                dataLabels: [{
                    enabled: false,
                    distance: 20,
                    format: '{point.name}'
                }, {
                    enabled: true,
                    distance: -15,
                    // format: '{point.percentage:.0f}%',
                    format: '{point.y}',
                    style: {
                        fontSize: '0.9em'
                    }
                }],
                showInLegend: false
            }
        },
        colors: ['#BDEDDC', '#FABCBE', '#F4E986', '#A5D9F3'],
        series: []
    });
    const chartWaiting = ref({
        chart: {
            type: 'pie',
            height: 300,  // Set the height of the chart in pixels
            events: {
                render() {
                    const chart = this;
                    const total = chart.series[0].data.reduce((sum, point) => sum + point.y, 0);
                    // Add total value text in the center
                    if (!chart.customText) {
                        chart.customText = chart.renderer.text(
                            `Total: ${total}`,
                            chart.plotLeft + chart.plotWidth / 2,
                            chart.plotTop + chart.plotHeight / 2
                        )
                        .css({
                            fontSize: '16px',
                            fontWeight: 'bold',
                            color: '#333',
                            textAlign: 'center'
                        })
                        .attr({ align: 'center', zIndex: 5 })
                        .add();
                    } else {
                        chart.customText.attr({ text: `Total: ${total}` });
                    }
                }
            }
        },
        title: {
            text: 'Tunggu Penugasan'
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                borderRadius: 8,
                dataLabels: [{
                    enabled: false,
                    distance: 20,
                    format: '{point.name}'
                }, {
                    enabled: true,
                    distance: -15,
                    // format: '{point.percentage:.0f}%',
                    format: '{point.y}',
                    style: {
                        fontSize: '0.9em'
                    }
                }],
                showInLegend: false
            }
        },
        colors: ['#BDEDDC', '#FABCBE', '#F4E986', '#A5D9F3'],
        series: []
    });
    const chartInProgress = ref({
        chart: {
            type: 'pie',
            height: 300,  // Set the height of the chart in pixels
            events: {
                render() {
                    const chart = this;
                    const total = chart.series[0].data.reduce((sum, point) => sum + point.y, 0);
                    // Add total value text in the center
                    if (!chart.customText) {
                        chart.customText = chart.renderer.text(
                            `Total: ${total}`,
                            chart.plotLeft + chart.plotWidth / 2,
                            chart.plotTop + chart.plotHeight / 2
                        )
                        .css({
                            fontSize: '16px',
                            fontWeight: 'bold',
                            color: '#333',
                            textAlign: 'center'
                        })
                        .attr({ align: 'center', zIndex: 5 })
                        .add();
                    } else {
                        chart.customText.attr({ text: `Total: ${total}` });
                    }
                }
            }
        },
        title: {
            text: 'Dalam Pengerjaan'
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                borderRadius: 8,
                dataLabels: [{
                    enabled: false,
                    distance: 20,
                    format: '{point.name}'
                }, {
                    enabled: true,
                    distance: -15,
                    // format: '{point.percentage:.0f}%',
                    format: '{point.y}',
                    style: {
                        fontSize: '0.9em'
                    }
                }],
                showInLegend: false
            }
        },
        colors: ['#BDEDDC', '#FABCBE', '#F4E986', '#A5D9F3'],
        series: []
    });
    const chartClose = ref({
        chart: {
            type: 'pie',
            height: 300,  // Set the height of the chart in pixels
            events: {
                render() {
                    const chart = this;
                    const total = chart.series[0].data.reduce((sum, point) => sum + point.y, 0);
                    // Add total value text in the center
                    if (!chart.customText) {
                        chart.customText = chart.renderer.text(
                            `Total: ${total}`,
                            chart.plotLeft + chart.plotWidth / 2,
                            chart.plotTop + chart.plotHeight / 2
                        )
                        .css({
                            fontSize: '16px',
                            fontWeight: 'bold',
                            color: '#333',
                            textAlign: 'center'
                        })
                        .attr({ align: 'center', zIndex: 5 })
                        .add();
                    } else {
                        chart.customText.attr({ text: `Total: ${total}` });
                    }
                }
            }
        },
        title: {
            text: 'Selesai'
        },
        plotOptions: {
            series: {
                allowPointSelect: true,
                cursor: 'pointer',
                borderRadius: 8,
                dataLabels: [{
                    enabled: false,
                    distance: 20,
                    format: '{point.name}'
                }, {
                    enabled: true,
                    distance: -15,
                    // format: '{point.percentage:.0f}%',
                    format: '{point.y}',
                    style: {
                        fontSize: '0.9em'
                    }
                }],
                showInLegend: false
            }
        },
        colors: ['#BDEDDC', '#FABCBE', '#F4E986', '#A5D9F3'],
        series: []
    });

    const barChart = ref({
            chart: {
                type: 'column'
            },
            title: {
                text: 'Aduan Masuk'
            },
            xAxis: {
                type: 'category',
                labels: {
                    autoRotation: [-45, -90],
                    style: {
                        fontSize: '13px',
                        fontFamily: 'Verdana, sans-serif'
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Aduan'
                }
            },
            legend: {
                enabled: false
            },
            tooltip: {
                pointFormat: 'Jumlah aduan: <b>{point.y}</b>'
            },
            series: [{
                name: 'Aduan',
                colors: [
                    '#BDEDDC'
                ],
                colorByPoint: true,
                groupPadding: 0,
                data: [],
                dataLabels: {
                    enabled: true,
                    rotation: -90,
                    color: '#FFFFFF',
                    inside: true,
                    verticalAlign: 'top',
                    format: '{point.y}', // one decimal
                    y: 10, // 10 pixels down from the top
                    style: {
                        fontSize: '13px',
                        fontFamily: 'Verdana, sans-serif'
                    }
                }
            }]

        });

    const barChart1 = ref({
            chart: {
                type: 'column'
            },
            title: {
                text: 'Aduan Selesai'
            },
            xAxis: {
                type: 'category',
                labels: {
                    autoRotation: [-45, -90],
                    style: {
                        fontSize: '13px',
                        fontFamily: 'Verdana, sans-serif'
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Aduan'
                }
            },
            legend: {
                enabled: false
            },
            tooltip: {
                pointFormat: 'Jumlah aduan: <b>{point.y:.1f}</b>'
            },
            series: [{
                name: 'Aduan',
                colors: [
                    '#A5D9F3'
                ],
                colorByPoint: true,
                groupPadding: 0,
                data: [],
                dataLabels: {
                    enabled: true,
                    rotation: -90,
                    color: '#FFFFFF',
                    inside: true,
                    verticalAlign: 'top',
                    format: '{point.y:.1f}', // one decimal
                    y: 10, // 10 pixels down from the top
                    style: {
                        fontSize: '13px',
                        fontFamily: 'Verdana, sans-serif'
                    }
                }
            }]

        });

    function handleSelectedChange() {
        fetchData(selectedKategori,selectedTahun);
    }

    const fetchData = async (selectedKategori,selectedTahun) => {
        loading.value = true;
        try {
            const response = await axios.get(`/chartDashboardHome`, {
                params: {kategori : selectedKategori.value, tahun : selectedTahun.value}
            });

            console.log(response)

            if (response) {
              
              chartSubmit.value.series = [
              {
                  colorByPoint: true,
                  innerSize: '65%',
                  data: response.data.aduan_submit,
              },
              ];
              chartWaiting.value.series = [
              {
                  colorByPoint: true,
                  innerSize: '65%',
                  data: response.data.aduan_waiting,
              },
              ];
              chartInProgress.value.series = [
              {
                  colorByPoint: true,
                  innerSize: '65%',
                  data: response.data.aduan_inprogress,
              },
              ];
              chartClose.value.series = [
              {
                  colorByPoint: true,
                  innerSize: '65%',
                  data: response.data.aduan_close,
              },
              ];

              ///
              barChart.value.series[0].data = response.data.bar_aduan_masuk.map((item) => {
                  const [year, month] = item.month.split("-");
                  return [monthNames[month], item.total_requests];
              });
              barChart1.value.series[0].data = response.data.bar_aduan_selesai.map((item) => {
                  const [year, month] = item.month.split("-");
                  return [monthNames[month], item.total_requests];
              });

              //
              all_aduan.value = response.data.all_aduan;
            }
            console.log(all_aduan);
            loading.value = false
        } catch (error) {
            loading.value = false
            console.error("Error fetching chart data:", error);
        }
    };

    onMounted(() => {
        fetchData(selectedKategori,selectedTahun);
    });

    // Computed property
    const totalAllAduan = computed(() => {
        return all_aduan.value.reduce((sum, item) => sum + item.total, 0);
    });
</script>
