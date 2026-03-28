<template>

    <Head title="Landing Page" />

    <div class="min-h-screen text-white">
        <!-- ////////header -->
        <div className="fixed top-0 w-full z-30 bg-transparant transition-all pt-0">
            <nav className="max-w-screen-xl px-6 sm:px-8 lg:px-8 mx-auto grid grid-flow-col py-6 sm:py-4">
                <div className="col-start-1 col-end-2 flex items-center">
                    <img src="/images/Logo Kominfo Putihxxx.svg" class="h-8 w-auto" />
                </div>
                <ul className="hidden lg:flex col-start-4 col-end-8 text-black-500  items-center">
                </ul>
                <div className="col-start-10 col-end-12 font-medium flex justify-end items-center">
                    <button className="text-white mx-2 sm:mx-4 capitalize tracking-wide hover:text-orange-500 transition-all" @click="signInAction">
                        Sign In
                    </button>
                    <Link href="/login">
                        <a className="text-white mx-2 sm:mx-4 capitalize tracking-wide hover:text-orange-500 transition-all">
                            Sign In
                        </a>
                    </Link>
                    <Link href="/login" className="font-medium tracking-wide py-2 px-5 sm:px-8 border border-orange-500 text-orange-500 bg-white-500 outline-none rounded-l-full rounded-r-full capitalize hover:bg-orange-500 hover:text-white-500 transition-all hover:shadow-orange ">Sing Up</Link>
                </div>
            </nav>
        </div>

        <main class="py-12 h-[650px] bg-cover bg-center flex items-center justify-center" style="background-image: url('/images/BG.svg');padding-left: 150px;padding-right: 150px;">
            <div class="bg-white bg-opacity-80 rounded-xl shadow-md overflow-hidden min-w-screen">
                <div class="md:flex">
                    <div class="p-8 items-center">
                        <div class="uppercase tracking-wide text-3xl text-indigo-500 font-semibold">Company retreats</div>
                        <p class="mt-2 text-black-500">Looking to take your team away on a retreat to enjoy awesome food and take in some sunshine? We have a list of places to do just that.</p>
                        <a href="#" class="block mt-1 text-lg leading-tight font-medium text-black hover:underline">Incredible accommodation for your team</a>
                    </div>
                    <div class="md:shrink-0 p-8">

                        <img class="h-100 w-full object-cover" src="images/Illustration1.png" alt="">
                    </div>
                </div>
            </div>
        </main>

        <section class="text-blue-900" style="padding-left: 150px;padding-right: 150px;">
            <div class="text-center bg-white text-blue-900 rounded-xl shadow-md overflow-hidden min-w-screen p-10" style="margin-top: -50px;">
                <h2 class="text-3xl font-bold mb-4">Cari nomor aduanmu disini</h2>
                <div class="flex items-center justify-center space-x-2">
                    <el-input
                        style="width:400px !important;"
                        type="text"
                        size="large"
                        class=""
                        placeholder="Masukkan nomor tiket aduan"
                    />
                    <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded focus:border-500">Cari</button>
                </div>
                <div class="p-8">
                    <div class="uppercase tracking-wide text-3xl text-indigo-500 font-semibold">Company retreats</div>
                </div>
            </div>
        </section>

        <section class="" style="background-image: url('/images/Pattern wave.svg');padding-left: 150px;padding-right: 150px;margin-top: 70px;">
            <br>
            <br>
            <div class="min-w-screen">
                <div class="flex flex-row">
                    <div class="" style="align-self: center;flex-basis: 35%;">
                        <div class="uppercase tracking-wide text-3xl text-indigo-500 font-semibold">Company retreats</div>
                        <p class="mt-2 text-black-500">Looking to take your team away on a retreat to enjoy.</p>
                    </div>
                    <el-scrollbar class="" style="flex-basis: 65%;">
                        <div class="md:flex">
                            <div v-for="item in 10" :key="item" :style="getItemStyle(item)" class="scrollbar-demo-item">
                                <img style="height: 250px !important;width: 250px;" class="h-30 object-cover" src="images/Illustration1.png" alt="{{ item }}">
                            </div>
                        </div>
                    </el-scrollbar>
                </div>
            </div>
        </section>

        <section class="py-10 h-[600px] bg-cover bg-center flex items-center justify-center" style="background-image: url('/images/Asset 1.svg');padding-left: 150px;padding-right: 150px;margin-top:70px">
                <div class="md:flex">
                    <div class="md:shrink-0 p-8">

                        <img class="h-100 w-full object-cover" src="images/Illustration1.png" alt="">
                    </div>
                    
                    <div class="p-8" style="align-self: center;flex-basis: 35%;">
                        <p class="mt-2 text-black-500">Looking to take your team away on a retreat to enjoy awesome food and take in some sunshine? We have a list of places to do just that.</p>
                        <div class="uppercase tracking-wide text-3xl text-indigo-500 font-semibold">Company retreats</div>
                        <button class="w-40 h-12 text-white font-semibold bg-cover bg-center rounded-md" style="background-image: url('/images/Illustration1.png');"></button>
                    </div>
                </div>
        </section>

        <section style="padding-left: 150px;padding-right: 150px;">
            <div class="min-w-screen p-10 bg-gradient-to-r from-cyan-300 to-green-100 text-white rounded-lg shadow-lg">
                <div class="flex justify-between">
                    <img class="object-cover" src="images/reaction survey.svg" alt="" style="height:100px;width:100px;">
                    <p class="mb-4">This card has a beautiful gradient background using Tailwind CSS.</p>
                    <button class="bg-blue text-white-500 px-4 py-2 rounded hover:bg-gray-100">Button</button>
                </div>
            </div>
        </section>
    
        <!-- ////// body -->

        <div class="min-h-screen text-white">

            <main
      class="flex flex-col md:flex-row items-center justify-between px-6 py-12 h-[500px] sm:h-[600px] md:h-[700px] lg:h-[800px] bg-cover bg-center"
      style="background-image: url('/images/background-image.jpg');"
    >
                <div class="text-center md:text-left md:w-1/2">
                    <h1 class="text-4xl font-bold mb-4">SILATIK</h1>
                    <p class="mb-6">Sampaikan aduanmu terhadap layanan publik di Kota Bontang demi perkembangan yang lebih baik</p>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Kirim aduan</button>
                </div>
                <div class="mt-8 md:mt-0 md:w-1/2 flex justify-center">
                    <img src="/images/customer-service.png" alt="Customer Service" class="rounded-lg shadow-lg w-full max-w-md">
                </div>
            </main>

    <section class="bg-white text-blue-900 py-8">
      <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-2xl font-bold mb-4">Cari nomor aduanmu disini</h2>
        <div class="flex items-center justify-center space-x-2">
          <input
            type="text"
            class="w-full max-w-sm px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
            placeholder="Masukkan nomor tiket aduan"
          />
          <button class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Cari</button>
        </div>
      </div>
    </section>
  </div>

        <div className="max-w-screen-xl mt-24 px-8 xl:px-16 mx-auto" id="about">
            <div className="grid grid-flow-row sm:grid-flow-col grid-rows-2 md:grid-rows-1 sm:grid-cols-2 gap-8 py-6 sm:py-16">
                <div className=" flex flex-col justify-center items-start row-start-2 sm:row-start-1">
                <h1 className="text-3xl lg:text-4xl xl:text-5xl font-medium text-black-600 leading-normal">
                    Want anything to be easy with <strong>LaslesVPN</strong>.
                </h1>
                <p className="text-black-500 mt-4 mb-6">
                    Provide a network for all your needs with ease and fun using
                    LaslesVPN discover interesting features from us.
                </p>
                <button className="py-3 lg:py-4 px-12 lg:px-16 text-white font-semibold rounded-lg bg-orange-500 hover:shadow-orange-md transition-all outline-none">Get Started</button>
                </div>
                <div className="flex w-full">
                <div className="h-full w-full">
                    <img src="/images/Illustration1.png" height="383" width="612" class="" />
                </div>
                </div>
            </div>
            <div className="relative w-full flex">
                <div className="rounded-lg w-full grid grid-flow-row sm:grid-flow-row grid-cols-1 sm:grid-cols-3 py-9 divide-y-2 sm:divide-y-0 sm:divide-x-2 divide-gray-100 bg-white-500 z-10">
                    <div v-for="user in listUser" :key="user.name">
                        <div
                        className="flex items-center justify-start sm:justify-center py-4 sm:py-6 w-8/12 px-4 sm:w-auto mx-auto sm:mx-0"
                        >
                        <div className="flex mx-auto w-40 sm:w-auto">
                            <div className="flex items-center justify-center bg-orange-100 w-12 h-12 mr-6 rounded-full">
                            <img v-bind:src="user.icon" className="h-6 w-6" />
                            </div>
                            <div className="flex flex-col">
                            <p className="text-xl text-black-600 font-bold">
                                {{user.number}}+
                            </p>
                            <p className="text-lg text-black-500">{{user.name}}</p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div
                    className="absolute bg-black-600 opacity-5 w-11/12 roudned-lg h-64 sm:h-48 top-0 mt-8 mx-auto left-0 right-0"
                    style="filter:blur(114px)"
                ></div>
            </div>
        </div>
        <div className="max-w-screen-xl mt-8 mb-6 sm:mt-14 sm:mb-14 px-6 sm:px-8 lg:px-16 mx-auto" id="feature">
            <div className="grid grid-flow-row sm:grid-flow-col grid-cols-1 sm:grid-cols-2 gap-8 p  y-8 my-12">
                <div className="flex w-full justify-end">
                    <div className="h-full w-full p-4">
                        <img src="/images/Illustration1.png" height="414" width="508" class="" />
                    </div>
                </div>
                <div>
                    <div className="flex flex-col items-end justify-center ml-auto w-full lg:w-9/12">
                        <h3 className="text-3xl lg:text-4xl font-medium leading-relaxed text-black-600">
                            We Provide Many Features You Can Use
                        </h3>
                        <p className="my-2 text-black-500">
                            You can explore the features that we provide with fun and have their
                            own functions each feature.
                        </p>
                        <ul className="text-black-500 self-start list-inside ml-8">
                            <li v-for="feature in features" :key="feature" className="relative circle-check custom-list">
                                {{feature}}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div className="bg-gradient-to-b from-white-300 to-white-500 w-full py-14" id="maps">
            <div className="max-w-screen-xl  px-6 sm:px-8 lg:px-16 mx-auto flex flex-col w-full text-center justify-center">
                <div className="flex flex-col w-full my-16">
                    <div>
                        <h3
                        className="text-2xl sm:text-3xl lg:text-4xl font-medium text-black-600 leading-relaxed w-9/12 sm:w-6/12 lg:w-4/12 mx-auto">
                        Huge Global Network of Fast VPN{" "}
                        </h3>
                        <p className="leading-normal  mx-auto my-2 w-10/12 sm:w-7/12 lg:w-6/12">
                        See LaslesVPN everywhere to make it easier for you when you move
                        locations.
                        </p>
                    </div>
                    <div>
                        <div className="py-12 w-full px-8 mt-16">
                            <img src="/images/HugeGlobal.svg" class="w-full h-auto" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ////////// footer -->
        <div className="bg-white-300 pt-20 pb-20">
            <div className="max-w-screen-xl w-full mx-auto px-6 sm:px-8 lg:px-16 grid grid-rows-6 sm:grid-rows-1 grid-flow-row sm:grid-flow-col grid-cols-3 sm:grid-cols-12 gap-4">
                <div className="row-span-2 sm:col-span-4 col-start-1 col-end-4 sm:col-end-5 flex flex-col items-start ">
                <img src="/images/Logo.svg" class="h-8 w-auto mb-6" />
                <p className="mb-4">
                    <strong className="font-medium">LaslesVPN</strong> Lebih dekat dengan kami
                </p>
                <div className="flex flex-row">
                    <div className="mx-2 bg-white-500 rounded-full items-center justify-center flex p-2 shadow-md">
                        <img src="/images/facebook.svg" class="h-6 w-6" />
                    </div>
                    <div className="mx-2 bg-white-500 rounded-full items-center justify-center flex p-2 shadow-md">
                        <img src="/images/twitter.svg" class="h-6 w-6" />
                    </div>
                    <div className="mx-2 bg-white-500 rounded-full items-center justify-center flex p-2 shadow-md">
                        <img src="/images/instagram.svg" class="h-6 w-6" />
                    </div>
                </div>
                <p className="text-gray-410">©2024 - LaslesVPN</p>
                </div>
                <div className=" row-span-2 sm:col-span-4 sm:col-start-5 sm:col-end-11 flex flex-col">
                    <p className="text-black-600 mb-4 font-medium">Dikelola oleh</p>
                    <div class="flex flex-row space-x-4">
                        <a href="https://www.menpan.go.id/" data-toggle="tooltip" title="" target="_blank" data-original-title="KemenPAN-RB Republik Indonesia">
                            <img class="min-w-12 h-12" src="https://www.lapor.go.id/themes/lapor/assets/images/logo-panrb.png" alt="KemenPAN-RB Republik Indonesia">
                        </a>
                        <a href="https://www.kemendagri.go.id/" data-toggle="tooltip" title="" target="_blank" data-original-title="Kementerian Dalam Negeri">
                            <img class="min-w-12 h-12" src="https://www.lapor.go.id/themes/lapor/assets/images/logo-kemendagri.png" alt="Kementerian Dalam Negeri">
                        </a>
                        <a href="https://www.kominfo.go.id/" data-toggle="tooltip" title="" target="_blank" data-original-title="Kementerian Komunikasi dan Informatika">
                            <img class="min-w-12 h-12" src="https://www.lapor.go.id/themes/lapor/assets/images/logo-kominfo.png" alt="Kementerian Komunikasi dan Informatika">
                        </a>
                        <a href="https://www.ksp.go.id/" data-toggle="tooltip" title="" target="_blank" data-original-title="Kantor Staf Presiden">
                            <img class="min-w-12 h-12" src="https://www.lapor.go.id/themes/lapor/assets/images/ksp-footer.png" alt="Kantor Staf Presiden">
                        </a>
                        <a href="http://ombudsman.go.id/" data-toggle="tooltip" title="" target="_blank" data-original-title="Ombudsman Republik Indonesia">
                            <img class="min-w-12 h-12" src="https://www.lapor.go.id/themes/lapor/assets/images/3-footer.png" alt="Ombudsman Republik Indonesia">
                        </a>
                    </div>
                </div>
                <div className="row-span-2 sm:col-span-2 sm:col-start-11 sm:col-end-13 flex flex-col">
                    <p className="text-black-600 mb-4 font-medium">Download aplikasi mobile LAPOR!</p>
                    <div class="">
                        <a href="https://play.google.com/store/apps/details?id=com.deptech.lapor&amp;referrer=utm_source%3Dwebsite%26utm_medium%3Dlapor.go.id%26anid%3Dadmob" target="_blank">
                            <img src="https://www.lapor.go.id/themes/lapor/assets/images/icon-playstore.png" alt="" class="h-10">
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL SIGN IN -->
        <el-dialog v-model="dialogFormVisible" :show-close="false" width="500px" class="!rounded-xl">
            <div class="font-extrabold text-center text-2xl text-red-600">Welcome!</div>
            <div class="text-center text-xl">Sign in to your Account</div>
            <div class="pt-8 py-8 px-6">
                <el-form ref="formLoginRef" :model="form" label-width="200px" label-position="top"
                    require-asterisk-position="right">
                    <el-form-item prop="username" label="Username" :required="true">
                        <el-input size="large" type="text" v-model="form.username" />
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
  background: var(--el-color-danger-light-9);
  color: var(--el-color-danger);
}
</style>
<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import BsIcon from '@/Components/BsIcon.vue';

function getItemStyle(index) {
    const three = "border-radius: none;"
    const one = "border-top-right-radius: 50%;"
    const four = "border-radius: 50%;"
    const two = "border-top-left-radius: 50%;border-bottom-left-radius: 50%;"
    const styles = [one, four, three, two];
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
const features = [
  "Powerfull online protection.",
  "Internet without borders.",
  "Supercharged VPN",
  "No specific time limits."
];

// DIALOG FORM
const dialogFormVisible = ref(false);
const showPassword = ref(false);
const year = new Date().getFullYear();
const form = useForm({
    username: '',
    password: '',
});

const formLoginRef = ref();

function signInAction() {
    dialogFormVisible.value = true;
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

</script>
