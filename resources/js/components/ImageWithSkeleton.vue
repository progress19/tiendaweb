<template>
  <div class="relative w-full h-full bg-gray-100 overflow-hidden rounded-t-3xl">
    <!-- Skeleton Loader -->
    <div 
      v-if="isLoading" 
      class="absolute inset-0 animate-pulse bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 bg-[length:200%_100%] animate-shimmer"
    >
      <!-- Skeleton content placeholder -->
      <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300">
        <!-- Animated gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-slide-right"></div>
        
        <!-- Camera icon placeholder in center -->
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center animate-pulse">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Real Image -->
    <transition name="fade-in" mode="out-in">
      <img 
        v-if="!isLoading"
        :src="src" 
        :alt="alt"
        class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105"
        @load="handleImageLoad"
        @error="handleImageError"
        :loading="lazyLoad ? 'lazy' : 'eager'"
      >
    </transition>

    <!-- Overlay Gradients (always visible when image is loaded) -->
    <div v-if="!isLoading" class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
    
    <!-- Bottom overlay content slot -->
    <div v-if="!isLoading" class="absolute bottom-4 left-4">
      <slot name="overlay-content"></slot>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'

const props = defineProps({
  src: {
    type: String,
    required: true
  },
  alt: {
    type: String,
    default: 'Imagen de actividad'
  },
  placeholderSrc: {
    type: String,
    default: '/images/actividades/placeholder.jpg'
  },
  lazyLoad: {
    type: Boolean,
    default: true
  },
  skeletonDuration: {
    type: Number,
    default: 800 // Minimum skeleton duration in ms
  }
})

const emit = defineEmits(['loaded', 'error'])

const isLoading = ref(true)
const actualSrc = ref(props.src)
const startTime = ref(Date.now())

const handleImageLoad = () => {
  const elapsedTime = Date.now() - startTime.value
  const remainingTime = Math.max(0, props.skeletonDuration - elapsedTime)
  
  // Ensure skeleton shows for minimum duration for better UX
  setTimeout(() => {
    isLoading.value = false
    emit('loaded')
  }, remainingTime)
}

const handleImageError = () => {
  console.warn(`Error loading image: ${actualSrc.value}`)
  actualSrc.value = props.placeholderSrc
  emit('error', actualSrc.value)
}

// Reset loading state when src changes
watch(() => props.src, (newSrc) => {
  isLoading.value = true
  actualSrc.value = newSrc
  startTime.value = Date.now()
})

onMounted(() => {
  startTime.value = Date.now()
})
</script>

<style scoped>
@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

@keyframes slide-right {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.animate-shimmer {
  animation: shimmer 2s infinite ease-in-out;
}

.animate-slide-right {
  animation: slide-right 1.5s infinite ease-in-out;
}

.fade-in-enter-active {
  transition: opacity 0.5s ease-in-out;
}

.fade-in-enter-from {
  opacity: 0;
}

.fade-in-leave-active {
  transition: opacity 0.3s ease-in-out;
}

.fade-in-leave-to {
  opacity: 0;
}
</style>