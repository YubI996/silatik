<template>

    <!-- component -->
    <div class="bg-white flex justify-center items-center h-screen">
        <!-- Left: Login Form -->
        <div class= "lg:p-20 md:p-52 sm:20 p-8 w-full items-center justify-center lg:w-[35%]">
            <div class="flex text-center items-center justify-center pb-4">
                <img src="/images/logo/SILATIK.png" class="items-center" style="width:70%;" />
            </div>
            <!-- <span class="pb-4 font-extrabold text-center text-2xl">Selamat datang</span> -->
            <br>
            <el-form ref="formLoginRef" :model="form" label-width="200px" label-position="top" require-asterisk-position="right">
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
                <p class="mt-6 text-sm text-right text-gray-600">
                    <a @click="lupaPasswordPage" class="text-primary cursor-pointer">Lupa password</a>
                </p>
                <br>
                <el-button native-type="submit" type="primary" size="large" class="w-full my-2" @click="login"
                    :disabled="form.processing" :loading="form.processing">Login</el-button>
                    <el-divider>
                        OR
                    </el-divider>
                    <div class="mt-6 text-center">
                        <GoogleLogin class="google-button" :callback="callback" />
                    </div>
            </el-form>
            <!-- Sign up  Link -->
            <p class="mt-6 text-sm text-center text-gray-600">Belum punya akun? 
                <a @click="signUp" class="text-primary hover:underline cursor-pointer">Buat sekarang</a>
            </p>
            <p class="absolute bottom-6 mt-6 text-sm text-centertext-primary">{{ year }}&copy; SILATIK</p>
        </div>
        <!-- Right: Image -->
        <div class="w-[65%] h-screen hidden lg:block">
            <img src="/images/bg_login_web.jpg" alt="Placeholder Image" class="object-cover w-full h-full">
        </div>
    </div>

</template>
<style>
@import url("/node_modules/vue-client-recaptcha/dist/style.css");
.vue_client_recaptcha {
    padding: 10px !important;
}
</style>
<style scoped>
    .google-button {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .el-button--primary {
        --tw-bg-opacity: 1;
        background-color: rgb(18 104 179 / var(--tw-bg-opacity)) !important;
    }
</style>
<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import BsIcon from '@/Components/BsIcon.vue';
import VueClientRecaptcha from 'vue-client-recaptcha'



function signUp() {
    router.get('/signUp'); 
}
function lupaPasswordPage() {
    router.get('/lupaPasswordPage'); 
}

const showPassword = ref(false);
const year = new Date().getFullYear();
const form = useForm({
    username: '',
    password: '',
});

const formLoginRef = ref();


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

const login = async () => {

    if (isCaptchaValid.value === false) {
         ElMessage({
             message: 'Captcha tidak valid',
             type: 'error',
         });
         return;
         
    }

    await formLoginRef.value.validate(async (valid, fields) => {
        if (valid) {
            form.post('/login', {
                onSuccess: () => {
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

const callback = async (response) => {
  // The response contains the credential token
  const idToken = response.credential;

  try {
    // Send the token to the backend for verification
    await router.post('/google-login', { idToken });
  } catch (error) {
    console.error('Login failed', error);
  }
};

</script>
