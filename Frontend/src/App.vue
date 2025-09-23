<script setup>
import { RouterView } from 'vue-router'
</script>

<template>
  <Transition
    mode="out-in"
    appear
    enter-active-class="transition duration-300 ease-out delay-150"
    enter-from-class="opacity-0 translate-y-2"
    enter-to-class="opacity-100 translate-y-0"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="opacity-100 translate-y-0"
    leave-to-class="opacity-0 translate-y-2"
  >
    <!-- a key garante que o Vue aplique a animação em cada navegação -->
    <RouterView :key="$route.fullPath" />
  </Transition>
</template>
