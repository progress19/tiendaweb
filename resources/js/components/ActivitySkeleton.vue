<template>
  <div class="bg-white rounded-3xl shadow-2xl flex flex-col min-h-[420px] max-h-[560px] p-0 overflow-hidden animate-pulse">
    <!-- Image Skeleton with advanced shimmer -->
    <div class="relative h-56 w-full rounded-t-3xl mb-4 bg-gradient-to-br from-gray-200 to-gray-300 overflow-hidden">
      <!-- Animated shimmer overlay -->
      <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent animate-shimmer-slide"></div>
      
      <!-- Badge placeholder -->
      <div class="absolute top-4 left-4 z-10">
        <div class="w-16 h-6 bg-gray-300 rounded-full animate-pulse-soft"></div>
      </div>
      
      <!-- Duration badge placeholder -->
      <div class="absolute bottom-4 left-4">
        <div class="w-20 h-6 bg-gray-300 rounded animate-pulse-soft"></div>
      </div>
      
      <!-- Camera icon in center -->
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="w-16 h-16 bg-gray-300/50 rounded-full flex items-center justify-center animate-pulse-soft">
          <svg class="w-8 h-8 text-gray-400/60" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Content Skeleton -->
    <div class="px-5 pt-2 pb-4 flex flex-col gap-3 flex-grow">
      <!-- Title -->
      <div class="space-y-2">
        <div class="h-6 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 75%;"></div>
      </div>
      
      <!-- Description lines -->
      <div class="space-y-2 flex-grow">
        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 100%; animation-delay: 0.1s;"></div>
        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 85%; animation-delay: 0.2s;"></div>
        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 65%; animation-delay: 0.3s;"></div>
        <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 45%; animation-delay: 0.4s;"></div>
      </div>
      
      <!-- Price box -->
      <div class="bg-gray-100 rounded-lg p-3 mb-3 space-y-2">
        <div class="flex justify-between items-center">
          <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 60%; animation-delay: 0.5s;"></div>
          <div class="h-5 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 35%; animation-delay: 0.6s;"></div>
        </div>
        <div class="flex justify-between items-center">
          <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 50%; animation-delay: 0.7s;"></div>
          <div class="h-4 bg-gradient-to-r from-gray-200 to-gray-300 rounded animate-shimmer" style="width: 25%; animation-delay: 0.8s;"></div>
        </div>
      </div>
      
      <!-- Action buttons -->
      <div class="flex space-x-2 flex-shrink-0 mt-2">
        <div class="flex-1 h-10 bg-gradient-to-r from-gray-200 to-gray-300 rounded-lg animate-shimmer" style="animation-delay: 0.9s;"></div>
        <div class="w-24 h-10 bg-gradient-to-r from-gray-200 to-gray-300 rounded-lg animate-shimmer" style="animation-delay: 1.0s;"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Pure CSS skeleton, no JS needed for basic version
// Could add props for customization if needed
</script>

<style scoped>
@keyframes shimmer {
  0% { 
    background-position: -200% 0;
    opacity: 1;
  }
  50% {
    opacity: 0.8;
  }
  100% { 
    background-position: 200% 0;
    opacity: 1;
  }
}

@keyframes shimmer-slide {
  0% { 
    transform: translateX(-100%);
  }
  100% { 
    transform: translateX(100%);
  }
}

@keyframes pulse-soft {
  0%, 100% { 
    opacity: 1;
  }
  50% { 
    opacity: 0.7;
  }
}

.animate-shimmer {
  background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
  background-size: 200% 100%;
  animation: shimmer 2s infinite ease-in-out;
}

.animate-shimmer-slide {
  animation: shimmer-slide 2s infinite ease-in-out;
}

.animate-pulse-soft {
  animation: pulse-soft 2s infinite ease-in-out;
}

/* Staggered animation delays for more realistic loading */
.space-y-2 > div:nth-child(1) { animation-delay: 0s; }
.space-y-2 > div:nth-child(2) { animation-delay: 0.1s; }
.space-y-2 > div:nth-child(3) { animation-delay: 0.2s; }
.space-y-2 > div:nth-child(4) { animation-delay: 0.3s; }
</style>