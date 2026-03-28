<template>
    <div class="top-0 fixed z-50 w-full divide-y divide-dashed">
        <div class="bg-primary-surface mx-auto p-2 divide-y divide-dashed" style="background-color:white;">
            <div class="flex justify-between divide-y divide-dashed">
                <div class="flex align-middle items-center m-2">
                    <button class="block lg:hidden mr-4 ml-3 bg-white p-2 rounded-md shadow-md" @click="toggleDrawer" aria-label="menu-btn">
                        <bs-icon icon="bars-3" class=""></bs-icon>
                    </button>
                    <button class="hidden lg:block mr-4 ml-3 bg-white p-2 rounded-md shadow-md" @click="toggleSideMenu" aria-label="menu-btn">
                        <bs-icon icon="bars-3" class=""></bs-icon>
                    </button>
                    <a href="/">
                        <img src="/images/logo/SILATIK.png" class="max-h-7 w-auto" name="logo" alt="app-logo"/>
                    </a>
                </div>
                <div class="flex shrink-0 align-middle items-center m-2 relative" style="border: none !important;">
                    <!-- <div class="mr-4">
                        <button type="button" @click="isOpen = !isOpen" class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" class="cursor-pointer"
                            viewBox="0 0 371.263 371.263">
                                <path
                                    d="M305.402 234.794v-70.54c0-52.396-33.533-98.085-79.702-115.151.539-2.695.838-5.449.838-8.204C226.539 18.324 208.215 0 185.64 0s-40.899 18.324-40.899 40.899c0 2.695.299 5.389.778 7.964-15.868 5.629-30.539 14.551-43.054 26.647-23.593 22.755-36.587 53.354-36.587 86.169v73.115c0 2.575-2.096 4.731-4.731 4.731-22.096 0-40.959 16.647-42.995 37.845-1.138 11.797 2.755 23.533 10.719 32.276 7.904 8.683 19.222 13.713 31.018 13.713h72.217c2.994 26.887 25.869 47.905 53.534 47.905s50.54-21.018 53.534-47.905h72.217c11.797 0 23.114-5.03 31.018-13.713 7.904-8.743 11.797-20.479 10.719-32.276-2.036-21.198-20.958-37.845-42.995-37.845a4.704 4.704 0 0 1-4.731-4.731zM185.64 23.952c9.341 0 16.946 7.605 16.946 16.946 0 .778-.12 1.497-.24 2.275-4.072-.599-8.204-1.018-12.336-1.138-7.126-.24-14.132.24-21.078 1.198-.12-.778-.24-1.497-.24-2.275.002-9.401 7.607-17.006 16.948-17.006zm0 323.358c-14.431 0-26.527-10.3-29.342-23.952h58.683c-2.813 13.653-14.909 23.952-29.341 23.952zm143.655-67.665c.479 5.15-1.138 10.12-4.551 13.892-3.533 3.773-8.204 5.868-13.353 5.868H59.89c-5.15 0-9.82-2.096-13.294-5.868-3.473-3.772-5.09-8.743-4.611-13.892.838-9.042 9.282-16.168 19.162-16.168 15.809 0 28.683-12.874 28.683-28.683v-73.115c0-26.228 10.419-50.719 29.282-68.923 18.024-17.425 41.498-26.887 66.528-26.887 1.198 0 2.335 0 3.533.06 50.839 1.796 92.277 45.929 92.277 98.325v70.54c0 15.809 12.874 28.683 28.683 28.683 9.88 0 18.264 7.126 19.162 16.168z"
                                    data-original="#000000"></path>
                            </svg>
                            ##Notification badge
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold text-white bg-red-600 rounded-full transform translate-x-1/2 -translate-y-1/2">
                                {{ notifications.length }}
                            </span>
                        </button>

                        <div v-if="isOpen" class="absolute block shadow-lg bg-white py-4 z-[1000] min-w-full rounded-lg w-[410px] max-h-[500px] overflow-auto mt-2 custom-dropdown">
                            <div class="px-4 py-2 border-b font-semibold">Notifikasi</div>
                            <ul class="divide-y divide-gray-300">
                                <li class="dropdown-item p-4 flex items-center hover:bg-gray-50 cursor-pointer" v-for="(item, index) in notifications" :key="index">
                                    <div class="ml-6">
                                        <h3 class="text-sm text-slate-900 font-semibold">{{ item.catalog + ' | ' + item.status_desc }}</h3>
                                        <h3 class="text-sm text-slate-900 font-semibold">{{ item.subject }}</h3>
                                        <p class="text-xs text-slate-500 leading-relaxed">{{ item.description }}</p>
                                        <p class="text-xs text-gray-500">{{ item.created_at }}</p>
                                    </div>
                                </li>
                            </ul>
                            <div v-if="notifications.length === 0" class="px-4 py-2 text-sm text-gray-500">Tidak ada notifikasi baru</div>
                        </div>
                    </div> -->
                    <button class="group text-start ml-2">
                        <div class="shrink-0 rounded-lg py-2 px-5 border-2 border-[#f1f4f6] flex align-middle items-center bg-white group-hover:bg-primary-surface cursor-pointer">
                            <BsProfilePicture class="w-10 h-10 md:mr-2 rounded-full shadow-lg"/>
                            <div class="hidden md:flex items-center">
                                <div class=" flex flex-col text-gray-900">
                                    <div class="w-32 truncate text-xs font-bold">{{ $page.props.auth.user.name }}</div>
                                    <div class="w-32 truncate text-xs font-thin">{{ $page.props.auth.user.username }}</div>
                                </div>
                                <div class="ml-2">
                                    <bs-icon icon="chevron-down"></bs-icon>
                                </div>
                            </div>
                        </div>
                        <div class="hidden group-focus:block group-hover:block absolute top-13 mr-2 right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white focus:outline-none shadow-lg" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                            <div class="py-1" role="none">
                                <Link href="/account" class="flex flex-row px-4 py-2 text-gray-900 text-sm hover:bg-primary-surface hover:rounded-md" role="menuitem" tabindex="-1" id="menu-item-0">
                                    <bs-icon icon="user" class="mr-2"></bs-icon>
                                    Account
                                </Link>
                                <Link href="/logout" method="post" as="button" class="flex flex-row text-danger px-4 py-2 text-sm hover:bg-primary-surface hover:rounded-md w-full" role="menuitem" tabindex="-1" id="menu-item-2">
                                    <bs-icon icon="arrow-right-on-rectangle" class="mr-2"></bs-icon>
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
        <div class="h-3 bg-primary-surface">
            <div class="pl-0 flex-1 flex transition-[padding-left] duration-300 ease-in-out" :class="[
                { 'lg:pl-20': sidemenu },
                { 'lg:pl-64': !sidemenu }
            ]">
                <div class="px-6 w-full">
                    <div class="px-8 rounded-t-xl">
                    </div>
                </div>
            </div>
        </div>
        <el-dialog v-model="searchVisible" :show-close="false" :fullscreen="true" :align-center="true" :lock-scroll="true" :append-to-body="true" :destroy-on-close="true" class="flex flex-col flex-grow">  
            <div class="flex flex-none">
                <el-input ref="narrowSearchRef" v-model="globalSearch" @change="search" placeholder="Search..."  size="large">
                    <template #prefix>
                        <BsIcon icon="magnifying-glass"></BsIcon>
                    </template>
                </el-input>
                <BsIconButton icon="x-mark" @click="hideSearch"></BsIconButton>
            </div>
            <div class="mt-8 h-[80vh]">
                <div class="p-4 cursor-default overflow-y-auto h-full">
                </div>
            </div>
        </el-dialog>
    </div>
</template>

<style scoped>
.custom-dropdown {
  right: 1px; /* default */
  border: rgb(235, 235, 235) 1px solid !important;
}

@media (min-width: 640px) {
  .custom-dropdown {
    right: 260px !important;
  }
}
</style>

<script setup>
import { ref, computed, onMounted } from 'vue';
import BsIcon from '@/Components/BsIcon.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useSidemenuStore } from '@/Stores/sidemenu';
import BsProfilePicture from '@/Components/BsProfilePicture.vue';
import BsIconButton from '@/Components/BsIconButton.vue';
import DatetimeFormatter from '@/Core/Helpers/datetime-formatter.js';
import moment from 'moment';

const sideMenuStore = useSidemenuStore();

const emit = defineEmits(['toogleCollapse']);
const sidemenu = computed(()=>sideMenuStore.sidemenu);

const toggleSideMenu = sideMenuStore.toggleSidemenu;
const toggleDrawer = sideMenuStore.toggleDrawer;

var user = ref(usePage().props.auth.user);

// const isOpen = ref(false);
// const notifications = ref([]);

// function getNotifications() {
//     axios.get(route('notifications'))
//         .then((response) => {
//             // console.log(response);
//             notifications.value = response.data;
//             // var responseData = response.data;
//         })
//         .catch((error) => {
//             var errorResponseData = error.response.data;
//             ElMessage({
//                 message: errorResponseData.message,
//                 type: 'error',
//             });
//         });
// }

// onMounted(() => {
//     getNotifications();
// });

</script>
