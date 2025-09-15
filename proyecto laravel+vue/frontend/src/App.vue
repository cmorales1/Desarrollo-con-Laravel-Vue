<template>
  <main style="max-width: 1100px; margin: 2rem auto; font-family: system-ui, sans-serif;">
    <nav style="display:flex; gap:1rem; margin-bottom:1.5rem;">
      <router-link to="/">Login</router-link>
      <router-link to="/usuarios">Usuarios</router-link>
      <router-link to="/tareas">Tareas</router-link>
    </nav>
    <router-view />
  </main>
</template>

<script setup>
</script>
