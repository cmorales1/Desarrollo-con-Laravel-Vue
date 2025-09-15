<template>
  <section>
    <h1>Tareas</h1>

    <form @submit.prevent="createTask" style="display:grid; gap:0.5rem; max-width:520px; margin-bottom:1rem;">
      <label>
        Usuario asignado
        <select v-model="form.usuario_id" required>
          <option value="" disabled>Seleccione usuario</option>
          <option v-for="u in usuarios" :key="u.id" :value="u.id">{{ u.nombre }} ({{u.email}})</option>
        </select>
      </label>

      <input v-model="form.titulo" placeholder="Título" required />

      <textarea v-model="form.descripcion" placeholder="Descripción (opcional)"></textarea>

      <label>
        Estado
        <select v-model="form.estado" required>
          <option value="pendiente">Pendiente</option>
          <option value="en_progreso">En progreso</option>
          <option value="completada">Completada</option>
        </select>
      </label>

      <label>
        Fecha de vencimiento
        <input type="date" v-model="form.fecha_vencimiento" />
      </label>

      <button type="submit">Crear tarea</button>
    </form>

    <button @click="descargarExcel" style="margin-bottom:1rem;">DESCARGAR FORMULARIO</button>

    <table border="1" cellspacing="0" cellpadding="6">
      <thead>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Estado</th>
          <th>Vence</th>
          <th>Asignado a</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="t in tareas" :key="t.id">
          <td>{{ t.id }}</td>
          <td>{{ t.titulo }}</td>
          <td>{{ t.estado }}</td>
          <td>{{ t.fecha_vencimiento || '' }}</td>
          <td>{{ t.usuario ? (t.usuario.nombre + ' (' + t.usuario.email + ')') : '' }}</td>
        </tr>
      </tbody>
    </table>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const usuarios = ref([])
const tareas = ref([])
const form = ref({
  usuario_id: '',
  titulo: '',
  descripcion: '',
  estado: 'pendiente',
  fecha_vencimiento: ''
})

async function fetchUsers(){
  const { data } = await api.get('/usuarios')
  usuarios.value = data
}

async function fetchTasks(){
  const { data } = await api.get('/tareas')
  tareas.value = data
}

async function createTask(){
  try {
    await api.post('/tareas', form.value)
    form.value = { usuario_id:'', titulo:'', descripcion:'', estado:'pendiente', fecha_vencimiento:'' }
    await fetchTasks()
    alert('Tarea creada')
  } catch (e) {
    alert('Error al crear tarea')
    console.error(e)
  }
}

async function descargarExcel(){
  try {
    const res = await api.get('/tareas/exportar', { responseType: 'blob' })
    const url = window.URL.createObjectURL(new Blob([res.data]))
    const a = document.createElement('a')
    a.href = url
    a.download = 'tareas_pendientes.xlsx'
    a.click()
    window.URL.revokeObjectURL(url)
  } catch (e) {
    alert('No se pudo descargar el Excel')
    console.error(e)
  }
}

onMounted(async ()=>{
  await fetchUsers()
  await fetchTasks()
})
</script>
