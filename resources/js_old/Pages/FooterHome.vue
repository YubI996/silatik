<template>
    <div className="p-20  bg-cover" style="background-image: url('/images/footer_bg.svg');">
            <div className="max-w-screen-xl w-full flex flex-row">
                <div className="basis-1/4">
                    <img src="/images/SILATIK_WHITE.png" class="h-8 w-auto mb-4" />
                    <p className="text-white">Beranda</p>
                    <p className="text-white">Kirim Aduan</p>
                    <p className="text-white">FAQ</p>
                    <p className="text-white">© 2024 Diskominfo Kota Bontang</p>
                    <!-- <p className="text-gray-410">Supported by Delta Pixel</p> -->
                </div>
                <div className="basis-1/4">
                    <p className="mb-4">
                        <strong className="font-medium text-white">Kontak</strong>
                    </p>
                    <p className="text-white">Phone: 0548</p>
                    <p className="text-white">Email: kominfo@bontangkota.go.id</p>
                </div>
                <div className="basis-1/4">
                    <p className="text-white mb-4 font-medium">Download aplikasinya</p>
                    <div class="">
                        <button @click="download()" class="bg-sky-700 text-white px-4 py-2 rounded">
                            SILATIK Apps
                        </button>
                        <!-- <a href="https://play.google.com/store/apps" target="_blank">
                            <img src="https://www.lapor.go.id/themes/lapor/assets/images/icon-playstore.png" alt="" class="h-10">
                        </a> -->
                    </div>
                </div>
                <div className="basis-1/4">
                    <p className="text-white">Gedung Graha Taman Praja Blok. 1, Lantai 3, Jl. Bessai Berinta, Kelurahan Bontang Lestari, Kecamatan Bontang Selatan, Kota Bontang, Kalimantan Timur 75325.</p>
                </div>
            </div>
        </div>
</template>

<script setup>
const prop = defineProps({
    collapsed: Boolean,
})
const year = new Date().getFullYear();
</script>