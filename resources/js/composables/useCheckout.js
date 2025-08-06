import { ref, reactive, computed } from 'vue'
import axios from 'axios'
import { useLocalization } from './useLocalization'

/**
 * Composable para manejar la lógica de checkout
 */
export function useCheckout() {
  // Usar localizacion
  const { t } = useLocalization()
  // Estado reactivo
  const showCheckout = ref(false)
  const procesandoCheckout = ref(false)
  const checkoutErrors = ref({})
  
  // Formulario de checkout
  const checkoutForm = reactive({
    cliente: {
      nombre: '',
      email: '',
      telefono: ''
    },
    fecha_actividad: '',
    hora_inicio: '',
    hora_fin: '',
    observaciones: '',
    metodo_pago: 'transferencia'
  })

  // Métodos de pago disponibles
  const metodosPago = computed(() => [
    { id: 'transferencia', nombre: t('payment_methods.transferencia'), icon: '🏦' },
    { id: 'mercadopago', nombre: t('payment_methods.mercadopago'), icon: '💳' }
  ])

  // Validaciones
  const validarFormulario = () => {
    const errores = {}
    
    if (!checkoutForm.cliente.nombre.trim()) {
      errores.nombre = 'El nombre es requerido'
    }
    
    if (!checkoutForm.cliente.email.trim()) {
      errores.email = 'El email es requerido'
    } else if (!/\S+@\S+\.\S+/.test(checkoutForm.cliente.email)) {
      errores.email = 'El email no es válido'
    }
    
    if (!checkoutForm.cliente.telefono.trim()) {
      errores.telefono = 'El teléfono es requerido'
    }
    
    if (!checkoutForm.fecha_actividad) {
      errores.fecha_actividad = 'La fecha es requerida'
    }
    
    if (!checkoutForm.hora_inicio) {
      errores.hora_inicio = 'La hora de inicio es requerida'
    }
    
    if (!checkoutForm.hora_fin) {
      errores.hora_fin = 'La hora de fin es requerida'
    }
    
    checkoutErrors.value = errores
    return Object.keys(errores).length === 0
  }

  // Métodos del checkout
  const procederAlCheckout = () => {
    showCheckout.value = true
    // Limpiar errores previos
    checkoutErrors.value = {}
  }

  const cancelarCheckout = () => {
    showCheckout.value = false
    // Limpiar formulario
    limpiarFormulario()
  }

  const limpiarFormulario = () => {
    checkoutForm.cliente.nombre = ''
    checkoutForm.cliente.email = ''
    checkoutForm.cliente.telefono = ''
    checkoutForm.fecha_actividad = ''
    checkoutForm.hora_inicio = ''
    checkoutForm.hora_fin = ''
    checkoutForm.observaciones = ''
    checkoutForm.metodo_pago = 'transferencia'
    checkoutErrors.value = {}
  }

  const finalizarReserva = async (carritoItems, calcularTotal) => {
    if (!validarFormulario()) {
      return false
    }

    procesandoCheckout.value = true
    
    try {
      const reservaData = {
        cliente: checkoutForm.cliente,
        actividades: carritoItems.value,
        total: calcularTotal(),
        fecha_actividad: checkoutForm.fecha_actividad,
        hora_inicio: checkoutForm.hora_inicio,
        hora_fin: checkoutForm.hora_fin,
        observaciones: checkoutForm.observaciones,
        metodo_pago: checkoutForm.metodo_pago
      }

      const response = await axios.post('/api/reservas', reservaData)
      
      if (response.data.success) {
        // Reserva exitosa
        showCheckout.value = false
        limpiarFormulario()
        return {
          success: true,
          data: response.data,
          message: 'Reserva realizada exitosamente'
        }
      } else {
        throw new Error(response.data.message || 'Error al procesar la reserva')
      }
    } catch (error) {
      console.error('Error finalizando reserva:', error)
      
      if (error.response?.data?.errors) {
        checkoutErrors.value = error.response.data.errors
      }
      
      return {
        success: false,
        message: error.message || 'Error al procesar la reserva'
      }
    } finally {
      procesandoCheckout.value = false
    }
  }

  // Utilidades
  const formatearFecha = (fecha) => {
    return new Date(fecha).toLocaleDateString('es-AR', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    })
  }

  const formatearHora = (hora) => {
    return new Date(`2000-01-01T${hora}`).toLocaleTimeString('es-AR', {
      hour: '2-digit',
      minute: '2-digit'
    })
  }

  return {
    // Estado
    showCheckout,
    procesandoCheckout,
    checkoutErrors,
    checkoutForm,
    
    // Computed
    metodosPago,
    
    // Métodos
    validarFormulario,
    procederAlCheckout,
    cancelarCheckout,
    limpiarFormulario,
    finalizarReserva,
    formatearFecha,
    formatearHora
  }
}