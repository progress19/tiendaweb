<template>
  <div class="relative">
    <!-- Botón del selector -->
    <button
      @click="toggleDropdown"
      class="flex items-center space-x-2 bg-white/20 hover:bg-white/30 text-white px-3 py-2 rounded-full transition-all duration-200 border border-white/30 backdrop-blur-sm"
      :class="{ 'bg-white/30': isOpen }"
    >
      <span class="text-lg">{{ currentLanguage.flag }}</span>
      <span class="hidden sm:inline text-sm font-medium">{{ currentLanguage.name }}</span>
      <svg 
        class="w-4 h-4 transition-transform duration-200" 
        :class="{ 'rotate-180': isOpen }"
        fill="none" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
    </button>

    <!-- Dropdown -->
    <transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 scale-95 translate-y-1"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-95 translate-y-1"
    >
      <div
        v-if="isOpen"
        class="absolute right-0 top-full mt-2 bg-white rounded-lg shadow-xl border border-gray-200 py-1 min-w-[160px] z-50"
      >
        <button
          v-for="language in availableLanguages"
          :key="language.locale"
          @click="selectLanguage(language.locale)"
          class="w-full flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
          :class="{ 
            'bg-adventure-50 text-adventure-700 font-medium': language.active,
            'hover:bg-adventure-50': language.active
          }"
        >
          <span class="text-lg">{{ language.flag }}</span>
          <span>{{ language.name }}</span>
          <svg 
            v-if="language.active" 
            class="w-4 h-4 ml-auto text-adventure-600" 
            fill="none" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </button>
      </div>
    </transition>

    <!-- Overlay para cerrar el dropdown -->
    <div
      v-if="isOpen"
      @click="closeDropdown"
      class="fixed inset-0 z-40"
    ></div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useLocalization } from '../composables/useLocalization'

// Composable de localización
const { 
  availableLanguages, 
  currentLocale, 
  setLocale, 
  getLanguageConfig,
  isLoading 
} = useLocalization()

// Estado local
const isOpen = ref(false)

// Computadas
const currentLanguage = computed(() => {
  return getLanguageConfig(currentLocale.value)
})

// Métodos
const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

const closeDropdown = () => {
  isOpen.value = false
}

const selectLanguage = async (locale) => {
  if (locale === currentLocale.value) {
    closeDropdown()
    return
  }

  const success = await setLocale(locale)
  
  if (success) {
    closeDropdown()
    
    // Opcional: mostrar notificación de cambio de idioma
    const event = new CustomEvent('language-changed', {
      detail: { 
        locale, 
        language: getLanguageConfig(locale)
      }
    })
    window.dispatchEvent(event)
  }
}

// Cerrar dropdown con Escape
const handleKeydown = (event) => {
  if (event.key === 'Escape') {
    closeDropdown()
  }
}

// Lifecycle
onMounted(() => {
  document.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleKeydown)
})
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
.language-selector-dropdown {
  backdrop-filter: blur(8px);
}
</style>