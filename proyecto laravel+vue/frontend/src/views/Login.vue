<template>
  <section>
    <h1>Login</h1>
    <form @submit.prevent="doLogin" style="display:grid; gap:0.75rem; max-width: 420px;">
      <input v-model="email" type="email" placeholder="Email" required />
      <input v-model="password" type="password" placeholder="Password" required />
      <button type="submit">Entrar</button>
    </form>

    <div v-if="token" style="margin-top: 1rem;">
      <strong>Token:</strong>
      <code style="display:block; word-break: break-all;">{{ token }}</code>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue'
import api, { setToken } from '../services/api'

const email = ref('')
const password = ref('')
const token = ref(localStorage.getItem('token') || '')

if (token.value) setToken(token.value)

async function doLogin() {
  try {
    const { data } = await api.post('/login', { email: email.value, password: password.value })
    token.value = data.token
    localStorage.setItem('token', token.value)
    setToken(token.value)
    alert('Login OK')
  } catch (e) {
    alert('Error de login')
    console.error(e)
  }
}
</script>
