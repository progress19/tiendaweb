import { ref, reactive, computed, watch } from 'vue'
import axios from 'axios'

// Estado global de localización
const currentLocale = ref('es')
const translations = reactive({})
const availableLocales = ref(['es', 'en', 'pt'])
const isLoading = ref(false)

// Configuración de idiomas con banderas
const languageConfig = {
  es: {
    name: 'Español',
    flag: '🇦🇷',
    code: 'es'
  },
  en: {
    name: 'English',
    flag: '🇺🇸',
    code: 'en'
  },
  pt: {
    name: 'Português',
    flag: '🇧🇷',
    code: 'pt'
  }
}

export function useLocalization() {
  // Obtener configuración de idioma
  const getLanguageConfig = (locale) => {
    return languageConfig[locale] || languageConfig.es
  }

  // Función para obtener valor anidado de un objeto usando notación punto
  const getNestedValue = (obj, path) => {
    return path.split('.').reduce((current, key) => {
      return current && current[key] !== undefined ? current[key] : null
    }, obj)
  }

  // Función principal de traducción
  const t = (key, replacements = {}) => {
    const translation = getNestedValue(translations, key)
    
    if (!translation) {
      console.warn(`Translation missing for key: ${key}`)
      return key
    }
    
    // Si es un string, aplicar reemplazos
    if (typeof translation === 'string') {
      let result = translation
      
      // Reemplazar parámetros con formato :param
      Object.keys(replacements).forEach(param => {
        const placeholder = `:${param}`
        result = result.replace(new RegExp(placeholder, 'g'), replacements[param])
      })
      
      return result
    }
    
    // Si es un array (para plurales), usar el primer elemento por ahora
    if (Array.isArray(translation)) {
      return translation[0]
    }
    
    return translation
  }

  // Función para manejar plurales
  const tc = (key, count = 1, replacements = {}) => {
    const translation = getNestedValue(translations, key)
    
    if (!translation) {
      console.warn(`Translation missing for key: ${key}`)
      return key
    }
    
    // Si es un string con separadores de plural (|)
    if (typeof translation === 'string' && translation.includes('|')) {
      const parts = translation.split('|')
      let selectedTranslation
      
      if (count === 1) {
        selectedTranslation = parts[0] // Singular
      } else {
        selectedTranslation = parts[1] || parts[0] // Plural o fallback a singular
      }
      
      // Aplicar reemplazos
      Object.keys(replacements).forEach(param => {
        const placeholder = `:${param}`
        selectedTranslation = selectedTranslation.replace(new RegExp(placeholder, 'g'), replacements[param])
      })
      
      return selectedTranslation
    }
    
    return t(key, replacements)
  }

  // Cargar traducciones desde la API
  const loadTranslations = async (locale = null) => {
    isLoading.value = true
    
    try {
      const targetLocale = locale || currentLocale.value
      const response = await axios.get(`/api/localization/translations/${targetLocale}`)
      
      if (response.data.translations) {
        // Limpiar traducciones anteriores
        Object.keys(translations).forEach(key => {
          delete translations[key]
        })
        
        // Asignar nuevas traducciones
        Object.assign(translations, response.data.translations)
        
        currentLocale.value = response.data.locale
        availableLocales.value = response.data.available_locales
        
        // Guardar en localStorage
        localStorage.setItem('app_locale', currentLocale.value)
        
        return true
      }
    } catch (error) {
      console.error('Error loading translations:', error)
      return false
    } finally {
      isLoading.value = false
    }
  }

  // Cambiar idioma
  const setLocale = async (locale) => {
    if (!availableLocales.value.includes(locale)) {
      console.warn(`Locale ${locale} is not available`)
      return false
    }

    try {
      // Notificar al backend
      await axios.post('/api/localization/set-locale', { locale })
      
      // Cargar traducciones del nuevo idioma
      const success = await loadTranslations(locale)
      
      if (success) {
        currentLocale.value = locale
        return true
      }
      
      return false
    } catch (error) {
      console.error('Error setting locale:', error)
      return false
    }
  }

  // Obtener idioma actual del servidor
  const getCurrentLocale = async () => {
    try {
      const response = await axios.get('/api/localization/current-locale')
      currentLocale.value = response.data.locale
      availableLocales.value = response.data.available_locales
      return response.data.locale
    } catch (error) {
      console.error('Error getting current locale:', error)
      return currentLocale.value
    }
  }

  // Inicializar localización
  const initLocalization = async () => {
    // Intentar obtener idioma guardado o del servidor
    const savedLocale = localStorage.getItem('app_locale')
    const serverLocale = await getCurrentLocale()
    
    const preferredLocale = savedLocale || serverLocale || 'es'
    
    // Cargar traducciones del idioma preferido
    await loadTranslations(preferredLocale)
  }

  // Computed para obtener lista de idiomas disponibles con configuración
  const availableLanguages = computed(() => {
    return availableLocales.value.map(locale => ({
      ...getLanguageConfig(locale),
      locale,
      active: locale === currentLocale.value
    }))
  })

  // Watch para cambios en el idioma
  watch(currentLocale, (newLocale) => {
    document.documentElement.lang = newLocale
  }, { immediate: true })

  return {
    // Estado
    currentLocale: computed(() => currentLocale.value),
    availableLocales: computed(() => availableLocales.value),
    availableLanguages,
    isLoading: computed(() => isLoading.value),
    
    // Funciones de traducción
    t,
    tc,
    
    // Funciones de control
    setLocale,
    loadTranslations,
    getCurrentLocale,
    initLocalization,
    getLanguageConfig,
    
    // Utilidades
    translations: computed(() => translations)
  }
}