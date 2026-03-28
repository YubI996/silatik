<template>
    <img src="/images/avatar-default.png" class="bg-[#e4e4e5]" name="profile-picture" alt="profile-picture"/>
</template>
<script setup>
import { ref } from 'vue';

const props = defineProps({
});

var pictNotFound = ref(false);

</script>