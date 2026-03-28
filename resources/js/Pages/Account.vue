<template>
    <Head title="Account" />
    <MainLayout title="Account">
        <div class="grid grid-cols-12 grid-flow-row-dense gap-4">
            <div class="col-span-12 p-4 rounded-xl border border-gray-400">
                <div class="flex flex-row justify-between mb-4">
                    <div>
                        <div class="font-bold">Account Information</div>
                        <div class="font-thin text-gray-700 text-sm"></div>
                    </div>
                </div>
                <hr/>
                
                <div>
                    <div class="grid grid-cols-12 grid-flow-row-dense gap-4">
                        <div class="col-span-12 lg:col-span-3 p-4">
                            <img src="/images/avatar-default.png" class="bg-[#e4e4e5]" name="profile-picture" alt="profile-picture"/>
                        </div>
                        <div class="col-span-12 lg:col-span-9 p-4">
                            <!-- <table class="w-full">
                                <tr>
                                    <td class="font-bold w-60">Nama </td>
                                    <td>{{ user.name }}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold w-60">Email </td>
                                    <td>{{ user.email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-bold w-60">Role</td>
                                    <td>
                                        <div class="flex flex-row" v-if="user.roles.length > 0">
                                            <div class="bg-primary rounded-full px-3 py-1 text-white m-px w-min text-xs">
                                                {{ user.roles[0].name }}
                                            </div>
                                            <el-popover placement="top" :width="150" trigger="hover" v-if="user.roles.length > 1">
                                            <template #reference>
                                                <div class=" bg-primary-hover rounded-full px-2 py-1 text-white m-px text-xs cursor-pointer w-auto">+ {{ user.roles.length - 1 }}</div>
                                            </template>
                                            <template #default>
                                                <div class="w-full flex flex-col justify-center items-center">
                                                    <div class="bg-primary rounded-full px-3 py-1 text-white m-px text-xs w-fit" v-for="role in user.roles.slice(1, user.roles.length)" :key=role.name>
                                                        {{ role.name }}
                                                    </div>
                                                </div>
                                            </template>
                                        </el-popover>
                                        </div>
                                    </td>
                                </tr>
                            </table> -->

                            <el-form class="w-[90%]" ref="formUpdateAccountRef" :model="form" label-position="top" require-asterisk-position="right">
                                <el-form-item prop="name" label="Nama Lengkap" :required="true">
                                    <el-input size="large" type="text" v-model="form.name" />
                                </el-form-item>
                                <el-form-item prop="nik" label="NIK" :required="true">
                                    <el-input size="large" type="number" v-model="form.nik" />
                                </el-form-item>
                                <el-form-item prop="email" label="Email" :required="true">
                                    <el-input size="large" type="email" v-model="form.email" />
                                </el-form-item>
                                <el-form-item prop="no_telp" label="No. HP" :required="true">
                                    <el-input size="large" type="number" v-model="form.no_telp" />
                                </el-form-item>
                                <el-form-item prop="tgl_lahir" label="Tanggal Lahir" :required="true">
                                    <el-input size="large" type="date" v-model="form.tgl_lahir" />
                                </el-form-item>
                                <el-form-item prop="alamat" label="Alamat" :required="true">
                                    <el-input size="large" type="text" v-model="form.alamat" />
                                </el-form-item>
                                <el-form-item prop="username" label="Username" :required="true">
                                    <el-input @input="handleUsernameInput" size="large" type="text" v-model="form.username" />
                                </el-form-item>
                                <el-form-item :error="getFormPasswordError('new_password')" prop="new_password" label="Password Baru" :required="true" :rules=" { required: true, message: 'Field must not be empty', trigger: 'blur' }">
                                    <el-input type="password" v-model="form.new_password" autocomplete="new-password" spellcheck="false" />
                                </el-form-item>
                                <el-form-item :error="getFormPasswordError('confirm_password')" prop="confirm_password" label="Konfirmasi Password" :required="true" :rules=" { required: true, message: 'Field must not be empty', trigger: 'blur' }">
                                    <el-input type="password" v-model="form.confirm_password" autocomplete="new-password" spellcheck="false" />
                                </el-form-item>
                                <div class="ml-4">
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[0]},{'text-gray-600':!passwordCondtion[0]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>8-50 Karakter</span>
                                    </div>
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[1]},{'text-gray-600':!passwordCondtion[1]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>menggunakan huruf kecil</span>
                                    </div>
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[2]},{'text-gray-600':!passwordCondtion[2]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>menggunakan huruf besar</span>
                                    </div>
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[3]},{'text-gray-600':!passwordCondtion[3]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>menggunakan angka</span>
                                    </div>
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[4]},{'text-gray-600':!passwordCondtion[4]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>menggunakan spesial karakter / simbol</span>
                                    </div>
                                    <div class="flex flex-row gap-2 text-xs items-center" :class="[{'text-primary':passwordCondtion[5]},{'text-gray-600':!passwordCondtion[5]}]">
                                        <BsIcon icon="check-circle"/>
                                        <span>Password sesuai</span>
                                    </div>
                                </div>
                                
                                <br>
                                <el-button type="primary" size="large" class="w-full" @click="submitForm"
                                    :disabled="form.processing" :loading="form.processing">Update Data Diri</el-button>
                            </el-form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
<script setup>
import { ref,computed } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import BsProfilePicture from '@/Components/BsProfilePicture.vue';
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import BsIcon from '@/Components/BsIcon.vue';

var user = ref(usePage().props.auth.user);
console.log(user);
const showPassword = ref(false);
const form = useForm({
    name: user.value.name,
    nik: user.value.nik,
    email: user.value.email,
    no_telp: user.value.no_telp,
    tgl_lahir: user.value.tgl_lahir,
    alamat: user.value.alamat,
    username: user.value.username,
    new_password: '',
    confirm_password: ''
});
const formUpdateAccountRef = ref();

const rules = {
    username: [
    { required: true, message: 'Username is required', trigger: 'blur' },
    {
        validator: (rule, value, callback) => {
        if (/\s/.test(value)) {
            callback(new Error('Username tidak boleh menggunakan spasi'));
        } else {
            callback();
        }
        },
        trigger: 'blur'
    }
    ]
};
const handleUsernameInput = () => {
    form.username = form.username.replace(/\s+/g, ''); // Remove all spaces
};
var passwordCondtion = computed(()=>{
    return [
        form.new_password.length >= 8 && form.new_password.length <= 50,    
        /[a-z]/.test(form.new_password),                                            
        /[A-Z]/.test(form.new_password),                                            
        /[0-9]/.test(form.new_password),                                            
        /[^a-zA-Z0-9]/.test(form.new_password),                                     
        form.new_password === form.confirm_password && form.new_password != '',
    ];
})

const formPasswordErrors = ref([]);

function getFormPasswordError(field, errors = formPasswordErrors.value) {
    if (!errors && !errors.length) {
        return false;
    }
    if (errors[field]) {
        return errors[field];
    }
}
const submitForm = async () => {
    try {
        var formPasswordErrorsPointer = formPasswordErrors;
        formPasswordErrorsPointer.value = [];
        await formUpdateAccountRef.value.validate(async (valid, fields) => {
            if (valid) {
                if (form.new_password !== form.confirm_password) {
                    formPasswordErrorsPointer.value = { confirm_password: 'Passwords tidak sama' };
                    return;
                }
                if (!passwordCondtion.value.every(element => element === true)){
                    formPasswordErrorsPointer.value = { new_password: 'password belum memenuhi kriteria.' };
                    return;
                }

                form.post(route('account.update'), {
                    onSuccess: () => {
                        ElMessage({
                            message: 'Akun Berhasil diperbaharui !!!',
                            type: 'success',
                        });
                        // router.get('/login');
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
    } catch (error) {
        console.error('Error:', error);
    }
}
</script>