<template>
    <div v-loading="loading" element-loading-text="Loading...">

        <section class="bg-white py-6 bg-cover bg-center" style="background-image: url('/images/bg_detaillaporan.svg');padding-left: 130px;padding-right: 130px;">
                <nav className="max-w-screen-xl mx-auto grid grid-flow-col py-6 sm:py-4">
                    <div className="col-start-1 col-end-2 flex items-center">
                        <img src="/images/SILATIK_WHITE.png" class="h-8 w-auto" />
                    </div>
                    <ul className="hidden lg:flex col-start-4 col-end-8 text-black-500  items-center">
                    </ul>
                    <div className="col-start-10 col-end-12 font-medium flex justify-end items-center">
                        <button className="text-white mx-2 sm:mx-4 capitalize tracking-wide hover:text-blue-900 transition-all" @click="landingPage">
                            Beranda
                        </button>
                        <button className="text-white mx-2 sm:mx-4 capitalize tracking-wide hover:text-blue-900 transition-all" @click="signInAction">
                            Login
                        </button>
                    </div>
                </nav>

                <br>

                <div class="tracking-wide text-3xl text-blue-500 font-bold mb-6">Detail Laporan Aduan</div>
                <div class="tracking-wide text-white mb-6">Berikut detail laporan terkait aduan yang masuk hingga saat ini</div>
                <div class="grid grid-cols-4 gap-4 mb-6 bg-white border-gray-300 shadow rounded-lg">
                    <div class="my-8 mx-4 p-6 bg-gray-50 border-gray-300 shadow rounded-lg">
                        <highcharts :options="chartSubmit" v-if="chartSubmit.series.length"></highcharts>
                    </div>
                    <div class="my-8 mx-4 p-6 bg-gray-50 border-gray-300 shadow rounded-lg">
                        <highcharts :options="chartWaiting" v-if="chartWaiting.series.length"></highcharts>
                    </div>
                    <div class="my-8 mx-4 p-6 bg-gray-50 border-gray-300 shadow rounded-lg">
                        <highcharts :options="chartInProgress" v-if="chartInProgress.series.length"></highcharts>
                    </div>
                    <div class="my-8 mx-4 p-6 bg-gray-50 border-gray-300 shadow rounded-lg">
                        <highcharts :options="chartClose" v-if="chartClose.series.length"></highcharts>
                    </div>
                </div>
        </section>
        <section class="bg-white pb-14 bg-cover" style="padding-left: 130px;padding-right: 130px;">
            <div class="w-full bg-gray-200 p-4 border-gray-300 shadow rounded-lg overflow-hidden">
                <div class="m-8 flex justify-between">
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
                <div class="m-8 p-6 text-sm font-semibold bg-white shadow rounded-lg">
                    <el-radio-group v-model="selectedKategori" @change="handleSelectedChange">
                        <el-radio value="0" size="large" border class="bg-white">All</el-radio>
                        <el-radio v-for="catalog in report_catalogs" :key="catalog.ms_report_catalog_id" :value="catalog.ms_report_catalog_id" size="large" border class="bg-white">{{catalog.report_name}}</el-radio>
                    </el-radio-group>
                </div>
                <div class="divide-y"></div>
                <div class="text-center py-1 text-xl font-semibold">
                    100% ({{totalAllAduan}} Aduan)
                </div>
                <!-- <div class="flex rounded-lg" v-for="(item, index) in all_aduan" :key="index"> -->
                <div class="m-8 flex rounded-lg" v-if="all_aduan.length">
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
                <div class="m-8 grid grid-cols-4 gap-4 mb-6" v-if="all_aduan.length">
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
                <div class="m-8 grid grid-cols-2 gap-2 pt-6 bg-white shadow rounded-lg ">
                    <div class="px-2 font-semibold text-blue-900">Detail aduan per bulan</div>
                    <div class="px-6 font-semibold text-blue-900">&nbsp;</div>
                    <div class="p-6 m-2 bg-gray-300">
                        <highcharts :options="barChart"></highcharts>
                    </div>
                    <div class="p-6 m-2 bg-gray-300">
                        <highcharts :options="barChart1"></highcharts>
                    </div>
                </div>
            </div>
        </section>
        <FooterHome/>
  </div>
</template>

<script>
import { defineComponent, ref, onMounted } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import Highcharts from 'highcharts';
import HighchartsVue from 'highcharts-vue';
import FooterHome from './FooterHome.vue';
import axios from 'axios';
import { ElLoading } from "element-plus";

export default {
  name: 'DonutChart',
  components: {
    highcharts: HighchartsVue.component,
    ElLoading,
    FooterHome
  },
  props: {
    report_catalogs: {
      type: Array,
      required: true
    }
  },
  methods: {
        landingPage(){
            router.get('/landing')
        },
        signInAction() {
            router.get('/login')
        },
  },
  data() {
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
            const response = await axios.get(`/chartDashboard`, {
                params: {kategori : selectedKategori.value, tahun : selectedTahun.value}
            });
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

    return {
        loading,
        barChart,
        barChart1,
        chartSubmit,
        chartWaiting,
        chartInProgress,
        chartClose,
        all_aduan,
        selectedTahun,
        listTahun,
        selectedKategori,
        handleSelectedChange,
        monthNames
    };
  },
  computed: {
    totalAllAduan() {
      return this.all_aduan.reduce((sum, item) => sum + item.total, 0);
    },
  }
};
</script>

<style scoped>
/* Add any styles if needed */
</style>
