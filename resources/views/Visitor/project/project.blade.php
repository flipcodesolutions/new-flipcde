   @extends('Visitor.layouts.app')
   @section('title', 'Projects | Mobile App, Web App, CRM & Ecommerce Case Studies')
   @section('meta_description',
       'Explore FlipCode Solutions project portfolio across mobile application development, web
       application platforms, CRM portals, custom software systems, and ecommerce site implementations.')
   @section('meta_keywords',
       'mobile application projects, web application case studies, CRM portal projects, custom
       software projects, ecommerce website portfolio, FlipCode work')
   @section('content')
       <main>


           <!-- Page Banner -->
           <section class="page-banner page-banner--project section">
               <div class="container text-center">
                   <h1>Our Work</h1>
                   <p>
                        Explore our portfolio of mobile apps, web platforms, CRM solutions, and custom software
                        delivered for clients across industries.
                    </p>
               </div>
           </section>


           <!-- Our Work Section -->
           <section class="py-16 bg-gray-50">
               <div class="container">
                   <!-- Filter Buttons -->
                   <div class="flex flex-wrap justify-center mb-10 space-x-4">
                       <button
                           class="filter-btn px-5 py-2 bg-primary text-white font-medium rounded-full hover:bg-primary/90 transition"
                           data-filter="all">All</button>
                       <button
                           class="filter-btn px-5 py-2 bg-gray-200 text-gray-700 font-medium rounded-full hover:bg-primary hover:text-white transition"
                           data-filter="web">Web Development</button>
                       <button
                           class="filter-btn px-5 py-2 bg-gray-200 text-gray-700 font-medium rounded-full hover:bg-primary hover:text-white transition"
                           data-filter="mobile">Mobile Apps</button>

                   </div>

                   <!-- Project Grid -->
                   <div id="project-grid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3" data-active-filter="all"
                       data-project-detail-url="{{ route('visitor.project.detail', ['id' => '__ID__']) }}">
                       <!-- Project Item -->
                       @foreach ($projects as $project)
                           @php
                               $cat = $project->visitorPlatformFilter();
                               $webDetailText = strip_tags($project->detail ?? '');
                               $mobileDetailRaw = $project->detail_mobile ?? '';
                               $mobileDetailText =
                                   $mobileDetailRaw !== '' && $mobileDetailRaw !== null
                                       ? strip_tags($mobileDetailRaw)
                                       : $webDetailText;
                               $mobileImg = $project->image_mobile ?: $project->image;
                           @endphp
                           <article
                               class="project-card group bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 transition-transform transform hover:-translate-y-2 hover:shadow-lg"
                               data-category="{{ $cat }}" data-project-id="{{ $project->id }}">
                               @if ($cat === 'web' || $cat === 'both')
                                   <div class="project-segment project-segment-web" data-segment="web">
                                       @if ($project->image)
                                           <img src="{{ asset($project->image) }}" alt="{{ $project->title }} — web"
                                               class="w-full h-52 object-cover" width="400" height="208" loading="lazy" decoding="async">
                                       @else
                                           <div
                                               class="w-full h-52 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                               No image</div>
                                       @endif
                                       <div class="p-5">
                                           <p class="text-xs font-semibold uppercase tracking-wide text-primary mb-2">Web
                                           </p>
                                           <h3 class="text-xl font-semibold mb-2">{{ $project->title }}</h3>
                                           <p class="text-gray-600 mb-3">
                                               {!! Str::limit($webDetailText, 100, '...') !!}
                                           </p>
                                          <button type="button" data-project-detail data-project-id="{{ $project->id }}"
                                              class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-md bg-primary text-white hover:bg-primary/90 transition">
                                              Detail
                                          </button>
                                       </div>
                                   </div>
                               @endif
                               @if ($cat === 'mobile' || $cat === 'both')
                                   <div class="project-segment project-segment-mobile" data-segment="mobile">
                                       @if ($mobileImg)
                                           <img src="{{ asset($mobileImg) }}" alt="{{ $project->title }} — mobile"
                                               class="w-full h-52 object-cover" width="400" height="208" loading="lazy" decoding="async">
                                       @else
                                           <div
                                               class="w-full h-52 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                               No image</div>
                                       @endif
                                       <div class="p-5">
                                           <p class="text-xs font-semibold uppercase tracking-wide text-primary mb-2">Mobile
                                           </p>
                                           <h3 class="text-xl font-semibold mb-2">{{ $project->title }}</h3>
                                           <p class="text-gray-600 mb-3">
                                               {!! Str::limit($mobileDetailText, 100, '...') !!}
                                           </p>
                                          <button type="button" data-project-detail data-project-id="{{ $project->id }}"
                                              class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-md bg-primary text-white hover:bg-primary/90 transition">
                                              Detail
                                          </button>
                                       </div>
                                   </div>
                               @endif
                           </article>
                       @endforeach

                       <!-- Add more project cards here -->
                   </div>
               </div>
           </section>

          <div id="projectDetailModal" aria-labelledby="projectDetailTitle" role="dialog" aria-modal="true">
              <div class="project-modal-panel rounded-lg bg-white text-left shadow-xl">
                  <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                      <div class="flex items-start justify-between gap-4 mb-4">
                          <h3 id="projectDetailTitle" class="text-xl font-semibold text-gray-900">Project Detail</h3>
                          <button type="button" class="project-modal-close text-gray-400 hover:text-gray-600 rounded p-1"
                              aria-label="Close">
                              <i class="fas fa-times text-xl" aria-hidden="true"></i>
                          </button>
                      </div>
                      <div id="projectDetailBody"></div>
                  </div>
              </div>
          </div>

       </main>
   @endsection

   @push('scripts')
       <script src="{{ asset('visitor/js/projects.js') }}?v={{ \App\Helpers\Util::assetVersion('visitor/js/projects.js') }}" defer></script>
   @endpush
