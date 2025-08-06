import { ref, onMounted, onUnmounted, nextTick } from 'vue'

/**
 * Composable para manejar la lógica de UI y UX
 */
export function useUI() {
  // Estado reactivo
  const showInfoModal = ref(false)
  const notification = ref({
    show: false,
    message: '',
    type: 'success' // success, error, warning, info
  })
  
  // Imágenes de fondo
  const imagenesFondo = ref([
    '/images/fondo/2.jpg',
    '/images/fondo/IMG_0252-scaled.webp',
    '/images/fondo/IMG_6243-1.webp',
    '/images/fondo/IMG_8253-scaled.webp',
    '/images/fondo/IMG_8707-scaled.webp',
    '/images/fondo/fondo1.webp'
  ])
  const imagenFondoActual = ref('')

  // Detección de dispositivo móvil
  const isMobileDevice = ref(false)

  // Métodos de UI
  const toggleInfoModal = () => {
    showInfoModal.value = !showInfoModal.value
  }

  const showNotification = (message, type = 'success', duration = 3000) => {
    notification.value = {
      show: true,
      message,
      type
    }
    
    setTimeout(() => {
      hideNotification()
    }, duration)
  }

  const hideNotification = () => {
    notification.value.show = false
    setTimeout(() => {
      notification.value.message = ''
      notification.value.type = 'success'
    }, 300)
  }

  // Callback para cambio de imagen personalizado
  let callbackCambioImagen = null
  
  // Registrar callback para cambio de imagen
  const registrarCallbackCambioImagen = (callback) => {
    callbackCambioImagen = callback
  }

  // Manejo de imágenes de fondo con transición suave
  const seleccionarImagenAleatoria = () => {
    let nuevaImagen
    do {
      const indiceAleatorio = Math.floor(Math.random() * imagenesFondo.value.length)
      nuevaImagen = imagenesFondo.value[indiceAleatorio]
    } while (nuevaImagen === imagenFondoActual.value && imagenesFondo.value.length > 1)
    
    // Si hay callback personalizado, usarlo; sino usar el método directo
    if (callbackCambioImagen) {
      callbackCambioImagen(nuevaImagen)
    } else {
      imagenFondoActual.value = nuevaImagen
    }
  }

  // Efectos ripple para botones
  const createRipple = (event) => {
    const button = event.currentTarget
    const ripple = document.createElement('span')
    const rect = button.getBoundingClientRect()
    const size = Math.max(rect.width, rect.height)
    const x = event.clientX - rect.left - size / 2
    const y = event.clientY - rect.top - size / 2
    
    ripple.classList.add('ripple')
    ripple.style.width = ripple.style.height = size + 'px'
    ripple.style.left = x + 'px'
    ripple.style.top = y + 'px'
    
    button.appendChild(ripple)
    
    setTimeout(() => {
      ripple.remove()
    }, 600)
  }

  // Detección de dispositivo móvil
  const detectMobileDevice = () => {
    isMobileDevice.value = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth <= 768
  }

  // Manejo de eventos de teclado
  const handleKeyPress = (event) => {
    // Cerrar modales con ESC
    if (event.key === 'Escape') {
      showInfoModal.value = false
    }
  }

  // Manejo de redimensionamiento de ventana
  const handleResize = () => {
    detectMobileDevice()
  }

  // Utilidades de scroll
  const scrollToTop = () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    })
  }

  const scrollToElement = (elementId) => {
    const element = document.getElementById(elementId)
    if (element) {
      element.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      })
    }
  }

  // Utilidades de formato
  const capitalizeFirst = (str) => {
    return str.charAt(0).toUpperCase() + str.slice(1)
  }

  const truncateText = (text, maxLength = 100) => {
    if (text.length <= maxLength) return text
    return text.substring(0, maxLength) + '...'
  }

  // Variable para el interval de imágenes
  let intervalImagenes = null
  
  // Iniciar rotación automática de imágenes
  const iniciarRotacionImagenes = () => {
    // Seleccionar imagen inicial
    seleccionarImagenAleatoria()
    
    // Cambiar imagen cada 30 segundos para permitir transiciones suaves
    intervalImagenes = setInterval(() => {
      seleccionarImagenAleatoria()
    }, 30000)
  }
  
  // Detener rotación de imágenes
  const detenerRotacionImagenes = () => {
    if (intervalImagenes) {
      clearInterval(intervalImagenes)
      intervalImagenes = null
    }
  }

  // Ciclo de vida
  const initializeUI = () => {
    detectMobileDevice()
    iniciarRotacionImagenes()
    
    // Event listeners
    window.addEventListener('keydown', handleKeyPress)
    window.addEventListener('resize', handleResize)
  }

  const cleanupUI = () => {
    // Cleanup event listeners
    window.removeEventListener('keydown', handleKeyPress)
    window.removeEventListener('resize', handleResize)
    
    // Limpiar interval de imágenes
    detenerRotacionImagenes()
  }

  // Métodos de animación
  const animateElement = (element, animationClass, duration = 1000) => {
    if (!element) return
    
    element.classList.add(animationClass)
    
    setTimeout(() => {
      element.classList.remove(animationClass)
    }, duration)
  }

  const triggerAnimation = (selector, animationClass, duration = 1000) => {
    const element = document.querySelector(selector)
    if (element) {
      animateElement(element, animationClass, duration)
    }
  }

  return {
    // Estado
    showInfoModal,
    notification,
    imagenesFondo,
    imagenFondoActual,
    isMobileDevice,
    
    // Métodos
    toggleInfoModal,
    showNotification,
    hideNotification,
    seleccionarImagenAleatoria,
    registrarCallbackCambioImagen,
    iniciarRotacionImagenes,
    detenerRotacionImagenes,
    createRipple,
    detectMobileDevice,
    handleKeyPress,
    handleResize,
    scrollToTop,
    scrollToElement,
    capitalizeFirst,
    truncateText,
    initializeUI,
    cleanupUI,
    animateElement,
    triggerAnimation
  }
}