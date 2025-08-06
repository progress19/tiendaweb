import { ref, computed, nextTick } from 'vue'
import axios from 'axios'

/**
 * Composable para manejar la lógica de actividades
 */
export function useActividades() {
  // Estado reactivo
  const actividades = ref([])
  const actividadesFiltradas = ref([])
  const filtroActividad = ref('todas')
  const showMobileFilterDropdown = ref(false)
  const loading = ref(false)
  const showActividades = ref(false)

  // Computed properties
  const dificultades = computed(() => [
    'todas'
  ])

  const actividadesPorDificultad = computed(() => {
    return {
      'todas': actividades.value.length
    }
  })

  // Métodos para filtros
  const cambiarFiltro = (filtro) => {
    filtroActividad.value = filtro
    showMobileFilterDropdown.value = false
    filtrarActividades()
  }

  const filtrarActividades = () => {
    actividadesFiltradas.value = actividades.value
  }

  const toggleMobileFilterDropdown = () => {
    showMobileFilterDropdown.value = !showMobileFilterDropdown.value
  }

  // Métodos para cargar datos
  const cargarActividades = async () => {
    loading.value = true
    try {
      const response = await axios.get('/api/paquetes')
      actividades.value = response.data
      filtrarActividades()
      
      // Delay para mejorar UX
      await new Promise(resolve => setTimeout(resolve, 300))
    } catch (error) {
      console.error('Error cargando paquetes:', error)
    } finally {
      loading.value = false
    }
  }

  const inicializarActividades = async () => {
    await cargarActividades()
    showActividades.value = true
  }

  // Utilidades
  const formatearPrecio = (precio) => {
    return new Intl.NumberFormat('es-AR', {
      style: 'currency',
      currency: 'ARS',
      minimumFractionDigits: 0
    }).format(precio)
  }

  const getDificultadColor = (dificultad) => {
    const colores = {
      'facil': 'bg-green-100 text-green-800',
      'moderada': 'bg-yellow-100 text-yellow-800',
      'dificil': 'bg-orange-100 text-orange-800',
      'extrema': 'bg-red-100 text-red-800'
    }
    return colores[dificultad] || 'bg-gray-100 text-gray-800'
  }

  const getDificultadIcon = (dificultad) => {
    const iconos = {
      'facil': '🟢',
      'moderada': '🟡',
      'dificil': '🟠',
      'extrema': '🔴'
    }
    return iconos[dificultad] || '⚪'
  }

  const getImagenActividad = (imagen) => {
    if (!imagen) return '/images/actividades/placeholder.svg'
    
    // Si ya es una URL completa, devolverla tal como está
    if (imagen.startsWith('http')) return imagen
    
    // Si es una ruta relativa, agregar el prefijo
    const rutaCompleta = `/images/actividades/${imagen}`
    return rutaCompleta
  }

  return {
    // Estado
    actividades,
    actividadesFiltradas,
    filtroActividad,
    showMobileFilterDropdown,
    loading,
    showActividades,
    
    // Computed
    dificultades,
    actividadesPorDificultad,
    
    // Métodos
    cambiarFiltro,
    filtrarActividades,
    toggleMobileFilterDropdown,
    cargarActividades,
    inicializarActividades,
    formatearPrecio,
    getDificultadColor,
    getDificultadIcon,
    getImagenActividad
  }
}