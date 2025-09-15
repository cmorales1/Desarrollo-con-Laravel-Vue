<template>
  <section>
    <h1>Usuarios</h1>

    <form @submit.prevent="createUser" style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem;">
      <input v-model="form.nombre" placeholder="Nombre" required />
      <input v-model="form.email" type="email" placeholder="Email" required />
      <input v-model="form.password" type="password" placeholder="Password" required />
      <button type="submit">Agregar</button>
    </form>

    <table border="1" cellspacing="0" cellpadding="6">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Creado</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="u in usuarios" :key="u.id">
          <td>{{ u.id }}</td>
          <td>{{ u.nombre }}</td>
          <td>{{ u.email }}</td>
          <td>{{ formatDate(u.created_at) }}</td>
        </tr>
      </tbody>
    </table>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const usuarios = ref([])
const form = ref({ nombre: '', email: '', password: '' })

function formatDate(v){
  if(!v) return ''
  try{
    return new Date(v).toLocaleString()
  }catch{
    return v
  }
}

async function fetchUsers(){
  const { data } = await api.get('/usuarios')
  usuarios.value = data
}

async function createUser(){
  try{
    await api.post('/usuarios', form.value)
    form.value = { nombre: '', email: '', password: '' }
    await fetchUsers()
    alert('Usuario creado')
  }catch(e){
    alert('Error al crear usuario (¿email duplicado?)')
    console.error(e)
  }
}

onMounted(fetchUsers)
</script>
