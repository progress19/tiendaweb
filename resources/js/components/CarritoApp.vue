<template>
  <div class="min-h-screen relative overflow-hidden">
    <!-- Imagen de Fondo Rotativa con Crossfade Real -->
    <div class="absolute inset-0">
      <!-- Imagen de fondo actual -->
      <div 
        ref="fondoActual"
        class="absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out"
        :style="{ 
          backgroundImage: `url(${imagenFondoActual})`,
          opacity: mostrarImagenActual ? 1 : 0,
          zIndex: 1
        }"
      ></div>
      
      <!-- Imagen de fondo siguiente para transición -->
      <div 
        ref="fondoSiguiente"
        class="absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat transition-opacity duration-1000 ease-in-out"
        :style="{ 
          backgroundImage: `url(${imagenFondoSiguiente})`,
          opacity: mostrarImagenSiguiente ? 1 : 0,
          zIndex: 2
        }"
      ></div>
      
      <!-- Overlay con gradiente -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-black/5 to-black/20"></div>
      
      <!-- Logo EucaTigre -->
      <div class="absolute top-2 md:top-0.5 left-4 md:left-8 z-40 logo-entrance">
        <div class="flex-shrink-0">
          <img 
            src="/images/logo-euca.png" 
            alt="Eucatigre Logo" 
            class="w-auto h-12 md:h-16 object-contain filter drop-shadow-2xl"
          >
        </div>
      </div>
    </div>

    <!-- Sección de Actividades -->
    <div v-if="showActividades" class="fixed inset-0 z-30">
      <div class="absolute inset-0 bg-black/70"></div>
      
      <!-- Navbar Desktop -->
      <div class="hidden md:block fixed top-0 left-0 right-0 z-50 bg-black/30 border-b border-white/10 backdrop-blur-sm">
        <div class="w-full px-8 py-4">
          <div class="flex items-center justify-between">
            <div class="flex-1 flex justify-center">
              <div class="flex gap-3">
                <button 
                  @click="cambiarFiltro('todas')"
                  :class="filtroActividad === 'todas' ? 'bg-adventure-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  {{ t('nav.all_packages') }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contenido principal -->
      <div class="relative z-10 h-full overflow-y-auto scrollbar-hide">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-20 md:pt-24 pb-24">

          <!-- Loading -->
          <div v-if="loading" class="flex justify-center items-center h-full">
            <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-adventure-500"></div>
          </div>

          <!-- Grid de Actividades -->
          <div v-else-if="actividadesFiltradas?.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
            <div 
              v-for="(actividad, index) in actividadesFiltradas" 
              :key="actividad.id"
              class="activity-panel bg-white rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl animate-slide-in-up flex flex-col min-h-[480px] max-w-full"
              :style="{ animationDelay: `${index * 0.1}s` }"
            >
              <!-- Imagen -->
              <div class="relative h-64 overflow-hidden flex-shrink-0">
                <img 
                  :src="getImagenActividad(actividad.imagen)"
                  :alt="actividad.nombre"
                  class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                  @error="(e) => e.target.src = '/images/actividades/placeholder.svg'"
                >
                <div class="absolute top-3 right-3">
                  <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium flex items-center space-x-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span>{{ actividad.entradas_incluidas }} {{ tc('activities.entries_included', actividad.entradas_incluidas) }}</span>
                  </span>
                </div>
              </div>

              <!-- Contenido -->
              <div class="p-4 md:p-6 flex flex-col flex-grow">
                <h3 class="text-base md:text-lg font-bold text-gray-800 mb-2 font-poppins line-clamp-1 truncate">{{ actividad.nombre }}</h3>
                
                <!-- Información de entradas incluidas -->
                <p class="text-gray-600 text-sm mb-3 flex items-start space-x-1">
                  <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                  </svg>
                  <span>{{ actividad.entradas_incluidas }} {{ tc('activities.entries_included', actividad.entradas_incluidas) }}</span>
                </p>

                <!-- Información adicional: Dificultad y Altura -->
                <div class="space-y-2 mb-4 flex-grow">
                  <!-- Dificultad -->
                  <div v-if="actividad.dificultad" class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span class="text-xs font-medium px-2 py-1 rounded-full"
                          :class="{
                            'bg-green-100 text-green-700': actividad.dificultad === 'facil',
                            'bg-yellow-100 text-yellow-700': actividad.dificultad === 'moderada',
                            'bg-orange-100 text-orange-700': actividad.dificultad === 'dificil',
                            'bg-red-100 text-red-700': actividad.dificultad === 'extrema'
                          }">
                      {{ getDificultadTexto(actividad.dificultad) }}
                    </span>
                  </div>

                  <!-- Altura -->
                  <div v-if="actividad.altura_minima || actividad.altura_maxima" class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16l-3-3m0 0l3-3m-3 3h18M17 4v16l3-3m0 0l-3-3m3 3H5"/>
                    </svg>
                    <span class="text-xs text-gray-600">
                      {{ t('activities.height') }} {{ formatearRangoAltura(actividad.altura_minima, actividad.altura_maxima) }}
                    </span>
                  </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mt-auto gap-3">
                  <div class="text-xl md:text-2xl font-bold text-adventure-500 font-fredoka">
                    {{ formatearPrecio(actividad.precio) }}
                  </div>
                  <button 
                    @click="agregarAlCarritoConNotificacion(actividad)"
                    @mousedown="createRipple"
                    class="bg-adventure-500 hover:bg-adventure-600 text-white px-4 md:px-6 py-2 rounded-lg font-medium transition-all duration-200 hover:scale-105 btn-shimmer flex items-center space-x-2 w-full sm:w-auto justify-center text-sm md:text-base"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9m-9 0V19a2 2 0 002 2h7a2 2 0 002-2v-.5"/>
                    </svg>
                    <span>{{ t('cart.add_to_cart') }}</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Mensaje si no hay actividades -->
          <div v-else class="text-white text-center">
            <div class="text-2xl mb-4">{{ t('activities.no_activities') }}</div>
            <div class="text-sm">{{ t('activities.check_api') }}</div>
          </div>

          <!-- Footer dentro del contenedor con scroll -->
          <div class="mt-16 bg-gray-900 text-white rounded-xl">
            <div class="max-w-6xl mx-auto px-4 py-8">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Información de Contacto -->
                <div class="space-y-4">
                  <h3 class="text-xl font-bold text-adventure-400 mb-4">{{ t('footer.contact') }}</h3>
                  
                  <!-- Dirección -->
                  <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-adventure-400 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                      <p class="font-semibold">{{ t('footer.address') }}</p>
                      <a href="https://www.google.com/maps?ll=-34.383826,-58.684164&z=16&t=m&hl=es&gl=AR&mapclient=embed&cid=5992660494319671729" target="_blank" class="text-blue-400 hover:text-blue-300 transition-colors">
                        Tigre, Buenos Aires - Argentina
                      </a>
                    </div>
                  </div>

                  <!-- WhatsApp -->
                  <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-adventure-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.109"/>
                    </svg>
                    <div>
                      <p class="font-semibold">{{ t('footer.whatsapp') }}</p>
                      <a href="https://wa.me/5491159876543" target="_blank" class="text-green-400 hover:text-green-300 transition-colors">
                        +54 9 11 5987-6543
                      </a>
                    </div>
                  </div>

                  <!-- Email -->
                  <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-adventure-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <div>
                      <p class="font-semibold">{{ t('footer.email') }}</p>
                      <a href="mailto:info@eucatigre.com" class="text-blue-400 hover:text-blue-300 transition-colors">
                        info@eucatigre.com
                      </a>
                    </div>
                  </div>
                </div>

                <!-- Redes Sociales -->
                <div class="space-y-4">
                  <h3 class="text-xl font-bold text-adventure-400 mb-4">{{ t('footer.follow_us') }}</h3>
                  
                  <!-- Facebook -->
                  <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <a href="https://www.facebook.com/eucatigre" target="_blank" class="text-blue-400 hover:text-blue-300 transition-colors">
                      {{ t('footer.facebook') }}
                    </a>
                  </div>

                  <!-- Instagram -->
                  <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-pink-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <a href="https://www.instagram.com/explore/locations/225498024/parque-aereo-euca-tigre/" target="_blank" class="text-pink-400 hover:text-pink-300 transition-colors">
                      {{ t('footer.instagram') }}
                    </a>
                  </div>
                </div>

                <!-- Información Adicional -->
                <div class="space-y-4">
                  <h3 class="text-xl font-bold text-adventure-400 mb-4">{{ t('footer.company_name') }}</h3>
                  <p class="text-gray-300 text-sm leading-relaxed">
                    {{ t('footer.company_description') }}
                  </p>
                  
                  <!-- Horarios -->
                  <div class="space-y-2">
                    <p class="font-semibold text-sm">{{ t('footer.business_hours') }}</p>
                    <p class="text-gray-300 text-sm">{{ t('footer.schedule') }}</p>
                  </div>
                </div>
              </div>

              <!-- Separador -->
              <div class="border-t border-gray-800 mt-8 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                  <!-- Copyright -->
                  <div class="text-center md:text-left">
                    <p class="text-gray-400 text-sm">
                      {{ t('footer.copyright', { year: new Date().getFullYear() }) }}
                    </p>
                  </div>

                  <!-- Marca Personal -->
                  <div class="text-center md:text-right">
                    <p class="text-gray-400 text-xs">
                      <a href="https://mauriciolavilla.net" target="_blank" class="text-blue-400 hover:text-blue-300 transition-colors font-medium">
                        mauriciolavilla.net
                      </a>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>

    <!-- Carrito Panel -->
    <transition name="cart-overlay" appear>
      <div v-if="showCarrito" class="fixed inset-0 z-[70] overflow-hidden" @click.self="toggleCarrito">
        <div class="absolute inset-0 bg-black/60 transition-opacity duration-300"></div>
        
        <transition name="cart-slide" appear>
          <div v-if="showCarrito" class="cart-panel absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-xl overflow-hidden">
        <div class="flex flex-col h-full">
          <!-- Header -->
          <div class="bg-adventure-500 p-6 text-white">
            <div class="flex items-center justify-between">
              <h2 class="text-2xl font-bold font-poppins">{{ t('cart.title') }}</h2>
              <button @click="toggleCarrito" class="text-white hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Items -->
          <div class="flex-1 overflow-y-auto p-6">
            <div v-if="carritoItems.length === 0" class="text-center py-8">
              <div class="text-gray-400 text-lg">{{ t('cart.empty') }}</div>
            </div>
            
            <div v-else class="space-y-4">
              <div 
                v-for="item in carritoItems" 
                :key="item.id"
                class="cart-item flex items-center space-x-4 p-4 bg-gray-50 rounded-lg"
              >
                <img 
                  :src="getImagenActividad(item.imagen)"
                  :alt="item.nombre"
                  class="w-16 h-16 object-cover rounded-lg"
                >
                <div class="flex-1">
                  <h4 class="font-semibold text-gray-800">{{ item.nombre }}</h4>
                  <p class="text-sm text-gray-600">{{ formatearPrecio(item.precio_unitario) }}</p>
                  <div class="flex items-center space-x-2 mt-2">
                    <button 
                      @click="quitarDelCarrito(item.id)"
                      class="w-8 h-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200 flex items-center justify-center"
                    >
                      -
                    </button>
                    <span class="w-8 text-center font-medium">{{ item.cantidad }}</span>
                    <button 
                      @click="agregarAlCarrito(item)"
                      class="w-8 h-8 rounded-full bg-green-100 text-green-600 hover:bg-green-200 flex items-center justify-center"
                    >
                      +
                    </button>
                  </div>
                </div>
                <button 
                  @click="eliminarDelCarrito(item.id)"
                  class="text-red-500 hover:text-red-700"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div v-if="carritoItems.length > 0" class="border-t border-gray-200 p-6 bg-gray-50">
            <!-- Mostrar descuento si está aplicado -->
            <div v-if="descuentoAplicado" class="space-y-2 mb-4">
              <div class="flex justify-between items-center text-sm">
                <span class="text-gray-600">Subtotal:</span>
                <span class="font-medium">{{ formatearPrecio(calcularTotal()) }}</span>
              </div>
              <div class="flex justify-between items-center text-sm text-green-600">
                <span>{{ t('cart.discount') }} ({{ descuentoAplicado.porcentaje }}%):</span>
                <span class="font-medium">-{{ formatearPrecio(calcularDescuento()) }}</span>
              </div>
            </div>
            
            <div class="flex justify-between items-center mb-4">
              <span class="text-lg font-semibold text-gray-800">{{ t('cart.total') }}</span>
              <span class="text-2xl font-bold text-adventure-500 font-poppins">
                {{ formatearPrecio(descuentoAplicado ? calcularTotalConDescuento() : calcularTotal()) }}
              </span>
            </div>
            
            <div class="space-y-3">
              <button 
                @click="procederAlCheckout"
                class="w-full bg-adventure-500 hover:bg-adventure-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors btn-shimmer"
              >
                {{ t('cart.proceed_to_checkout') }}
              </button>
              <button 
                @click="vaciarCarrito"
                class="w-full bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-6 rounded-lg font-medium transition-colors"
              >
                {{ t('cart.clear_cart') }}
              </button>
            </div>
          </div>
        </div>
          </div>
        </transition>
      </div>
    </transition>

    <!-- Modal Checkout -->
    <div v-if="showCheckout" class="fixed inset-0 z-[80] overflow-hidden">
      <div class="absolute inset-0 bg-black/70 transition-opacity duration-300"></div>
      
      <div class="relative h-full flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
          <!-- Header -->
          <div class="bg-adventure-500 p-6 text-white">
            <div class="flex items-center justify-between">
              <h2 class="text-2xl font-bold font-poppins">{{ t('checkout.title') }}</h2>
              <button @click="cancelarCheckout" class="text-white hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Contenido scrolleable -->
          <div class="flex-1 overflow-y-auto">
            <div class="p-6 space-y-6">
              
              <!-- Resumen del carrito -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-800 mb-3">{{ t('checkout.summary') }}</h3>
                <div class="space-y-2">
                  <div v-for="item in carritoItems" :key="item.id" class="flex justify-between items-center text-sm">
                    <span>{{ item.nombre }} (x{{ item.cantidad }})</span>
                    <span class="font-medium">{{ formatearPrecio(item.precio_unitario * item.cantidad) }}</span>
                  </div>
                  
                  <!-- Código de descuento -->
                  <div class="border-t pt-3 space-y-3">
                    <div class="flex gap-2">
                      <input
                        v-model="codigoDescuento"
                        type="text"
                        :placeholder="t('checkout.discount_code')"
                        class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                      >
                      <button
                        @click="aplicarDescuento"
                        :disabled="!codigoDescuento.trim()"
                        class="px-4 py-2 text-sm bg-adventure-500 hover:bg-adventure-600 text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                      >
                        {{ t('checkout.apply') }}
                      </button>
                    </div>
                    
                    <!-- Mensaje del descuento aplicado -->
                    <div v-if="descuentoAplicado" class="flex items-center justify-between text-sm text-green-600 bg-green-50 p-2 rounded">
                      <span class="flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Descuento aplicado: {{ descuentoAplicado.codigo }}</span>
                      </span>
                      <button @click="removerDescuento" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                  
                  <!-- Totales -->
                  <div class="border-t pt-2 space-y-1">
                    <div class="flex justify-between items-center text-sm">
                      <span>{{ t('cart.subtotal') }}</span>
                      <span class="font-medium">{{ formatearPrecio(calcularTotal()) }}</span>
                    </div>
                    <div v-if="descuentoAplicado" class="flex justify-between items-center text-sm text-green-600">
                      <span>{{ t('cart.discount') }} ({{ descuentoAplicado.porcentaje }}%):</span>
                      <span class="font-medium">-{{ formatearPrecio(calcularDescuento()) }}</span>
                    </div>
                    <div class="flex justify-between items-center font-bold text-lg border-t pt-1">
                      <span>Total:</span>
                      <span class="text-adventure-500">{{ formatearPrecio(calcularTotalConDescuento()) }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Formulario -->
              <div class="space-y-6">
                
                <!-- Datos del cliente -->
                <div class="space-y-4">
                  <h3 class="text-lg font-semibold text-gray-800">{{ t('checkout.customer_data') }}</h3>
                  
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.full_name') }}</label>
                      <input
                        v-model="checkoutForm.cliente.nombre"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                        :class="{ 'border-red-500': checkoutErrors.nombre }"
                        :placeholder="t('checkout.full_name_placeholder')"
                      >
                      <p v-if="checkoutErrors.nombre" class="text-red-500 text-xs mt-1">{{ checkoutErrors.nombre }}</p>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.email') }}</label>
                      <input
                        v-model="checkoutForm.cliente.email"
                        type="email"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                        :class="{ 'border-red-500': checkoutErrors.email }"
                        :placeholder="t('checkout.email_placeholder')"
                      >
                      <p v-if="checkoutErrors.email" class="text-red-500 text-xs mt-1">{{ checkoutErrors.email }}</p>
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.phone') }}</label>
                    <input
                      v-model="checkoutForm.cliente.telefono"
                      type="tel"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                      :class="{ 'border-red-500': checkoutErrors.telefono }"
                      :placeholder="t('checkout.phone_placeholder')"
                    >
                    <p v-if="checkoutErrors.telefono" class="text-red-500 text-xs mt-1">{{ checkoutErrors.telefono }}</p>
                  </div>
                </div>

                <!-- Detalles de la actividad -->
                <div class="space-y-4">
                  <h3 class="text-lg font-semibold text-gray-800">{{ t('checkout.activity_details') }}</h3>
                  
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.date') }}</label>
                      <input
                        v-model="checkoutForm.fecha_actividad"
                        type="date"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                        :class="{ 'border-red-500': checkoutErrors.fecha_actividad }"
                        :min="new Date().toISOString().split('T')[0]"
                      >
                      <p v-if="checkoutErrors.fecha_actividad" class="text-red-500 text-xs mt-1">{{ checkoutErrors.fecha_actividad }}</p>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.start_time') }}</label>
                      <input
                        v-model="checkoutForm.hora_inicio"
                        type="time"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                        :class="{ 'border-red-500': checkoutErrors.hora_inicio }"
                      >
                      <p v-if="checkoutErrors.hora_inicio" class="text-red-500 text-xs mt-1">{{ checkoutErrors.hora_inicio }}</p>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.end_time') }}</label>
                      <input
                        v-model="checkoutForm.hora_fin"
                        type="time"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                        :class="{ 'border-red-500': checkoutErrors.hora_fin }"
                      >
                      <p v-if="checkoutErrors.hora_fin" class="text-red-500 text-xs mt-1">{{ checkoutErrors.hora_fin }}</p>
                    </div>
                  </div>
                </div>

                <!-- Método de pago -->
                <div class="space-y-4">
                  <h3 class="text-lg font-semibold text-gray-800">{{ t('checkout.payment_method') }}</h3>
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div
                      v-for="metodo in metodosPago"
                      :key="metodo.id"
                      class="relative"
                    >
                      <input
                        v-model="checkoutForm.metodo_pago"
                        :value="metodo.id"
                        type="radio"
                        :id="metodo.id"
                        class="sr-only"
                      >
                      <label
                        :for="metodo.id"
                        class="flex items-center space-x-3 p-3 border-2 rounded-lg cursor-pointer transition-colors"
                        :class="checkoutForm.metodo_pago === metodo.id ? 'border-adventure-500 bg-adventure-50' : 'border-gray-200 hover:border-gray-300'"
                      >
                        <span class="text-2xl">{{ metodo.icon }}</span>
                        <span class="font-medium text-sm">{{ metodo.nombre }}</span>
                      </label>
                    </div>
                  </div>
                </div>

                <!-- Observaciones -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">{{ t('checkout.observations') }}</label>
                  <textarea
                    v-model="checkoutForm.observaciones"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-adventure-500 focus:border-transparent"
                    :placeholder="t('checkout.additional_comments')"
                  ></textarea>
                </div>

              </div>
            </div>
          </div>

          <!-- Footer con botones -->
          <div class="border-t border-gray-200 p-6 bg-gray-50 flex-shrink-0">
            <div class="flex flex-col md:flex-row gap-3">
              <button
                @click="cancelarCheckout"
                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-3 px-6 rounded-lg font-medium transition-colors"
              >
                {{ t('checkout.cancel') }}
              </button>
              <button
                @click="finalizarReservaConNotificacion"
                :disabled="procesandoCheckout"
                class="flex-1 bg-adventure-500 hover:bg-adventure-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="procesandoCheckout">{{ t('checkout.processing') }}</span>
                <span v-else>{{ t('checkout.confirm_reservation') }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Botones flotantes -->
    <div class="fixed top-3 right-4 md:right-8 z-[60] flex items-center space-x-3">
      <!-- Selector de idioma -->
      <LanguageSelector />
      <button 
        v-if="!loading && actividades.length > 0"
        @click="toggleInfoModal"
        class="info-btn text-white p-3 rounded-full bg-blue-500 hover:bg-blue-600 shadow-lg animate-float"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </button>
      
      <button 
        v-if="carritoItems.length > 0"
        @click="toggleCarrito"
        class="cart-btn text-white p-3 rounded-full bg-adventure-500 hover:bg-adventure-600 shadow-lg animate-float relative transition-all duration-300"
        :class="{ 'animate-bounce-custom': cartAnimating }"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9m-9 0V19a2 2 0 002 2h7a2 2 0 002-2v-.5"/>
        </svg>
        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center transition-all duration-300"
              :class="{ 'animate-pulse scale-125': cartAnimating }">
          {{ carritoItems.length }}
        </span>
      </button>
    </div>

    <!-- Notificaciones Toast -->
    <div 
      v-if="notification.show"
      :class="{
        'bg-green-500': notification.type === 'success',
        'bg-red-500': notification.type === 'error',
        'bg-blue-500': notification.type === 'info',
        'bg-yellow-500': notification.type === 'warning'
      }"
      class="fixed top-20 left-4 z-[100] text-white px-6 py-4 rounded-lg shadow-xl animate-slide-in-left flex items-center space-x-3 max-w-sm"
    >
      <div class="flex-shrink-0">
        <svg v-if="notification.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <svg v-else-if="notification.type === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <svg v-else-if="notification.type === 'info'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
        </svg>
      </div>
      <div class="flex-1">
        <p class="font-medium">{{ notification.message }}</p>
      </div>
      <button @click="hideNotification" class="flex-shrink-0 ml-2 hover:bg-white/20 rounded-full p-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Modal de Información -->
    <transition name="info-overlay" appear>
      <div 
        v-if="showInfoModal"
        class="fixed inset-0 z-[90] overflow-hidden"
        @click.self="showInfoModal = false"
      >
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/60  transition-opacity duration-300"></div>
        
        <!-- Panel del modal -->
        <transition name="info-scale" appear>
          <div v-if="showInfoModal" class="absolute inset-4 md:inset-8 lg:left-1/4 lg:right-1/4 xl:left-1/3 xl:right-1/3 bg-white rounded-2xl shadow-2xl transform transition-transform duration-300 ease-in-out info-modal overflow-y-auto flex flex-col">
        <!-- Header del modal -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-t-2xl">
          <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-white poppins flex items-center gap-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              {{ t('info_modal.title') }}
            </h2>
            <button 
              @click="showInfoModal = false"
              class="text-white hover:text-gray-200 p-2 rounded-full hover:bg-white/20 transition-colors"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Contenido del modal -->
        <div class="p-6 md:p-8 flex-1">
          <div v-if="textoCheckout" class="prose prose-gray max-w-none text-gray-700 poppins text-base leading-relaxed">
            <div v-html="textoCheckout"></div>
          </div>
          <div v-else class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-500 text-lg poppins">{{ t('info_modal.no_info') }}</p>
            <p class="text-gray-400 text-sm mt-2">{{ t('info_modal.loading_soon') }}</p>
          </div>
        </div>
        
        <!-- Footer del modal -->
        <div class="bg-gray-50 p-6 rounded-b-2xl border-t border-gray-200">
          <button 
            @click="showInfoModal = false"
            class="w-full md:w-auto md:ml-auto bg-blue-500 hover:bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ t('info_modal.understood') }}
          </button>
        </div>
          </div>
        </transition>
      </div>
    </transition>
  </div>
</template>

<script setup>
// Importar CSS externo
import '../../css/carrito-app-minimal.css'

// Importar composables
import { useActividades } from '../composables/useActividades'
import { useCarrito } from '../composables/useCarrito'
import { useCheckout } from '../composables/useCheckout'
import { useUI } from '../composables/useUI'
import { useLocalization } from '../composables/useLocalization'

// Importar componentes
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'
import LanguageSelector from './LanguageSelector.vue'

// Usar composable de localización
const { t, tc, initLocalization, currentLocale } = useLocalization()

// Usar composables
const {
  actividades,
  actividadesFiltradas,
  filtroActividad,
  dificultades,
  loading,
  showActividades,
  cambiarFiltro,
  inicializarActividades,
  formatearPrecio,
  getDificultadColor,
  getDificultadIcon,
  getImagenActividad
} = useActividades()

const {
  carritoItems,
  showCarrito,
  calcularTotal,
  agregarAlCarrito,
  quitarDelCarrito,
  eliminarDelCarrito,
  vaciarCarrito,
  toggleCarrito,
  cargarCarritoDesdeStorage
} = useCarrito()

const {
  showCheckout,
  procesandoCheckout,
  checkoutErrors,
  checkoutForm,
  metodosPago,
  procederAlCheckout,
  cancelarCheckout,
  finalizarReserva,
  formatearFecha,
  formatearHora
} = useCheckout()

const {
  showInfoModal,
  notification,
  imagenFondoActual,
  toggleInfoModal,
  createRipple,
  capitalizeFirst,
  showNotification,
  hideNotification,
  registrarCallbackCambioImagen,
  initializeUI,
  cleanupUI
} = useUI()

// Estado local para animaciones
const cartAnimating = ref(false)

// Estados para transición de fondo
const imagenFondoSiguiente = ref('')
const mostrarImagenActual = ref(true)
const mostrarImagenSiguiente = ref(false)

// Estados para códigos de descuento
const codigoDescuento = ref('')
const descuentoAplicado = ref(null)

// Texto de información del checkout
const textoCheckout = ref('')

// Códigos de descuento hardcodeados para demostración
const codigosDescuentoDemo = {
  'AVENTURA20': { codigo: 'AVENTURA20', porcentaje: 20, descripcion: 'Descuento del 20%' },
  'TIGRE15': { codigo: 'TIGRE15', porcentaje: 15, descripcion: 'Descuento del 15%' },
  'PROMO10': { codigo: 'PROMO10', porcentaje: 10, descripcion: 'Descuento del 10%' },
  'VERANO25': { codigo: 'VERANO25', porcentaje: 25, descripcion: 'Descuento del 25%' }
}

// Método para cambio de imagen con crossfade
const cambiarImagenFondo = (nuevaImagen) => {
  if (nuevaImagen === imagenFondoActual.value) return
  
  // Configurar la nueva imagen en el elemento siguiente
  imagenFondoSiguiente.value = nuevaImagen
  
  // Mostrar la imagen siguiente con fade in
  mostrarImagenSiguiente.value = true
  
  // Después de 1 segundo, hacer el swap
  setTimeout(() => {
    // Intercambiar las imágenes
    imagenFondoActual.value = imagenFondoSiguiente.value
    imagenFondoSiguiente.value = ''
    
    // Resetear opacidades
    mostrarImagenActual.value = true
    mostrarImagenSiguiente.value = false
  }, 1000)
}

// Método para agregar al carrito con notificación
const agregarAlCarritoConNotificacion = async (actividad) => {
  await agregarAlCarrito(actividad)
  
  // Mostrar notificación
  showNotification(t('notifications.added_to_cart', { activity: actividad.nombre }), 'success', 3000)
  
  // Animar el carrito
  cartAnimating.value = true
  setTimeout(() => {
    cartAnimating.value = false
  }, 1000)
}

// Funciones para manejo de descuentos
const aplicarDescuento = () => {
  const codigo = codigoDescuento.value.trim().toUpperCase()
  
  if (codigosDescuentoDemo[codigo]) {
    descuentoAplicado.value = codigosDescuentoDemo[codigo]
    codigoDescuento.value = ''
    showNotification(t('notifications.discount_applied', { code: codigo, percent: descuentoAplicado.value.porcentaje }), 'success', 3000)
  } else {
    // Para la demostración, aplicamos un descuento genérico del 10% para cualquier código
    descuentoAplicado.value = { codigo: codigo, porcentaje: 10, descripcion: 'Descuento demo del 10%' }
    codigoDescuento.value = ''
    showNotification(t('notifications.discount_applied', { code: codigo, percent: 10 }), 'success', 3000)
  }
}

const removerDescuento = () => {
  const codigoRemovido = descuentoAplicado.value.codigo
  descuentoAplicado.value = null
  showNotification(t('notifications.discount_removed', { code: codigoRemovido }), 'info', 2000)
}

const calcularDescuento = () => {
  if (!descuentoAplicado.value) return 0
  const subtotal = calcularTotal()
  return (subtotal * descuentoAplicado.value.porcentaje) / 100
}

const calcularTotalConDescuento = () => {
  const subtotal = calcularTotal()
  const descuento = calcularDescuento()
  return subtotal - descuento
}

// Funciones auxiliares para mostrar información de actividades
const getDificultadTexto = (dificultad) => {
  const mapping = {
    'facil': 'difficulty.easy',
    'moderada': 'difficulty.moderate',
    'dificil': 'difficulty.difficult',
    'extrema': 'difficulty.extreme'
  }
  return t(mapping[dificultad] || 'difficulty.not_specified')
}

const formatearRangoAltura = (alturaMinima, alturaMaxima) => {
  if (!alturaMinima && !alturaMaxima) {
    return null
  }

  if (alturaMinima && alturaMaxima) {
    return t('activities.height_range', { min: alturaMinima, max: alturaMaxima })
  }

  if (alturaMinima) {
    return t('activities.min_height', { height: alturaMinima })
  }

  return t('activities.max_height', { height: alturaMaxima })
}

// Método mejorado para finalizar reserva con notificaciones
const finalizarReservaConNotificacion = async () => {
  const resultado = await finalizarReserva(carritoItems, calcularTotalConDescuento)
  
  if (resultado.success) {
    // Mostrar notificación de éxito
    showNotification(t('notifications.reservation_success'), 'success', 5000)
    
    // Limpiar descuento
    descuentoAplicado.value = null
    codigoDescuento.value = ''
    
    // Vaciar carrito
    vaciarCarrito()
    
    // Cerrar carrito
    toggleCarrito()
  } else {
    // Mostrar notificación de error
    showNotification(resultado.message || t('notifications.reservation_error'), 'error', 5000)
  }
}

// Cargar configuración
const cargarConfiguracion = async () => {
  try {
    const configResponse = await axios.get('/api/config/texto-checkout')
    textoCheckout.value = configResponse.data.textoCheckout || ''
  } catch (error) {
    console.error('Error cargando configuración:', error)
  }
}

// Escuchar cambios de idioma
const handleLanguageChange = (event) => {
  // No mostrar notificación de cambio de idioma por solicitud del usuario
}

// Inicializar componente
onMounted(async () => {
  // Inicializar localización primero
  await initLocalization()
  
  // Registrar callback para transición de imagen personalizada
  registrarCallbackCambioImagen(cambiarImagenFondo)
  
  // Escuchar cambios de idioma
  window.addEventListener('language-changed', handleLanguageChange)
  
  initializeUI()
  cargarCarritoDesdeStorage()
  await Promise.all([
    inicializarActividades(),
    cargarConfiguracion()
  ])
})

// Cleanup
onUnmounted(() => {
  cleanupUI()
  window.removeEventListener('language-changed', handleLanguageChange)
})
</script>

<style>
/* Todos los estilos están en /resources/css/carrito-app-minimal.css */
</style>