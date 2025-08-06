<template>
  <div class="min-h-screen relative overflow-hidden">
    <!-- Imagen de Fondo Rotativa -->
    <div class="absolute inset-0">
      <!-- Imagen de fondo -->
      <div 
        class="w-full h-full bg-cover bg-center bg-no-repeat transition-all duration-1000"
        :style="{ backgroundImage: `url(${imagenFondoActual})` }"
      ></div>
      
      <!-- Overlay con gradiente para mejor legibilidad -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-black/5 to-black/20"></div>
      
      <!-- Logo EucaTigre en la parte superior izquierda -->
      <div class="absolute top-4 left-4 md:top-4 md:left-8 z-40 logo-entrance">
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
    <div 
      v-if="showActividades" 
      class="fixed inset-0 z-30 overflow-hidden"
    >
      <!-- Fondo simplificado sin blur -->
      <div class="absolute inset-0 bg-black/70"></div>
      
      <!-- Navbar Desktop -->
      <div class="hidden md:block fixed top-0 left-0 right-0 z-50 bg-black/30 border-b border-white/10">
        <div class="w-full px-8 py-4">
          <div class="flex items-center justify-between">
            <!-- Filtros Center -->
            <div class="flex-1 flex justify-center">
              <div class="flex gap-3">
                <button 
                  @click="cambiarFiltro('todas')"
                  :class="filtroActividad === 'todas' ? 'bg-orange-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  Todas
                </button>
                <button 
                  @click="cambiarFiltro('facil')"
                  :class="filtroActividad === 'facil' ? 'bg-orange-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  Fácil
                </button>
                <button 
                  @click="cambiarFiltro('moderada')"
                  :class="filtroActividad === 'moderada' ? 'bg-orange-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  Moderada
                </button>
                <button 
                  @click="cambiarFiltro('dificil')"
                  :class="filtroActividad === 'dificil' ? 'bg-orange-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  Difícil
                </button>
                <button 
                  @click="cambiarFiltro('extrema')"
                  :class="filtroActividad === 'extrema' ? 'bg-orange-600 text-white' : 'bg-white/20 text-white hover:bg-white/30'"
                  class="px-5 py-2 rounded-full font-medium transition-colors border border-white/30 text-sm"
                >
                  Extrema
                </button>
              </div>
            </div>
            
            <!-- Buttons Right -->
            <div class="flex items-center space-x-3">
            </div>
          </div>
        </div>
      </div>

      <!-- Navbar Mobile -->
      <div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-black/30 border-b border-white/10">
        <div class="w-full px-4 py-4">
          <div class="h-8"></div>
        </div>
      </div>

      <!-- Filtro Mobile -->
      <div class="md:hidden fixed top-16 left-0 right-0 z-40">
        <div class="bg-black/15 border-b border-white/10 px-4 py-2">
          <div class="relative">
            <button 
              @click="showMobileFilterDropdown = !showMobileFilterDropdown"
              class="w-full bg-white/15 border border-white/20 text-white rounded-md px-3 py-2 flex items-center justify-between text-sm font-medium hover:bg-white/25 transition-colors"
            >
              <span class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"/>
                </svg>
                <span class="truncate">{{ filtroActividad === 'todas' ? 'Todas' : filtroActividad.charAt(0).toUpperCase() + filtroActividad.slice(1) }}</span>
              </span>
              <svg 
                class="w-4 h-4 transition-transform duration-200 flex-shrink-0"
                :class="{ 'rotate-180': showMobileFilterDropdown }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            
            <!-- Dropdown Mobile -->
            <div 
              v-if="showMobileFilterDropdown"
              class="absolute top-full left-0 right-0 mt-1 bg-black/80 border border-white/20 rounded-md shadow-lg overflow-hidden z-50"
            >
              <button 
                @click="cambiarFiltro('todas')"
                :class="filtroActividad === 'todas' ? 'bg-orange-600 text-white' : 'text-white hover:bg-white/10'"
                class="w-full px-3 py-2 text-left text-sm font-medium transition-colors"
              >
                Todas
              </button>
              <button 
                @click="cambiarFiltro('facil')"
                :class="filtroActividad === 'facil' ? 'bg-orange-600 text-white' : 'text-white hover:bg-white/10'"
                class="w-full px-3 py-2 text-left text-sm font-medium transition-colors"
              >
                Fácil
              </button>
              <button 
                @click="cambiarFiltro('moderada')"
                :class="filtroActividad === 'moderada' ? 'bg-orange-600 text-white' : 'text-white hover:bg-white/10'"
                class="w-full px-3 py-2 text-left text-sm font-medium transition-colors"
              >
                Moderada
              </button>
              <button 
                @click="cambiarFiltro('dificil')"
                :class="filtroActividad === 'dificil' ? 'bg-orange-600 text-white' : 'text-white hover:bg-white/10'"
                class="w-full px-3 py-2 text-left text-sm font-medium transition-colors"
              >
                Difícil
              </button>
              <button 
                @click="cambiarFiltro('extrema')"
                :class="filtroActividad === 'extrema' ? 'bg-orange-600 text-white' : 'text-white hover:bg-white/10'"
                class="w-full px-3 py-2 text-left text-sm font-medium transition-colors"
              >
                Extrema
              </button>
            </div>
          </div>
        </div>
      </div>
      

      <!-- Grid de Actividades -->
      <div class="absolute inset-0 pt-32 md:pt-24 pb-20 px-6 overflow-y-auto scrollbar-thin scrollbar-thumb-orange-500/60 scrollbar-track-white/40 transition-all duration-300">
        <div class="max-w-7xl mx-auto">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            <template v-if="loading">
              <ActivitySkeleton 
                v-for="(_, i) in skeletons" 
                :key="`skeleton-${i}`"
                :style="{ animationDelay: (i * 0.1) + 's' }"
              />
            </template>
            <template v-else>
              <div 
                v-for="(actividad, index) in actividadesFiltradas" 
                :key="actividad.idActividad"
                class="activity-panel relative flex flex-col min-h-[420px] max-h-[560px] bg-white rounded-3xl shadow-2xl transition-all duration-500 ease-out hover:scale-105 hover:shadow-3xl group"
                :style="{ animationDelay: (index * 0.1) + 's' }"
              >
                <!-- Badge de Entradas -->
                <div class="absolute top-4 left-4 z-10">
                  <span class="bg-[#3a668b] text-white px-4 py-1 rounded-full text-xs font-bold shadow">
                    {{ actividad.entradas_incluidas }} {{ actividad.entradas_incluidas === 1 ? 'entrada incluida' : 'entradas incluidas' }}
                  </span>
                </div>
                <!-- Imagen Principal -->
                <div class="relative h-56 overflow-hidden flex-shrink-0 rounded-t-3xl bg-gray-100">
                  <!-- Skeleton loading placeholder -->
                  <div 
                    v-if="!imageLoaded[actividad.id]" 
                    class="absolute inset-0 bg-gradient-to-br from-slate-100 via-slate-200 to-slate-100 overflow-hidden"
                  >
                    <!-- Shimmer overlay principal -->
                    <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/60 to-transparent animate-shimmer-sweep"></div>
                    
                    <!-- Patrón de ondas sutiles -->
                    <div class="absolute inset-0 opacity-30">
                      <div class="absolute top-1/4 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
                      <div class="absolute top-2/4 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
                      <div class="absolute top-3/4 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent"></div>
                    </div>
                    
                    <!-- Icono central minimalista -->
                    <div class="absolute inset-0 flex items-center justify-center">
                      <div class="w-16 h-16 rounded-full bg-white/90 flex items-center justify-center shadow-lg">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Imagen real -->
                  <img 
                    :src="getImagenPrincipal(actividad)" 
                    :alt="actividad.nombre"
                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                    :class="{ 'opacity-0': !imageLoaded[actividad.id] }"
                    @error="handleImageError"
                    @load="onImageLoad(actividad.id)"
                    loading="lazy"
                  >
                  
                  <!-- Overlay (solo cuando imagen está cargada) -->
                  <template v-if="imageLoaded[actividad.id]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                  </template>
                </div>
                <!-- Contenido del Panel -->
                <div class="p-5 flex flex-col flex-grow">
                  <!-- Título -->
                  <h3 class="mb-2 text-sm md:text-lg font-semibold text-gray-800 poppins">
                    {{ actividad.nombre }}
                  </h3>
                  <!-- Descripción -->
                  <div class="flex-grow mb-3">
                    <p class="text-sm text-gray-800 poppins line-clamp-4 font-normal">{{ getShortDescription(actividad.descripcion) }}</p>
                  </div>
                  <!-- Información de Precios -->
                  <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-4 mb-3 flex-shrink-0 border-l-4 border-[#ff7e29] shadow-md">
                    <div class="flex justify-between items-center">
                      <span class="text-gray-700 font-medium text-sm uppercase tracking-wide">Precio del paquete:</span>
                      <span class="adventure-price font-black text-2xl bg-gradient-to-r from-[#b8460e] via-[#d97706] to-[#c2410c] bg-clip-text text-transparent drop-shadow-lg transform hover:scale-105 transition-transform duration-200">{{ formatearPrecio(actividad.precio) }}</span>
                    </div>
                    <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-200">
                      <span class="text-gray-600 font-medium text-xs">Precio por persona:</span>
                      <span class="font-semibold text-[#d97706] text-sm">{{ formatearPrecio(actividad.precio / actividad.entradas_incluidas) }}</span>
                    </div>
                  </div>
                  <!-- Botones de Acción -->
                  <div class="flex space-x-2 flex-shrink-0 mt-2">
                    <button 
                      @click="verDetalles(actividad)"
                      @mousedown="createRipple"
                      class="btn-adventure btn-shimmer flex-1 flex items-center justify-center gap-2 text-white py-2 px-4 rounded-lg font-medium poppins relative overflow-hidden"
                    >
                      <Search class="w-5 h-5" />
                      Ver Detalles
                    </button>
                    <button 
                      @click="reservarActividad(actividad)"
                      @mousedown="createRipple"
                      class="btn-secondary btn-shimmer flex items-center gap-2 text-white py-2 px-4 rounded-lg font-medium poppins relative overflow-hidden"
                    >
                      <Ticket class="w-5 h-5" />
                      Reservar
                    </button>
                  </div>
                </div>
              </div>
            </template>
          </div>
          
          <!-- Texto de Checkout -->
          <div v-if="textoCheckout && !loading" class="max-w-4xl mx-auto mt-16 mb-8">
            <div class="bg-white/98 rounded-2xl shadow-xl p-8 border border-white/30">
              <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center poppins">
                📋 Información Importante
              </h3>
              <div 
                class="prose prose-gray max-w-none text-gray-700 poppins"
                v-html="textoCheckout"
              ></div>
            </div>
          </div>
        </div>
      </div>


      <!-- Loader -->
      <div v-if="loading" class="absolute inset-0 flex items-center justify-center z-50">
        <div class="w-20 h-20 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
        <p class="text-white text-lg ml-4">Cargando aventuras épicas...</p>
      </div>
    </div>

    <!-- Panel lateral del carrito -->
    <div 
      v-if="showCarrito"
      class="fixed inset-0 z-[70] overflow-hidden"
      @click.self="showCarrito = false"
    >
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black/60 transition-opacity duration-300"></div>
      
      <!-- Panel del carrito -->
      <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl transform transition-transform duration-300 ease-in-out cart-panel flex flex-col">
        <!-- Header del carrito -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 bg-gradient-to-r from-[#ff7e29] to-[#ffab39]">
          <h3 class="text-xl font-bold text-white poppins flex items-center gap-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9m-9 0V19a2 2 0 002 2h7a2 2 0 002-2v-.5"/>
            </svg>
            Mi Carrito ({{ carritoItems.length }})
          </h3>
          <button 
            @click="showCarrito = false"
            class="text-white hover:text-gray-200 p-2 rounded-full hover:bg-white/20 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Contenido del carrito -->
        <div class="flex flex-col flex-1 min-h-0">
          <!-- Lista de items -->
          <div class="flex-1 overflow-y-auto p-6 pb-4">
            <div v-if="carritoItems.length === 0" class="text-center py-12">
              <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9m-9 0V19a2 2 0 002 2h7a2 2 0 002-2v-.5"/>
              </svg>
              <p class="text-gray-500 text-lg poppins">Tu carrito está vacío</p>
              <p class="text-gray-400 text-sm mt-2">¡Agrega algunas actividades emocionantes!</p>
            </div>

            <!-- Items del carrito -->
            <div v-else class="space-y-4">
              <div 
                v-for="item in carritoItems" 
                :key="item.id"
                class="cart-item bg-gray-50 rounded-xl p-4 border border-gray-200 hover:shadow-md transition-shadow"
              >
                <!-- Item header -->
                <div class="flex items-start justify-between mb-3">
                  <div class="flex-1">
                    <h4 class="font-semibold text-gray-800 poppins text-sm">{{ item.nombre }}</h4>
                    <p class="text-xs text-gray-500 mt-1">{{ item.entradas_incluidas }} {{ item.entradas_incluidas === 1 ? 'entrada incluida' : 'entradas incluidas' }}</p>
                  </div>
                  <button 
                    @click="eliminarDelCarrito(item.id)"
                    class="text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-50 transition-colors"
                    title="Eliminar del carrito"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>

                <!-- Controles de cantidad y precio -->
                <div class="flex items-center justify-between">
                  <!-- Controles de cantidad -->
                  <div class="flex items-center bg-white border border-gray-300 rounded-lg">
                    <button 
                      @click="actualizarCantidad(item.id, item.cantidad - 1)"
                      class="p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-l-lg transition-colors"
                      :disabled="item.cantidad <= 1"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                      </svg>
                    </button>
                    <span class="px-4 py-2 text-gray-800 font-medium min-w-[3rem] text-center">{{ item.cantidad }}</span>
                    <button 
                      @click="actualizarCantidad(item.id, item.cantidad + 1)"
                      class="p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-r-lg transition-colors"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                      </svg>
                    </button>
                  </div>

                  <!-- Precio del item -->
                  <div class="text-right">
                    <p 
                      class="text-lg font-bold text-[#ff7e29] poppins transition-all duration-300"
                      :class="{
                        'price-increase': animatingPrices[item.id] === 'increase',
                        'price-decrease': animatingPrices[item.id] === 'decrease',
                        'price-new': animatingPrices[item.id] === 'new',
                        'price-change': animatingPrices[item.id] === 'change'
                      }"
                    >
                      {{ formatearPrecio(item.precio * item.cantidad) }}
                    </p>
                    <p v-if="item.cantidad > 1" class="text-xs text-gray-500">{{ formatearPrecio(item.precio) }} c/u</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer con total y checkout -->
          <div v-if="carritoItems.length > 0" class="border-t border-gray-200 p-4 pb-6 bg-gray-50 flex-shrink-0">
            <!-- Total -->
            <div class="flex justify-between items-center mb-4">
              <span class="text-lg font-semibold text-gray-800 poppins">Total:</span>
              <span 
                class="text-2xl font-bold text-[#ff7e29] poppins transition-all duration-400"
                :class="{
                  'total-pulse': animatingPrices['total'] === 'pulse'
                }"
              >
                {{ formatearPrecio(calcularTotal()) }}
              </span>
            </div>

            <!-- Botones de acción -->
            <div class="space-y-3">
              <button 
                @click="procederAlCheckout"
                class="w-full btn-adventure btn-shimmer text-white py-3 px-6 rounded-lg font-semibold relative overflow-hidden"
                @mousedown="createRipple"
              >
                Proceder al Checkout
              </button>
              <button 
                @click="vaciarCarrito"
                class="w-full bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-6 rounded-lg font-medium transition-colors"
              >
                Vaciar Carrito
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Formulario de Checkout -->
    <div 
      v-if="showCheckout"
      class="fixed inset-0 z-[80] overflow-hidden"
      @click.self="cancelarCheckout"
    >
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black/60  transition-opacity duration-300"></div>
      
      <!-- Panel de checkout -->
      <div class="absolute inset-4 bg-white rounded-2xl shadow-2xl transform transition-transform duration-300 ease-in-out checkout-panel overflow-y-auto">
        <!-- Header del checkout -->
        <div class="sticky top-0 bg-gradient-to-r from-[#3a668b] to-[#2d4e6b] p-6 rounded-t-2xl">
          <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-white poppins flex items-center gap-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Completar Reserva
            </h2>
            <button 
              @click="cancelarCheckout"
              class="text-white hover:text-gray-200 p-2 rounded-full hover:bg-white/20 transition-colors"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Contenido del checkout -->
        <div class="p-6 space-y-8">
          <!-- Resumen de actividades -->
          <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 poppins flex items-center gap-2">
              <svg class="w-5 h-5 text-[#ff7e29]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
              Resumen de tu reserva
            </h3>
            
            <div class="space-y-3">
              <div v-for="item in carritoItems" :key="item.id" class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                <div class="flex-1">
                  <p class="font-medium text-gray-800 text-sm">{{ item.nombre }}</p>
                  <p class="text-xs text-gray-500">{{ item.entradas_incluidas }} {{ item.entradas_incluidas === 1 ? 'entrada' : 'entradas' }} • Cantidad: {{ item.cantidad }}</p>
                </div>
                <div class="text-right">
                  <p class="font-bold text-[#ff7e29] poppins">{{ formatearPrecio(item.precio * item.cantidad) }}</p>
                </div>
              </div>
              
              <div class="flex justify-between items-center pt-3 border-t-2 border-gray-300">
                <span class="text-lg font-bold text-gray-800 poppins">Total:</span>
                <span class="text-2xl font-bold text-[#ff7e29] poppins">{{ formatearPrecio(calcularTotal()) }}</span>
              </div>
            </div>
          </div>

          <!-- Formulario de datos del cliente -->
          <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 poppins flex items-center gap-2">
              <svg class="w-5 h-5 text-[#3a668b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              Datos del cliente
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Nombre completo -->
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre completo *</label>
                <input 
                  v-model="checkoutForm.cliente.nombre"
                  type="text" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  :class="{ 'border-red-500': checkoutErrors.nombre }"
                  placeholder="Ingresa tu nombre completo"
                >
                <p v-if="checkoutErrors.nombre" class="text-red-500 text-xs mt-1">{{ checkoutErrors.nombre }}</p>
              </div>
              
              <!-- Email -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input 
                  v-model="checkoutForm.cliente.email"
                  type="email" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  :class="{ 'border-red-500': checkoutErrors.email }"
                  placeholder="tu@email.com"
                >
                <p v-if="checkoutErrors.email" class="text-red-500 text-xs mt-1">{{ checkoutErrors.email }}</p>
              </div>
              
              <!-- Teléfono -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono *</label>
                <input 
                  v-model="checkoutForm.cliente.telefono"
                  type="tel" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  :class="{ 'border-red-500': checkoutErrors.telefono }"
                  placeholder="+54 11 1234-5678"
                >
                <p v-if="checkoutErrors.telefono" class="text-red-500 text-xs mt-1">{{ checkoutErrors.telefono }}</p>
              </div>
              
              <!-- DNI -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">DNI</label>
                <input 
                  v-model="checkoutForm.cliente.dni"
                  type="text" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  placeholder="12.345.678"
                >
              </div>
              
              <!-- Dirección -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                <input 
                  v-model="checkoutForm.cliente.direccion"
                  type="text" 
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  placeholder="Tu dirección"
                >
              </div>
            </div>
          </div>

          <!-- Fecha y hora de la actividad -->
          <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 poppins flex items-center gap-2">
              <svg class="w-5 h-5 text-[#ff7e29]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              Fecha y hora de la actividad
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Fecha -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha preferida *</label>
                <input 
                  v-model="checkoutForm.fechaActividad"
                  type="date" 
                  :min="new Date().toISOString().split('T')[0]"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                  :class="{ 'border-red-500': checkoutErrors.fechaActividad }"
                >
                <p v-if="checkoutErrors.fechaActividad" class="text-red-500 text-xs mt-1">{{ checkoutErrors.fechaActividad }}</p>
              </div>
              
              <!-- Hora -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Hora preferida</label>
                <select 
                  v-model="checkoutForm.horaActividad"
                  class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors"
                >
                  <option value="">Selecciona una hora</option>
                  <option value="09:00">09:00 AM</option>
                  <option value="10:00">10:00 AM</option>
                  <option value="11:00">11:00 AM</option>
                  <option value="14:00">02:00 PM</option>
                  <option value="15:00">03:00 PM</option>
                  <option value="16:00">04:00 PM</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Método de pago -->
          <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 poppins flex items-center gap-2">
              <svg class="w-5 h-5 text-[#3a668b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
              </svg>
              Método de pago
            </h3>
            
            <div class="space-y-3">
              <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                <input 
                  v-model="checkoutForm.metodoPago" 
                  type="radio" 
                  value="efectivo" 
                  class="text-[#ff7e29] focus:ring-[#ff7e29]"
                >
                <span class="ml-3 font-medium">💵 Efectivo (al momento de la actividad)</span>
              </label>
              
              <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                <input 
                  v-model="checkoutForm.metodoPago" 
                  type="radio" 
                  value="transferencia" 
                  class="text-[#ff7e29] focus:ring-[#ff7e29]"
                >
                <span class="ml-3 font-medium">🏦 Transferencia bancaria</span>
              </label>
              
              <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                <input 
                  v-model="checkoutForm.metodoPago" 
                  type="radio" 
                  value="mercadopago" 
                  class="text-[#ff7e29] focus:ring-[#ff7e29]"
                >
                <span class="ml-3 font-medium">💳 MercadoPago</span>
              </label>
            </div>
          </div>

          <!-- Comentarios adicionales -->
          <div class="bg-white rounded-xl p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 poppins flex items-center gap-2">
              <svg class="w-5 h-5 text-[#ff7e29]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-1.586l-4.414 4z"/>
              </svg>
              Comentarios adicionales
            </h3>
            
            <textarea 
              v-model="checkoutForm.comentarios"
              rows="3" 
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#ff7e29] focus:border-transparent transition-colors resize-none"
              placeholder="¿Algún requerimiento especial o comentario adicional?"
            ></textarea>
          </div>

          <!-- Términos y condiciones -->
          <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
            <label class="flex items-start cursor-pointer">
              <input 
                v-model="checkoutForm.aceptaTerminos" 
                type="checkbox" 
                class="mt-1 text-[#ff7e29] focus:ring-[#ff7e29] rounded"
                :class="{ 'border-red-500': checkoutErrors.aceptaTerminos }"
              >
              <span class="ml-3 text-sm text-gray-700">
                Acepto los <a href="#" class="text-[#ff7e29] hover:underline">términos y condiciones</a> 
                y la <a href="#" class="text-[#ff7e29] hover:underline">política de privacidad</a> *
              </span>
            </label>
            <p v-if="checkoutErrors.aceptaTerminos" class="text-red-500 text-xs mt-1 ml-6">{{ checkoutErrors.aceptaTerminos }}</p>
          </div>

          <!-- Botones de acción -->
          <div class="flex flex-col md:flex-row gap-4 pt-6">
            <button 
              @click="cancelarCheckout"
              class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-4 px-6 rounded-lg font-semibold transition-colors"
              :disabled="procesandoCheckout"
            >
              ← Volver al carrito
            </button>
            
            <button 
              @click="finalizarReserva"
              @mousedown="createRipple"
              class="flex-1 btn-adventure btn-shimmer text-white py-4 px-6 rounded-lg font-semibold relative overflow-hidden"
              :disabled="procesandoCheckout"
            >
              <span v-if="!procesandoCheckout" class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Confirmar Reserva
              </span>
              <span v-else class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Procesando...
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Botones flotantes fijos (info y carrito) -->
    <div class="fixed top-7 right-28 z-[60] flex items-center space-x-5">
      <!-- Botón de información (siempre visible cuando hay actividades cargadas) -->
      <div 
        v-if="!loading && actividades.length > 0" 
        class="relative"
      >
        <button 
          @click="toggleInfoModal"
          @mousedown="createRipple"
          class="info-btn text-white p-3 rounded-full relative btn-glow btn-shimmer bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 shadow-lg hover:shadow-xl transition-all duration-300"
          title="Información importante"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </button>
      </div>
      
      <!-- Carrito flotante (visible cuando hay items) -->
      <div 
        v-if="carritoItems.length > 0" 
        class="relative"
      >
        <button 
          @click="showActividades ? toggleCarrito() : comenzarAventura()"
          @mousedown="createRipple"
          class="cart-btn cart-float text-white p-3 rounded-full relative btn-glow btn-shimmer"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9m-9 0V19a2 2 0 002 2h7a2 2 0 002-2v-.5"/>
          </svg>
        </button>
        <!-- Badge del carrito -->
        <span 
          class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-extrabold rounded-full h-5 w-5 flex items-center justify-center animate-bounce border-2 border-white shadow-xl z-10"
          style="min-width: 20px; min-height: 20px; font-size: 10px; line-height: 1;"
        >
          {{ carritoItems.length }}
        </span>
      </div>
    </div>

    <!-- Modal de Información -->
    <div 
      v-if="showInfoModal"
      class="fixed inset-0 z-[90] overflow-hidden"
      @click.self="showInfoModal = false"
    >
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black/60  transition-opacity duration-300"></div>
      
      <!-- Panel del modal -->
      <div class="absolute inset-4 md:inset-8 lg:inset-16 bg-white rounded-2xl shadow-2xl transform transition-transform duration-300 ease-in-out info-modal overflow-y-auto">
        <!-- Header del modal -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-t-2xl">
          <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-white poppins flex items-center gap-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Información Importante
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
        <div class="p-6 md:p-8">
          <div v-if="textoCheckout" class="prose prose-gray max-w-none text-gray-700 poppins text-base leading-relaxed">
            <div v-html="textoCheckout"></div>
          </div>
          <div v-else class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-500 text-lg poppins">No hay información disponible</p>
            <p class="text-gray-400 text-sm mt-2">La información se cargará pronto</p>
          </div>
        </div>
        
        <!-- Footer del modal -->
        <div class="sticky bottom-0 bg-gray-50 p-6 rounded-b-2xl border-t border-gray-200">
          <button 
            @click="showInfoModal = false"
            class="w-full md:w-auto md:ml-auto bg-blue-500 hover:bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Entendido
          </button>
        </div>
      </div>
    </div>

    <!-- Notificación Toast -->
    <div 
      v-if="notification.show"
      class="fixed bottom-6 right-6 z-[9999]"
      :class="notification.fadeOut ? 'notification-fade-out' : 'notification-slide'"
    >
      <div class="bg-green-500 text-white px-4 py-3 rounded-lg shadow-xl flex items-center space-x-2 max-w-xs">
        <div class="flex-shrink-0">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <div class="flex-1">
          <p class="font-medium text-xs">{{ notification.message }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Importar CSS externo
import '../../css/carrito-app-minimal.css'
import { ref, onMounted, onUnmounted, nextTick } from 'vue'
import axios from 'axios'
import { Search, Ticket } from 'lucide-vue-next'
import ActivitySkeleton from './ActivitySkeleton.vue'

const showActividades = ref(false)
const imagenFondoActual = ref('')
const imagenesFondo = ref([
  '/images/1.jpg',
  '/images/2.jpg',
  '/images/3.webp'
])
const actividades = ref([])
const actividadesFiltradas = ref([])
const loading = ref(false)
const filtroActividad = ref('todas')
const showMobileFilterDropdown = ref(false)
const imageLoaded = ref({}) // Para controlar qué imágenes han cargado
const skeletonCount = 6
const skeletons = Array.from({ length: skeletonCount })
const textoCheckout = ref('')
const carritoItems = ref([])
const showCarrito = ref(false)
const showCheckout = ref(false)
const showInfoModal = ref(false)
const notification = ref({ show: false, message: '', type: 'success', fadeOut: false })
const animatingPrices = ref({})

// Checkout form data
const checkoutForm = ref({
  cliente: {
    nombre: '',
    email: '',
    telefono: '',
    dni: '',
    direccion: ''
  },
  fechaActividad: '',
  horaActividad: '',
  metodoPago: 'efectivo',
  comentarios: '',
  aceptaTerminos: false
})

const checkoutErrors = ref({})
const procesandoCheckout = ref(false)

// LocalStorage functions
const CART_STORAGE_KEY = 'eucatigre_carrito'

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
      // Validar que sea un array válido
      if (Array.isArray(carritoParseado) && carritoParseado.length > 0) {
        carritoItems.value = carritoParseado
        console.log(`Carrito restaurado: ${carritoParseado.length} items`)
        
        // Mostrar notificación de bienvenida después de un delay
        setTimeout(() => {
          const cantidadItems = carritoParseado.length
          const totalItems = carritoParseado.reduce((sum, item) => sum + item.cantidad, 0)
          showNotification(`🛒 ¡Bienvenido de vuelta! Tienes ${totalItems} ${totalItems === 1 ? 'actividad' : 'actividades'} en tu carrito`)
        }, 1000)
      }
    }
  } catch (error) {
    console.error('Error cargando carrito desde localStorage:', error)
    // Si hay error, limpiar localStorage corrupto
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

// Animaciones de precio
const animarCambioPrecio = (itemId, tipo = 'change') => {
  animatingPrices.value[itemId] = tipo
  setTimeout(() => {
    animatingPrices.value[itemId] = null
  }, 600)
}

const animarTotalGeneral = () => {
  animatingPrices.value['total'] = 'pulse'
  setTimeout(() => {
    animatingPrices.value['total'] = null
  }, 400)
}

const seleccionarImagenAleatoria = () => {
  const indiceAleatorio = Math.floor(Math.random() * imagenesFondo.value.length)
  imagenFondoActual.value = imagenesFondo.value[indiceAleatorio]
}

const cambiarFiltro = (filtro) => {
  filtroActividad.value = filtro
  showMobileFilterDropdown.value = false
  filtrarActividades()
}

const filtrarActividades = () => {
  if (filtroActividad.value === 'todas') {
    actividadesFiltradas.value = actividades.value
  } else {
    actividadesFiltradas.value = actividades.value.filter(actividad => 
      actividad.dificultad === filtroActividad.value
    )
  }
}
const cargarActividades = async () => {
  loading.value = true
  imageLoaded.value = {} // Reiniciar estado de imágenes
  
  try {
    const [actividadesResponse, configResponse] = await Promise.all([
      axios.get('/api/actividades'),
      axios.get('/api/config/texto-checkout')
    ])
    
    await nextTick()
    
    // Filtrar actividades activas y precargar imágenes críticas
    const actividadesActivas = actividadesResponse.data.filter(actividad => actividad.estado === true)
    
    // Inicializar estado de carga de imágenes
    actividadesActivas.forEach(actividad => {
      imageLoaded.value[actividad.id] = false
    })
    
    actividades.value = actividadesActivas
    textoCheckout.value = configResponse.data.textoCheckout || ''
    
    // Filtrar actividades después de cargar
    filtrarActividades()
    
    // Pequeña demora para mostrar el skeleton loading
    await new Promise(resolve => setTimeout(resolve, 400))
  } catch (error) {
    console.error('Error cargando actividades:', error)
  } finally {
    loading.value = false
  }
}
const comenzarAventura = async () => {
  if (!showActividades.value) {
    await cargarActividades()
  }
  showActividades.value = !showActividades.value
}
const getImagenPrincipal = (actividad) => {
  if (actividad.imagen) {
    return `/images/actividades/${actividad.imagen}`
  }
  return '/images/actividades/placeholder.jpg'
}
const formatearPrecio = (precio) => {
  // Los precios ya vienen en pesos argentinos desde la DB
  const precioValido = precio || 0
  return new Intl.NumberFormat('es-AR', {
    style: 'currency',
    currency: 'ARS',
    minimumFractionDigits: 0
  }).format(precioValido)
}
const getShortDescription = (descripcion) => {
  if (!descripcion) return 'Aventura emocionante te espera...'
  const cleanText = descripcion.replace(/<[^>]*>/g, '').substring(0, 120)
  return cleanText + (cleanText.length >= 120 ? '...' : '')
}
const handleImageError = (event) => {
  event.target.src = '/images/actividades/placeholder.jpg'
}
const onImageLoad = (actividadId) => {
  imageLoaded.value[actividadId] = true
}
const verDetalles = (actividad) => {
  console.log('Ver detalles de:', actividad.nombre)
}
const showNotification = (message, type = 'success') => {
  notification.value = { show: true, message, type, fadeOut: false }
  
  // Comenzar fade out después de 2.5 segundos
  setTimeout(() => {
    notification.value.fadeOut = true
    // Ocultar completamente después de la animación
    setTimeout(() => {
      notification.value.show = false
      notification.value.fadeOut = false
    }, 300)
  }, 2500)
}
const createRipple = (event) => {
  const button = event.currentTarget
  const circle = document.createElement('span')
  const diameter = Math.max(button.clientWidth, button.clientHeight)
  const radius = diameter / 2
  
  circle.style.width = circle.style.height = `${diameter}px`
  circle.style.left = `${event.clientX - button.offsetLeft - radius}px`
  circle.style.top = `${event.clientY - button.offsetTop - radius}px`
  circle.classList.add('ripple')
  
  const ripple = button.getElementsByClassName('ripple')[0]
  if (ripple) {
    ripple.remove()
  }
  
  button.appendChild(circle)
}
const toggleCarrito = () => {
  showCarrito.value = !showCarrito.value
}
const toggleInfoModal = () => {
  showInfoModal.value = !showInfoModal.value
}
const agregarAlCarrito = (actividad) => {
  const itemExistente = carritoItems.value.find(item => item.id === actividad.id)
  
  if (itemExistente) {
    itemExistente.cantidad += 1
    // Animar precio del item existente
    animarCambioPrecio(actividad.id, 'increase')
    showNotification(`✅ ${actividad.nombre} - Cantidad actualizada (${itemExistente.cantidad})`)
  } else {
    carritoItems.value.push({
      id: actividad.id,
      nombre: actividad.nombre,
      precio: actividad.precio,
      imagen: actividad.imagen,
      entradas_incluidas: actividad.entradas_incluidas,
      cantidad: 1
    })
    // Animar precio del nuevo item
    setTimeout(() => {
      animarCambioPrecio(actividad.id, 'new')
    }, 100)
    showNotification(`🎉 ${actividad.nombre} agregado al carrito`)
  }
  
  // Animar total general
  animarTotalGeneral()
  
  // Guardar en localStorage
  guardarCarritoEnStorage()
}
const eliminarDelCarrito = (itemId) => {
  const index = carritoItems.value.findIndex(item => item.id === itemId)
  if (index > -1) {
    const itemEliminado = carritoItems.value[index]
    carritoItems.value.splice(index, 1)
    showNotification(`🗑️ ${itemEliminado.nombre} eliminado del carrito`)
    
    // Guardar en localStorage
    guardarCarritoEnStorage()
  }
}
const actualizarCantidad = (itemId, nuevaCantidad) => {
  const item = carritoItems.value.find(item => item.id === itemId)
  if (item && nuevaCantidad > 0) {
    const cantidadAnterior = item.cantidad
    item.cantidad = nuevaCantidad
    
    // Animar precio del item
    const tipoAnimacion = nuevaCantidad > cantidadAnterior ? 'increase' : 'decrease'
    animarCambioPrecio(itemId, tipoAnimacion)
    
    // Animar total general
    animarTotalGeneral()
    
    showNotification(`✅ Cantidad actualizada: ${item.nombre} (${nuevaCantidad})`)
    
    // Guardar en localStorage
    guardarCarritoEnStorage()
  } else if (nuevaCantidad <= 0) {
    eliminarDelCarrito(itemId)
  }
}
const calcularTotal = () => {
  return carritoItems.value.reduce((total, item) => {
    return total + (item.precio * item.cantidad)
  }, 0)
}
const vaciarCarrito = () => {
  const cantidadItems = carritoItems.value.length
  carritoItems.value = []
  showNotification(`🗑️ Carrito vaciado (${cantidadItems} ${cantidadItems === 1 ? 'actividad eliminada' : 'actividades eliminadas'})`)
  
  // Limpiar localStorage
  limpiarStorageCarrito()
}
const procederAlCheckout = () => {
  console.log('Procediendo al checkout con:', carritoItems.value)
  showCarrito.value = false
  showCheckout.value = true
  showNotification('📝 Formulario de reserva abierto')
}

const validarFormulario = () => {
  const errores = {}
  
  if (!checkoutForm.value.cliente.nombre.trim()) {
    errores.nombre = 'El nombre es requerido'
  }
  
  if (!checkoutForm.value.cliente.email.trim()) {
    errores.email = 'El email es requerido'
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(checkoutForm.value.cliente.email)) {
    errores.email = 'Formato de email inválido'
  }
  
  if (!checkoutForm.value.cliente.telefono.trim()) {
    errores.telefono = 'El teléfono es requerido'
  }
  
  if (!checkoutForm.value.fechaActividad) {
    errores.fechaActividad = 'La fecha es requerida'
  }
  
  if (!checkoutForm.value.aceptaTerminos) {
    errores.aceptaTerminos = 'Debe aceptar los términos y condiciones'
  }
  
  checkoutErrors.value = errores
  return Object.keys(errores).length === 0
}

const finalizarReserva = async () => {
  if (!validarFormulario()) {
    showNotification('❌ Por favor completa todos los campos requeridos')
    return
  }
  
  procesandoCheckout.value = true
  
  try {
    // Preparar datos para la API
    const reservaData = {
      nombre: checkoutForm.value.cliente.nombre,
      email: checkoutForm.value.cliente.email,
      telefono: checkoutForm.value.cliente.telefono,
      dni: checkoutForm.value.cliente.dni,
      direccion: checkoutForm.value.cliente.direccion,
      fecha_actividad: checkoutForm.value.fechaActividad,
      hora_actividad: checkoutForm.value.horaActividad,
      metodo_pago: checkoutForm.value.metodoPago,
      comentarios: checkoutForm.value.comentarios,
      actividades: carritoItems.value.map(item => ({
        id: item.id,
        cantidad: item.cantidad
      }))
    }
    
    console.log('Enviando reserva:', reservaData)
    
    // Enviar a la API
    const response = await axios.post('/api/reservas', reservaData)
    
    console.log('Reserva creada exitosamente:', response.data)
    
    // Limpiar carrito y formulario
    carritoItems.value = []
    limpiarStorageCarrito()
    showCheckout.value = false
    
    // Resetear formulario
    checkoutForm.value = {
      cliente: {
        nombre: '',
        email: '',
        telefono: '',
        dni: '',
        direccion: ''
      },
      fechaActividad: '',
      horaActividad: '',
      metodoPago: 'efectivo',
      comentarios: '',
      aceptaTerminos: false
    }
    
    checkoutErrors.value = {}
    
    showNotification('🎉 ¡Reserva confirmada! Te contactaremos pronto para coordinar los detalles.')
    
  } catch (error) {
    console.error('Error procesando reserva:', error)
    
    if (error.response && error.response.data) {
      const errorMessage = error.response.data.message || 'Error al procesar la reserva'
      showNotification(`❌ ${errorMessage}`)
    } else {
      showNotification('❌ Error al procesar la reserva. Intenta nuevamente.')
    }
  } finally {
    procesandoCheckout.value = false
  }
}

const cancelarCheckout = () => {
  showCheckout.value = false
  showCarrito.value = true
}
const reservarActividad = (actividad) => {
  agregarAlCarrito(actividad)
}

onMounted(async () => {
  // Seleccionar imagen de fondo aleatoria
  seleccionarImagenAleatoria()
  
  // Restaurar carrito desde localStorage al cargar la página
  cargarCarritoDesdeStorage()
  
  // Cargar actividades automáticamente al inicio
  await cargarActividades()
  showActividades.value = true
  
  // Opcional: Escuchar cambios en localStorage de otras pestañas
  const handleStorageChange = (event) => {
    if (event.key === CART_STORAGE_KEY) {
      if (event.newValue) {
        try {
          const carritoActualizado = JSON.parse(event.newValue)
          if (Array.isArray(carritoActualizado)) {
            carritoItems.value = carritoActualizado
            showNotification('🔄 Carrito sincronizado con otra pestaña')
          }
        } catch (error) {
          console.error('Error sincronizando carrito:', error)
        }
      } else {
        // Si el carrito fue vaciado en otra pestaña
        carritoItems.value = []
        showNotification('🔄 Carrito vaciado desde otra pestaña')
      }
    }
  }
  
  window.addEventListener('storage', handleStorageChange)
  
  // Cleanup en unmounted
  onUnmounted(() => {
    window.removeEventListener('storage', handleStorageChange)
  })
})

onUnmounted(() => { 
  // Cleanup general si es necesario
})
</script>

<style>
/* Todos los estilos están ahora en /resources/css/carrito-app.css */
</style>