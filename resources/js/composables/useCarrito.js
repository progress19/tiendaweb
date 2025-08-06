import { ref, computed, nextTick } from 'vue'

/**
 * Composable para manejar la lógica del carrito
 */
export function useCarrito() {
  // Estado reactivo del carrito
  const carritoItems = ref([])
  const showCarrito = ref(false)
  const animatingPrices = ref({})
  
  // Clave para localStorage
  const CART_STORAGE_KEY = 'eucatigre_carrito'

  // Computed properties
  const totalItems = computed(() => 
    carritoItems.value.reduce((total, item) => total + item.cantidad, 0)
  )

  const calcularTotal = () => {
    return carritoItems.value.reduce((total, item) => {
      return total + (item.precio_unitario * item.cantidad)
    }, 0)
  }

  // Métodos del carrito
  const agregarAlCarrito = async (actividad) => {
    const itemExistente = carritoItems.value.find(item => item.id === actividad.id)
    
    if (itemExistente) {
      itemExistente.cantidad += 1
      animarPrecio(actividad.id, 'increase')
    } else {
      carritoItems.value.push({
        id: actividad.id,
        nombre: actividad.nombre,
        precio_unitario: actividad.precio,
        cantidad: 1,
        imagen: actividad.imagen,
        entradas_incluidas: actividad.entradas_incluidas
      })
      animarPrecio(actividad.id, 'new')
    }
    
    guardarCarritoEnStorage()
    await nextTick()
    animarPrecio('total', 'pulse')
  }

  const quitarDelCarrito = async (idActividad) => {
    const index = carritoItems.value.findIndex(item => item.id === idActividad)
    if (index !== -1) {
      const item = carritoItems.value[index]
      
      if (item.cantidad > 1) {
        item.cantidad -= 1
        animarPrecio(idActividad, 'decrease')
      } else {
        carritoItems.value.splice(index, 1)
        animarPrecio(idActividad, 'remove')
      }
      
      guardarCarritoEnStorage()
      await nextTick()
      animarPrecio('total', 'pulse')
    }
  }

  const eliminarDelCarrito = async (idActividad) => {
    const index = carritoItems.value.findIndex(item => item.id === idActividad)
    if (index !== -1) {
      carritoItems.value.splice(index, 1)
      guardarCarritoEnStorage()
      await nextTick()
      animarPrecio('total', 'pulse')
    }
  }

  const vaciarCarrito = () => {
    carritoItems.value = []
    guardarCarritoEnStorage()
  }

  const toggleCarrito = () => {
    showCarrito.value = !showCarrito.value
  }

  // Animaciones de precio
  const animarPrecio = (id, tipo) => {
    animatingPrices.value[id] = tipo
    setTimeout(() => {
      animatingPrices.value[id] = ''
    }, 600)
  }

  // Persistencia en localStorage
  const guardarCarritoEnStorage = () => {
    try {
      localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(carritoItems.value))
    } catch (error) {
      console.error('Error guardando carrito en localStorage:', error)
    }
  }

  const cargarCarritoDesdeStorage = () => {
    try {
      const carritoGuardado = localStorage.getItem(CART_STORAGE_KEY)
      if (carritoGuardado) {
        const carritoParseado = JSON.parse(carritoGuardado)
        if (Array.isArray(carritoParseado) && carritoParseado.length > 0) {
          carritoItems.value = carritoParseado
          console.log(`Carrito restaurado: ${carritoParseado.length} items`)
        }
      }
    } catch (error) {
      console.error('Error cargando carrito desde localStorage:', error)
      localStorage.removeItem(CART_STORAGE_KEY)
    }
  }

  const limpiarStorageCarrito = () => {
    try {
      localStorage.removeItem(CART_STORAGE_KEY)
    } catch (error) {
      console.error('Error limpiando localStorage:', error)
    }
  }

  return {
    // Estado
    carritoItems,
    showCarrito,
    animatingPrices,
    
    // Computed
    totalItems,
    
    // Métodos
    calcularTotal,
    agregarAlCarrito,
    quitarDelCarrito,
    eliminarDelCarrito,
    vaciarCarrito,
    toggleCarrito,
    animarPrecio,
    guardarCarritoEnStorage,
    cargarCarritoDesdeStorage,
    limpiarStorageCarrito
  }
}