
<header class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-sm z-50 shadow-sm" role="banner">
      <div class="container">
          <nav class="flex items-center justify-between h-20">
              <!-- Logo -->
              <a href="{{ url('/') }}" class="text-2xl font-bold">
                  <img src="{{ asset('visitor/images/logo.webp') }}" alt="FlipCode Logo" class="h-10" width="160" height="40" decoding="async">
              </a>

              <!-- Mobile Menu Button -->
              <button id="menu-toggle"
                  class="md:hidden text-primary focus:outline-none hover:text-primary/80 transition-colors duration-300"
                  aria-label="Toggle navigation menu" aria-expanded="false">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                  </svg>
              </button>

              <!-- Desktop Menu -->
              <nav class="hidden md:flex md:items-center md:space-x-6">
                  <ul class="flex items-center space-x-6">
                      <li>
                          <a href="{{ route('visitor.home') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.home') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              Home
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.about') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.about') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              About
                          </a>
                      </li>
                      <li class="relative group">
                          <a href="#"
                              class="py-2 hover:text-primary transition-colors duration-300 font-bold flex items-center">
                              Services
                              <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180"
                                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                              </svg>
                          </a>

                          <!-- Desktop Dropdown -->
                          <div
                              class="absolute top-full left-0 mt-2 w-80 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                              <div class="py-2">
                                  @foreach ($headerServices as $service)
                                      <a href="{{ route('visitor.service', $service->slug) }}"
                                          class="block px-4 py-2 text-sm transition-colors
               {{ request()->is('service/' . $service->slug)
                   ? 'bg-primary/10 text-primary font-semibold'
                   : 'hover:bg-primary/10 hover:text-primary' }}">
                                          {{ $service->title }}
                                      </a>
                                  @endforeach
                              </div>
                          </div>
                      </li>
                      {{-- <li class="relative group">
                          <a href="#"
                              class="py-2 hover:text-primary transition-colors duration-300 font-bold flex items-center">
                              Technologies
                              <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180"
                                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                              </svg>
                          </a>

                          <!-- Desktop Dropdown -->
                          <div
                              class="absolute top-full left-0 mt-2 w-80 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                              <div class="py-2">
                                  @foreach ($headerTechnologies as $technology)
                                      <a href="{{ route('visitor.technology', $technology->slug) }}"
                                          class="block px-4 py-2 text-sm transition-colors
               {{ request()->is('technology/' . $technology->slug)
                   ? 'bg-primary/10 text-primary font-semibold'
                   : 'hover:bg-primary/10 hover:text-primary' }}">
                                          {{ $technology->title }}
                                      </a>
                                  @endforeach
                              </div>
                          </div>
                      </li> --}}

                       <li>
                          <a href="{{ route('visitor.project') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.project') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              Project
                          </a>
                      </li> 

                      <li>
                          <a href="{{ route('visitor.career') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.career') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              Career
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.blog') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.blog') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              Blog
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.contact') }}"
                              class="py-2 font-bold transition-colors duration-300 
       {{ request()->routeIs('visitor.contact') ? 'text-primary border-b-2 border-primary' : 'hover:text-primary' }}">
                              Contact
                          </a>
                      </li>

                  </ul>
              </nav>
          </nav>
      </div>

      <!-- Mobile Menu (Hidden by default) -->
      <div id="mobile-menu"
          class="hidden md:hidden bg-white w-full border-t border-gray-200 shadow-lg transform transition-all duration-300 ease-in-out">
          <nav class="container py-6">
              <ul class="space-y-2">
                  <li>
                      <a href="{{ url('/') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-r-lg transition-all duration-300
       {{ request()->is('/')
           ? 'text-primary border-l-4 border-primary bg-primary/5'
           : 'hover:text-primary hover:bg-primary/5' }}">
                          Home
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('visitor.about') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-lg transition-all duration-300
       {{ request()->routeIs('visitor.about')
           ? 'text-primary border-l-4 border-primary bg-primary/5'
           : 'hover:text-primary hover:bg-primary/5' }}">
                          About
                      </a>
                  </li>
                  <li class="services-dropdown">
                      <button id="services-toggle"
                          class="w-full flex items-center justify-between py-3 px-4 hover:text-primary hover:bg-primary/5 transition-all duration-300 font-bold text-lg rounded-lg">
                          Services
                          <svg class="w-5 h-5 transition-transform duration-300" id="services-arrow" fill="none"
                              stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                              </path>
                          </svg>
                      </button>
                      <ul id="services-submenu" class="hidden pl-4 mt-2 space-y-1">

                          @foreach ($headerServices as $service)
                              <a href="{{ route('visitor.service', $service->slug) }}"
                                  class="block px-4 py-2 text-sm transition-colors
 {{ request()->is('service/' . $service->slug)
     ? 'bg-primary/10 text-primary font-semibold'
     : 'hover:bg-primary/10 hover:text-primary' }}">
                                  {{ $service->title }}
                              </a>
                          @endforeach

                      </ul>
                  </li>
                   <li>
                      <a href="{{ route('visitor.project') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-lg transition-all duration-300 
        {{ Route::is('visitor.project') ? 'text-primary bg-primary/5 border-l-4 border-primary' : 'hover:text-primary hover:bg-primary/5' }}">
                          Project
                      </a>
                  </li> 

                  <li>
                      <a href="{{ route('visitor.career') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-lg transition-all duration-300 
        {{ Route::is('visitor.career') ? 'text-primary bg-primary/5 border-l-4 border-primary' : 'hover:text-primary hover:bg-primary/5' }}">
                          Career
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('visitor.blog') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-lg transition-all duration-300 
        {{ Route::is('visitor.blog') ? 'text-primary bg-primary/5 border-l-4 border-primary' : 'hover:text-primary hover:bg-primary/5' }}">
                          Blog
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('visitor.contact') }}"
                          class="block py-3 px-4 font-bold text-lg rounded-lg transition-all duration-300 
        {{ Route::is('visitor.contact') ? 'text-primary bg-primary/5 border-l-4 border-primary' : 'hover:text-primary hover:bg-primary/5' }}">
                          Contact
                      </a>
                  </li>

              </ul>
          </nav>
      </div>
  </header>
