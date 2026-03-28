<template>

    <Head title="Landing Page" />

    <div class="min-h-screen text-white">
        <!-- ////////header -->
        <div :class="bgColor" @scroll="handleScroll" ref="scrollContainer">
            <div className="mb-[100px] lg:mb-[0px] top-0 w-full z-30 transition-colors duration-300">
            <!-- <div className="fixed top-0 w-full z-30 transition-colors duration-300"> -->
                <nav className="max-w-screen-xl px-6 sm:px-8 lg:px-8 mx-auto grid grid-flow-col py-6 sm:py-4">
                    <div className="col-start-1 col-end-2 flex items-center">
                        <img src="/images/logo/SILATIK.png" class="h-8 w-auto" />
                    </div>
                    <ul className="hidden lg:flex col-start-4 col-end-8 text-black-500  items-center">
                    </ul>
                    <div className="col-start-10 col-end-12 font-medium flex justify-end items-center">
                        <!-- <button className="text-blue-800 mx-2 sm:mx-4 capitalize tracking-wide hover:text-blue-900 transition-all" @click="signInAction">
                            FAQ
                        </button> -->
                        <button className="text-blue-800 mx-2 sm:mx-4 capitalize tracking-wide hover:text-blue-900 transition-all" @click="seeDetailLaporan">
                            Detail Laporan
                        </button>
                        <button className="text-blue-800 mx-2 sm:mx-4 capitalize tracking-wide hover:text-blue-900 transition-all" @click="signInAction">
                            Login
                        </button>
                    </div>
                </nav>
            </div>
        </div>

        <div class="mb-[100px] lg:mb-[0px] mx-auto gap-4">
            <main class="h-[650px] bg-cover bg-center flex items-center justify-center md-12 lg:px-[150px]" style="background-image: url('/images/BG.svg');">
                <div class="bg-white bg-opacity-80 rounded-xl shadow-md grid grid-cols-6 gap-4 md:gap-6">
                    <div class="col-span-12 space-y-6 xl:col-span-7">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                            <div class="items-center" style="align-self: center;">
                                <div class="uppercase tracking-wide text-4xl text-sky-600 font-semibold pl-12">SILATIK</div>
                                <br>
                                <div class="pl-12 mt-2 text-black-500">Mari bersama wujudkan pelayanan yang lebih baik dengan melaporkan setiap kendala yang Anda alami melalui <b>SILATIK!</b> Jika Anda mengalami kesulitan dalam mengakses layanan digital, wifi gratis, menemukan error pada aplikasi atau website, atau memiliki kekhawatiran terkait keamanan data, jangan ragu untuk melaporkannya. Dengan partisipasi Anda, Pemerintah Kota Bontang dapat segera menindaklanjuti dan meningkatkan kualitas layanan. Gunakan SILATIK sekarang dan jadilah bagian dari perubahan menuju pelayanan yang lebih optimal!</div>
                                <br>
                                <div class="pl-12">
                                    <BsButton type="primary" @click="signInAction">Sampaikan Aduan</BsButton>
                                </div>
                            </div>
                            <div class="md:shrink-0 p-8">
                                <el-carousel motion-blur class="max-w-[80%] sm:max-w-full max-h-auto lg:h-[400px]">
                                    <el-carousel-item v-for="item in banner" :key="item.images">
                                        <img class="object-cover sm:p-4 sm:m-1 max-w-[90%] sm:max-w-full max-h-auto" :src="'/storage/uploads/banner/' + item.images" alt="">
                                    </el-carousel-item>
                                </el-carousel>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <section class="text-blue-900 gap-4 lg:px-[150px]" style="">
            <div class="text-center bg-white text-blue-900 rounded-xl shadow-md overflow-hidden min-w-screen p-10 lg:mt-[-50px] ">
                <h2 class="text-3xl font-bold mb-4">Cari nomor aduanmu disini</h2>
                <div class="flex items-center justify-center space-x-2">
                    <el-input
                        v-model="no_tiket"
                        style="width:400px !important;"
                        type="text"
                        size="large"
                        placeholder="Input nomor tiket atau subject aduan anda"
                    />
                    <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded focus:border-500" @click="cariAduan()">Cari</button>
                </div>
                <div class="p-8">
                    <DxDataGrid
                        :data-source="laporan_aduan"
                        key-expr="tr_request_id"
                        :allow-column-resizing="true"
                        :show-borders="true"
                        column-resizing-mode="widget"
                        :column-min-width="50"
                        :column-auto-width="true"
                    >
                        <DxPaging :page-size="5" />
                        <DxPager :visible="true" :allowed-page-sizes="[5, 10, 20, 50]" :show-page-size-selector="true" />
                        <DxColumn data-field="catalog" caption="Kategori pelaporan" :allowHeaderFiltering="false" />
                        <DxColumn data-field="no_ticket" caption="Nomor tiket" :allowHeaderFiltering="false" />
                        <DxColumn data-field="subject" caption="Subject" :allowHeaderFiltering="false" />
                        <DxColumn data-field="pelapor" caption="Pelapor" :allowHeaderFiltering="false" />
                        <DxColumn data-field="status_desc" caption="Status pelaporan" :allowHeaderFiltering="false" />
                        <!-- <DxColumn :fixed="true" fixed-position="right" cell-template="action" width="60" alignment="center" :allowExporting="false" :showInColumnChooser="false" />
                        <template #action="{ data }">
                            <div class="cursor-pointer" @click="detailsLaporanAction(data.data)">
                                <BsIcon icon="eye" class="mr-2" />
                            </div>
                        </template> -->
                    </DxDataGrid>
                </div>
            </div>
        </section>

        <section class="mx-10 mt-8 gap-4 lg:px-[150px] lg:mt-[70px]" style="background-image: url('/images/Pattern wave.svg');">
            <div class="min-w-screen">
                <div class="flex flex-wrap lg:flex-nowrap gap-4">
                    <div class="" style="align-self: center;flex-basis: 35%;">
                        <div class="uppercase tracking-wide text-4xl text-blue-900 font-bold">Kategori Aduan</div>
                        <p class="mt-2 mr-16 text-black-500">Anda bisa menyampaikan aduan terkait kategori-kategori berikut</p>
                    </div>
                    <el-scrollbar class="" style="flex-basis: 65%;">
                        <div class="flex flex-wrap md:flex-nowrap">
                            <div v-for="(item, index) in category_aduan" :key="index" class="scrollbar-demo-item">
                                <div :class="getItemStyle(index)" >
                                    <div :class="getSubItemStyle(index)">{{item}}</div>
                                </div>
                            </div>
                        </div>
                    </el-scrollbar>
                </div>
            </div>
        </section>

        <section class="py-10 h-[600px] gap-4 bg-cover bg-center flex items-center justify-center lg:px-[150px] mt-8 lg:mt-[70px]" style="background-image: url('/images/Asset 1.svg');">
                <div class="md:flex">
                    <div class="md:shrink-0 p-8">
                        <img class="max-w-[80%] lg:max-w-[500px] object-cover" src="images/SILATIK_MOBILE.png" alt="">
                    </div>
                    
                    <div class="p-8" style="align-self: center;flex-basis: 35%;">
                        <div class="mt-2 text-black-500">Kamu juga bisa dengan mudah menyampaikan dan memonitoring aduanmu melalui aplikasi SILATIK.</div>
                        <br>
                        <div class="tracking-wide text-4xl text-blue-800 font-semibold">Download</div>
                        <div class="tracking-wide text-4xl text-blue-800 font-semibold">aplikasinya di..</div>
                        <br>
                        <button @click="download()" class="bg-sky-700 text-white px-4 py-2 rounded">
                            SILATIK Apps
                        </button>
                        <!-- <a href="https://play.google.com/store/apps" target="_blank">
                            <img src="https://www.lapor.go.id/themes/lapor/assets/images/icon-playstore.png" alt="" class="w-40 h-12 text-white font-semibold bg-cover bg-center rounded-md">
                        </a> -->
                    </div>
                </div>
        </section>

        <section class="relative py-28 bg-cover bg-no-repeat bg-center" style="background-image: url('/images/counter-bg.jpg'); background-attachment: fixed;">
            <div class="absolute inset-0 w-full h-full bg-gray-900/70"></div>

            <div class="container relative">
                <div class="uppercase tracking-wide text-4xl text-white font-bold mb-6">Laporan Aduan</div>
                <div class="grid lg:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-6" v-if="all_aduan.length">
                    <div class="border border-gray-500 rounded-lg text-white bg-gray-500/40 p-5">
                        <div class="flex items-center gap-4">
                            <i class="mdi mdi-web text-5xl"></i>
                            <div>
                                <h1 class="text-4xl"><span class="counter_value" data-target="">{{ all_aduan[0].total }}</span></h1>
                                <p class="text-lg font-medium uppercase mt-3">Aduan Diterima</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-500 rounded-lg text-white bg-gray-500/40 p-5">
                        <div class="flex items-center gap-6">
                            <i class="mdi mdi-emoticon-happy text-5xl"></i>
                            <div>
                                <h1 class="text-4xl"><span class="counter_value" data-target="">{{ all_aduan[1].total }}</span></h1>
                                <p class="text-lg font-medium uppercase mt-3">Menunggu Penugasan</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-500 rounded-lg text-white bg-gray-500/40 p-5">
                        <div class="flex items-center gap-6">
                            <i class="mdi mdi-lightbulb-on text-5xl"></i>
                            <div>
                                <h1 class="text-4xl"><span class="counter_value" data-target="">{{ all_aduan[2].total }}</span></h1>
                                <p class="text-lg font-medium uppercase mt-3">Dalam Pengerjaan</p>
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-500 rounded-lg text-white bg-gray-500/40 p-5">
                        <div class="flex items-center gap-6">
                            <i class="mdi mdi-account-multiple text-5xl"></i>
                            <div>
                                <h1 class="text-4xl"><span class="counter_value" data-target="">{{ all_aduan[3].total }}</span></h1>
                                <p class="text-lg font-medium uppercase mt-3">Selesai</p>
                            </div>
                        </div>
                    </div>
                </div><!-- Grid End -->
                <div class="flex justify-between items-center mt-4">
                    <div class="flex items-center space-x-2"></div>
                    <button class="bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600" @click="seeDetailLaporan">Lihat detail laporan</button>
                </div>
            </div><!-- Container End -->
        </section>

        <section class="py-20 bg-gray-50">
            <div class="container">
                <div class="text-center max-w-xl mx-auto">
                    <h6 class="font-normal text-stone-600 uppercase mb-2">FAQ kami<span class="font-semibold"></span></h6>
                    <h2 class="text-3xl text-stone-600 font-semibold mb-3">Pertanyaan yang Sering Diajukan</h2>
                </div>

                <div class="grid lg:grid-cols-3 grid-cols-1 gap-6 items-center mt-16">
                    <div>
                        <img src="/images/faq.png" class="mx-auto" alt="">
                    </div><!-- end grid col -->

                    <div class="lg:col-span-2 lg:ms-24">
                        <el-collapse class="">
                            <el-collapse-item v-for="datax in faq" :key="datax.ms_faq_id" :title="datax.pertanyaan" :name="datax.ms_faq_id">
                                <div>{{ datax.jawaban }}</div>
                            </el-collapse-item>
                        </el-collapse>
                    </div><!-- end grid col -->
                </div><!-- Grid End -->
            </div><!-- Container End -->
        </section>

        <!-- ////////// footer -->
        <FooterHome/>

        <!-- MODAL SIGN IN -->
        <el-dialog v-model="dialogFormVisible" :show-close="false" width="500px" class="!rounded-xl">
            <div class="font-extrabold text-center text-2xl text-red-600">Welcome!</div>
            <div class="text-center text-xl">Sign in to your Account</div>
            <div class="pt-8 py-8 px-6">
                <el-form ref="formLoginRef" :model="form" label-width="200px" label-position="top"
                    require-asterisk-position="right">
                    <el-form-item prop="username" label="Username" :required="true">
                        <el-input size="large" type="text" v-model="form.username"/>
                    </el-form-item>
                    <el-form-item prop="password" label="Password" :required="true">
                        <el-input size="large" :type="showPassword ? 'text' : 'password'" v-model="form.password">
                            <template #suffix>
                                <BsIcon @click="showPassword = !showPassword" icon="eye-slash" class="text-black cursor-pointer" v-if="showPassword" />
                                <BsIcon @click="showPassword = !showPassword" icon="eye" class="text-black cursor-pointer" v-else />
                            </template>
                        </el-input>
                    </el-form-item>
                    <el-button native-type="submit" type="primary" size="large" class="w-full mt-6" @click="login"
                        :disabled="form.processing" :loading="form.processing">Sign in to Apps</el-button>
                    <el-divider>
                        or
                    </el-divider>
                    <el-button type="danger" size="large" class="w-full mt-4" @click="login_google">Continue With Google</el-button>
                    <el-divider>
                        or
                    </el-divider>
                    <el-button type="warning" size="large" class="w-full mt-4" @click="register">Register</el-button>
                </el-form>
            </div>
        </el-dialog>        
    </div>

</template>

<style scoped>
    .scrollbar-demo-item {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 4px;
    }
    /* Custom styles for el-collapse-item */
    .el-collapse-item {
        background-color: white;
        border: 3px solid #1c4984; 
        border-radius: 8px;
        margin-bottom: 10px;
        padding-right: 15px;
        padding-left: 15px;
    }

    .el-carousel {
        width: 550px;
    }

    .el-carousel__container {
        height: 400px !important;
    }

</style>

<style>
    .el-collapse-item__header {
        line-height: normal !important;
        text-align: left !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }
</style>

<script setup>
// document.addEventListener('DOMContentLoaded', function () {
//     const header = document.getElementById('header');
//     window.addEventListener('scroll', function () {
//     if (window.scrollY > 50) { // Adjust scroll threshold as needed
//         header.classList.add('bg-blue-500'); // Change this to any Tailwind background class
//         header.classList.remove('bg-transparent');
//     } else {
//         header.classList.add('bg-transparent');
//         header.classList.remove('bg-blue-500');
//     }
//     });
// });
    
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, useForm, usePage, router,Link } from '@inertiajs/vue3';
import axios from 'axios';
import BsButton from '@/Components/BsButton.vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { Workbook } from 'exceljs';
import { saveAs } from 'file-saver';
import BsIcon from '@/Components/BsIcon.vue';
import FooterHome from './FooterHome.vue';
import BsIconButton from '@/Components/BsIconButton.vue';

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

const download = () => {
    const url = route('download'); // Generate Laravel route
    window.open(url, '_blank'); // Open in a new tab
};

const handleDetails = (index, row) => {
  console.log(index, row)
}

function getItemStyle(index) {
    console.log(index);
    const two = "flex justify-center items-center w-44 h-44 rounded-full bg-blue-400 text-white shadow-md mr-1"
    const three = "flex justify-center items-center w-44 h-44 rounded-lg bg-blue-400 text-white shadow-md mr-1"
    const four = "flex justify-center items-center w-44 h-44 rounded-l-full bg-blue-400 text-white shadow-md mr-1"
    const one = "flex justify-center items-center w-44 h-44 rounded-br-[50%] bg-blue-400 text-white shadow-md mr-1"
    const styles = [one, two, three, four];
    return styles[index % 4]; // Cycle through the styles
};
function getSubItemStyle(index) {
    const two = "flex justify-center items-center w-40 h-40 rounded-full bg-blue-600 text-white shadow-md"
    const three = "flex justify-center items-center w-40 h-40 rounded-lg bg-blue-600 text-white shadow-md"
    const four = "flex justify-center items-center w-40 h-40 rounded-l-full bg-blue-600 text-white shadow-md"
    const one = "flex justify-center items-center w-40 h-40 rounded-br-[50%] bg-blue-600 text-white shadow-md"
    const styles = [one, two, three, four];
    return styles[index % 4]; // Cycle through the styles
};

const listUser = [
    {
      name: "Users",
      number: "390",
      icon: "/images/heroicons_sm-user.svg",
    },
    {
      name: "Locations",
      number: "20",
      icon: "/images/gridicons_location.svg",
    },
    {
      name: "Server",
      number: "50",
      icon: "/images/bx_bxs-server.svg",
    },
];

const category_aduan = computed(() => usePage().props.category_aduan);
const laporan_aduan = ref(usePage().props.laporan_aduan);
const all_aduan = ref(usePage().props.all_aduan);
const faq = ref(usePage().props.faq);
const banner = ref(usePage().props.banner);

const no_tiket = ref('');

const cariAduan = async () => {
    try {
        const response = await axios.get(`/listaduan`, {
          params: {filter : no_tiket.value}
        });
        laporan_aduan.value = response.data;

    } catch (error) {
        console.error('Error fetching data:', error);
    }
};

function detailsLaporanAction (params) {
    console.log(params);
} 

// DIALOG FORM
const dialogFormVisible = ref(false);
const showPassword = ref(false);
const year = new Date().getFullYear();
const form = useForm({
    username: '',
    password: '',
});

const formLoginRef = ref();

function seeDetailLaporan() {
    router.get('/seedetaillaporan'); 
}
function signInAction() {
    // router.push('/Login');
    router.get('/login'); 
    // dialogFormVisible.value = true;
}
function closeDialog() {
    dialogFormVisible.value = false;
}

const login = async () => {
    await formLoginRef.value.validate(async (valid, fields) => {
        if (valid) {
            form.post('/login', {
                onSuccess: () => {
                    dialogFormVisible.value = false;
                    ElMessage({
                        message: 'Login Success !!!',
                        type: 'success',
                    });
                },
                onError: (errors) => {
                    ElMessage({
                        message: errors.message,
                        type: 'error',
                    });
                }
            });
        }
    })
}

////////////////////////
const scrollContainer = ref(null);
    const bgColor = ref('bg-transparent'); // Default background color

    const handleScroll = () => {
        console.log('tes');
        const scrollY = window.scrollY || document.documentElement.scrollTop;
        bgColor.value = scrollY > 50 ? 'bg-blue-500' : 'bg-transparent'; // Change to any color you need
    };

    onMounted(() => {
      window.addEventListener('scroll', handleScroll);
    });

    onUnmounted(() => {
      window.removeEventListener('scroll', handleScroll);
    });

</script>
