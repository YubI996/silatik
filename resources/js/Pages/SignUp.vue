<template>
<div class="p-4 sm:p-20 bg-blue-100">
        <div class="max-w-lg mx-auto bg-white rounded-lg shadow-md py-10 flex flex-col items-center">
            <h1 class="text-xl font-bold text-center text-black mb-8">Buat Akun SILATIK Anda</h1>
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
                <!-- <el-form-item prop="password" label="Password" :required="true">
                    <el-input size="large" :type="showPassword ? 'text' : 'password'" v-model="form.password">
                        <template #suffix>
                            <BsIcon @click="showPassword = !showPassword" icon="eye-slash" class="text-black cursor-pointer" v-if="showPassword" />
                            <BsIcon @click="showPassword = !showPassword" icon="eye" class="text-black cursor-pointer" v-else />
                        </template>
                    </el-input>
                </el-form-item> -->
                <el-form-item :error="getFormPasswordError('password')" prop="password" label="Password" :required="true" :rules=" { required: true, message: 'Field must not be empty', trigger: 'blur' }">
                    <el-input size="large" :type="showPassword ? 'text' : 'password'" v-model="form.password">
                        <template #suffix>
                            <BsIcon @click="showPassword = !showPassword" icon="eye-slash" class="text-black cursor-pointer" v-if="showPassword" />
                            <BsIcon @click="showPassword = !showPassword" icon="eye" class="text-black cursor-pointer" v-else />
                        </template>
                    </el-input>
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
                <BsButton class="flex-grow w-full" type="primary" @click="submitForm"
                :disabled="form.processing" :loading="form.processing">Buat Akun</BsButton>
            </el-form>

            <div class="mt-8 text-center">
                <span class="text-sm text-black">Sudah punya akun? </span>
                <a @click="signInAction" class="text-blue-500 hover:text-blue-600 cursor-pointer">Login</a>
            </div>
        </div>
    </div>
</template>

<style scoped>

    .el-button--primary {
        --tw-bg-opacity: 1;
        background-color: rgb(18 104 179 / var(--tw-bg-opacity)) !important;
    }
</style>

<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import BsIcon from '@/Components/BsIcon.vue';
import BsButton from '@/Components/BsButton.vue';
import VueClientRecaptcha from 'vue-client-recaptcha'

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

    var passwordCondtion = computed(()=>{
        return [
            form.password.length >= 8 && form.password.length <= 50,    
            /[a-z]/.test(form.password),                                            
            /[A-Z]/.test(form.password),                                            
            /[0-9]/.test(form.password),                                            
            /[^a-zA-Z0-9]/.test(form.password),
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

    const submitForm = async () => {
        if (isCaptchaValid.value === false) {
            ElMessage({
                message: 'Captcha tidak valid',
                type: 'error',
            });
            return;
            
        }

        try {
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
                            console.log(errors);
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
<style>
@import url("/node_modules/vue-client-recaptcha/dist/style.css");
.vue_client_recaptcha {
    padding: 10px !important;
}
</style>
