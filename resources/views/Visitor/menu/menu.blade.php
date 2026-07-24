
@php $isHome = request()->routeIs('visitor.home'); @endphp
<header class="site-header header fixed top-0 left-0 w-full z-50 {{ $isHome ? 'site-header--hero' : 'site-header--solid' }}" role="banner">
      <div class="container">
          <nav class="site-header__nav flex items-center justify-between h-20">
              <!-- Logo -->
              <a href="{{ url('/') }}" class="site-header__logo text-2xl font-bold">
                  <img src="{{ asset('visitor/images/logo.webp') }}" alt="FlipCode Logo" class="h-10 site-header__logo-img" width="160" height="40" decoding="async">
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
              <nav class="site-header__links hidden md:flex md:items-center md:space-x-6" aria-label="Primary">
                  <ul class="flex items-center space-x-6">
                      <li>
                          <a href="{{ route('visitor.home') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.home') ? 'is-active' : '' }}">
                              Home
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.about') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.about') ? 'is-active' : '' }}">
                              About
                          </a>
                      </li>
                      <li class="relative group">
                          <a href="#"
                              class="site-header__link py-2 transition-colors duration-300 font-bold flex items-center">
                              Services
                              <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180"
                                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                              </svg>
                          </a>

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

                       <li>
                          <a href="{{ route('visitor.project') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.project') ? 'is-active' : '' }}">
                              Project
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.career') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.career') ? 'is-active' : '' }}">
                              Career
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.blog') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.blog') ? 'is-active' : '' }}">
                              Blog
                          </a>
                      </li>

                      <li>
                          <a href="{{ route('visitor.contact') }}"
                              class="site-header__link py-2 font-bold transition-colors duration-300
       {{ request()->routeIs('visitor.contact') ? 'is-active' : '' }}">
                              Contact
                          </a>
                      </li>
                  </ul>
              </nav>

              <div class="site-header__actions hidden md:flex items-center gap-3">
                  <a href="{{ route('visitor.project') }}" class="site-header__apps" aria-label="View portfolio">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                          <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                          <rect x="13" y="3" width="8" height="8" rx="1.5"/>
                          <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                          <rect x="13" y="13" width="8" height="8" rx="1.5"/>
                      </svg>
                  </a>
                  <a href="{{ route('visitor.contact') }}" class="btn btn-primary site-header__cta">Get Started</a>
              </div>
          </nav>
      </div>

      <!-- Mobile Menu -->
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

                  <li class="pt-2">
                      <a href="{{ route('visitor.contact') }}" class="btn btn-primary w-full site-header__cta">Get Started</a>
                  </li>
              </ul>
          </nav>
      </div>
  </header>
