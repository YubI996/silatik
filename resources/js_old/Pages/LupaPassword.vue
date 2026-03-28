<template>
<div class="p-20 bg-blue-100">
        <div class="max-w-lg mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md py-10 flex flex-col items-center">
            <h1 class="text-xl font-bold text-center text-gray-700 dark:text-gray-200 mb-8">Lupa Password</h1>
            <el-form class="w-[90%]" ref="formResetPasswordAccountRef" :model="form" label-position="top" require-asterisk-position="right">

                <el-form-item prop="nik" label="NIK" :required="true">
                    <el-input size="large" type="number" v-model="form.nik" />
                </el-form-item>
                <el-form-item prop="email" label="Email" :required="true">
                    <el-input size="large" type="email" v-model="form.email" />
                </el-form-item>
                <el-button type="primary" size="large" class="w-full" @click="submitForm"
                    :disabled="form.processing" :loading="form.processing">Reset password</el-button>
            </el-form>
        </div>
    </div>
    <FooterHome/>

</template>

<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import FooterHome from './FooterHome.vue';
import BsIcon from '@/Components/BsIcon.vue';

    const showPassword = ref(false);
    const year = new Date().getFullYear();
    const form = useForm({
        nik: '',
        email: '',
    });

    const formResetPasswordAccountRef = ref();

    const submitForm = async () => {

        try {
            // Send token to the backend
            await formResetPasswordAccountRef.value.validate(async (valid, fields) => {
                if (valid) {
                    form.post(route('lupaPassword'), {
                        onSuccess: () => {
                            ElMessage({
                                message: 'password telah direset, silahkan cek email anda !!!',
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
            console.error('error:', error);
        }
    }
</script>
