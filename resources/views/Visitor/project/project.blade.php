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
           <section class="page-banner section"
               style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/our-work-banner.jpg') center/cover no-repeat; padding: 100px 0;">
               <div class="container text-center">
                   <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">Our Work</h1>
                   <p style="color: white; max-width: 650px; margin: 0 auto;">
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
                   <div id="project-grid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3" data-active-filter="all">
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
                                               class="w-full h-52 object-cover">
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
                                               class="w-full h-52 object-cover">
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
                              <template id="project-modal-template-{{ $project->id }}">
                                  <div>
                                      <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $project->title }}</h3>
                                      <p class="text-sm text-gray-500 mb-5">Platform: {{ $project->platformLabel() }}</p>

                                      @if (!empty($project->detail))
                                          <div class="mb-5">
                                              <h4 class="text-lg font-semibold text-primary mb-2">Web Detail</h4>
                                              <div class="prose max-w-none text-gray-700">{!! $project->detail !!}</div>
                                          </div>
                                      @endif

                                      @if (!empty($project->detail_mobile))
                                          <div class="mb-5">
                                              <h4 class="text-lg font-semibold text-primary mb-2">Mobile Detail</h4>
                                              <div class="prose max-w-none text-gray-700">{!! $project->detail_mobile !!}</div>
                                          </div>
                                      @endif

                                      @if (!empty($project->detail_seo))
                                          <div class="mb-5">
                                              <h4 class="text-lg font-semibold text-primary mb-2">SEO Detail</h4>
                                              <div class="prose max-w-none text-gray-700">{!! $project->detail_seo !!}</div>
                                          </div>
                                      @endif

                                      @if (!empty($project->detail_social_media))
                                          <div>
                                              <h4 class="text-lg font-semibold text-primary mb-2">Social Media Detail</h4>
                                              <div class="prose max-w-none text-gray-700">{!! $project->detail_social_media !!}</div>
                                          </div>
                                      @endif
                                  </div>
                              </template>
                           </article>
                       @endforeach

                       <!-- Add more project cards here -->
                   </div>
               </div>
           </section>

          <style>
              #projectDetailModal {
                  display: none;
                  position: fixed;
                  inset: 0;
                  z-index: 99999;
                  overflow-y: auto;
                  padding: 1rem;
                  background: rgba(0, 0, 0, 0.55);
                  align-items: center;
                  justify-content: center;
              }

              #projectDetailModal.project-modal-open {
                  display: flex !important;
              }

              #projectDetailModal .project-modal-panel {
                  position: relative;
                  width: 100%;
                  max-width: 50rem;
                  margin: auto;
                  max-height: calc(100vh - 2rem);
                  overflow-y: auto;
              }
          </style>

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

           <!-- Filter Script -->
       </main>
       <script>
           document.addEventListener('DOMContentLoaded', () => {
               const grid = document.getElementById('project-grid');
               const filterBtns = document.querySelectorAll('.filter-btn');
               const projects = document.querySelectorAll('.project-card');
              const detailModal = document.getElementById('projectDetailModal');
              const detailBody = document.getElementById('projectDetailBody');

               function applySegmentVisibility(filter) {
                   if (grid) {
                       grid.dataset.activeFilter = filter;
                   }
                   projects.forEach(project => {
                       const webSeg = project.querySelector('.project-segment-web');
                       const mobSeg = project.querySelector('.project-segment-mobile');
                       if (filter === 'all') {
                           const cat = project.dataset.category || 'web';
                           // One preview per card: web (and "both") use web; mobile-only uses mobile
                           if (cat === 'mobile') {
                               if (webSeg) webSeg.classList.add('hidden');
                               if (mobSeg) mobSeg.classList.remove('hidden');
                           } else {
                               if (webSeg) webSeg.classList.remove('hidden');
                               if (mobSeg) mobSeg.classList.add('hidden');
                           }
                       } else if (filter === 'web') {
                           if (webSeg) webSeg.classList.remove('hidden');
                           if (mobSeg) mobSeg.classList.add('hidden');
                       } else if (filter === 'mobile') {
                           if (webSeg) webSeg.classList.add('hidden');
                           if (mobSeg) mobSeg.classList.remove('hidden');
                       }
                   });
               }

               filterBtns.forEach(btn => {
                   btn.addEventListener('click', () => {
                       const filter = btn.getAttribute('data-filter');

                       // Update active button styles
                       filterBtns.forEach(b => b.classList.remove('bg-primary', 'text-white'));
                       filterBtns.forEach(b => b.classList.add('bg-gray-200', 'text-gray-700'));
                       btn.classList.remove('bg-gray-200', 'text-gray-700');
                       btn.classList.add('bg-primary', 'text-white');

                       // Which cards are visible (both-type projects appear under Web and Mobile)
                       projects.forEach(project => {
                           const cat = project.dataset.category || 'web';
                           let show = filter === 'all';
                           if (!show && filter === 'web') {
                               show = cat === 'web' || cat === 'both';
                           } else if (!show && filter === 'mobile') {
                               show = cat === 'mobile' || cat === 'both';
                           } else if (!show) {
                               show = cat === filter;
                           }
                           project.style.display = show ? '' : 'none';
                       });

                       applySegmentVisibility(filter);
                   });
               });

              function openProjectModal(projectId) {
                  if (!detailModal || !detailBody) return;
                  const template = document.getElementById('project-modal-template-' + projectId);
                  if (!template) return;
                  detailBody.innerHTML = template.innerHTML;
                  detailModal.classList.add('project-modal-open');
                  document.body.classList.add('overflow-hidden');
              }

              function closeProjectModal() {
                  if (!detailModal || !detailBody) return;
                  detailModal.classList.remove('project-modal-open');
                  detailBody.innerHTML = '';
                  document.body.classList.remove('overflow-hidden');
              }

              document.addEventListener('click', function(ev) {
                  const t = ev.target;
                  if (!(t instanceof Element)) return;

                  const trigger = t.closest('[data-project-detail]');
                  if (trigger) {
                      openProjectModal(trigger.getAttribute('data-project-id'));
                      return;
                  }

                  if (t.classList.contains('project-modal-close') || t.closest('.project-modal-close')) {
                      if (detailModal && detailModal.contains(t)) {
                          closeProjectModal();
                      }
                      return;
                  }

                  if (t === detailModal) {
                      closeProjectModal();
                  }
              });

               applySegmentVisibility('all');
           });
       </script>
   @endsection
