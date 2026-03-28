<template>
<div class="p-20 bg-blue-100">
        <div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md py-10 flex flex-col items-center">
            <h1 class="text-xl font-bold text-center text-gray-700 dark:text-gray-200 mb-8">Buat Akun SILATIK Anda</h1>
            <el-form class="w-[90%]" ref="formCreateAccountRef" :model="form" label-position="top" require-asterisk-position="right">
                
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
                <el-form-item prop="password" label="Password" :required="true">
                    <el-input size="large" :type="showPassword ? 'text' : 'password'" v-model="form.password">
                        <template #suffix>
                            <BsIcon @click="showPassword = !showPassword" icon="eye-slash" class="text-black cursor-pointer" v-if="showPassword" />
                            <BsIcon @click="showPassword = !showPassword" icon="eye" class="text-black cursor-pointer" v-else />
                        </template>
                    </el-input>
                </el-form-item>
                <br>
                <el-button type="primary" size="large" class="w-full" @click="submitForm"
                    :disabled="form.processing" :loading="form.processing">Buat Akun</el-button>
            </el-form>

            <div class="mt-8 text-center">
                <span class="text-sm text-gray-500 dark:text-gray-300">Sudah punya akun? </span>
                <a @click="signInAction" class="text-blue-500 hover:text-blue-600">Login</a>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import BsIcon from '@/Components/BsIcon.vue';
import { useReCaptcha } from 'vue-recaptcha-v3';

    const showPassword = ref(false);
    const year = new Date().getFullYear();
    const form = useForm({
        name: '',
        nik: '',
        email: '',
        no_telp: '',
        tgl_lahir: '',
        alamat: '',
        username: '',
        password: '',
        token: '',
        role:[7]
    });

    const formCreateAccountRef = ref();

    function signInAction() {
        router.get('/login')
    };

    const rules = {
      username: [
        { required: true, message: 'Username is required', trigger: 'blur' },
        {
          validator: (rule, value, callback) => {
            if (/\s/.test(value)) {
              callback(new Error('Username cannot contain spaces'));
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

    // const { executeRecaptcha } = useReCaptcha() || {};

    const submitForm = async () => {
        if (!executeRecaptcha) {
            console.error("reCAPTCHA not initialized");
            return;
        }

        console.log('tes');

        try {
            form.token = await executeRecaptcha('submit_form');
            console.log('reCAPTCHA token:', form.token);
            // Send token to the backend
            await formCreateAccountRef.value.validate(async (valid, fields) => {
                if (valid) {
                    form.post(route('signUp.store'), {
                        onSuccess: () => {
                            ElMessage({
                                message: 'Akun Berhasil dibuat !!!',
                                type: 'success',
                            });

                            router.get('/login');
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
            console.error('reCAPTCHA error:', error);
        }
    }
</script>
