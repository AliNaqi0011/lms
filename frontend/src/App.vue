<template>
  <div id="app">
    <router-view v-slot="{ Component }">
      <component :is="Component" v-if="Component" />
      <div v-else class="p-8 text-center">
        <p>Loading application...</p>
      </div>
    </router-view>
  </div>
</template>

<script>
export default {
  name: 'App'
}
</script>