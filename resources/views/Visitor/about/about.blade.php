   @extends('Visitor.layouts.app')
  @section('title', 'About FlipCode Solutions | Mobile App, Web App & Custom Software Company')
  @section('meta_description', 'Learn about FlipCode Solutions, a software company serving Gujarat, India, Nigeria, Australia, USA, and UK with web, mobile, and custom development services.')
  @section('meta_keywords', 'about FlipCode Solutions, mobile application development company, web application company, CRM portal development, custom software development company, ecommerce site developers')


   <main>
       <!-- Breadcrumb Navigation -->


       <!-- Page Banner -->
       <section class="page-banner section"
           style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/about-banner.jpg') center/cover no-repeat; padding: 100px 0;">
           <div class="container text-center">
               <h1 style="color: white; font-size: 3rem; margin-bottom: 1rem;">About FlipCode Solutions - Leading IT
                   Company</h1>
               <p style="color: white; max-width: 600px; margin: 0 auto;">
                   Discover who we are, what drives us, and the passionate team powering flipcodesolutions journey to
                   success.
               </p>
           </div>
       </section>

       <!-- About Section -->
       <section class="section">
           <div class="container">
               <div class="grid md:grid-cols-2 items-center gap-8">
                   <div>
                       <h2 class="section-title">Who We Are - FlipCode Solutions IT Company</h2>
                       <p class="mb-2 leading-7 text-justify">
                           <span class="font-bold text-primary text-justify">Flipcode Solutions Pvt. Ltd.</span> is the
                           evolved identity of Perfetto Solutions, founded in 2010 in Surendranagar, Gujarat, by Late
                           Mr. Hemal Shukla. What began as a bold step into web development, software design, and
                           programming has since grown into a trusted technology partner for businesses worldwide.
                       </p>
                       <p class="mb-2 leading-7 text-justify">
                           Over the years, Perfetto Solutions delivered 100+ successful projects, earning a reputation
                           for quality, reliability, and innovation. The company was born as a sister concern of Shiv
                           Computers, an institute established in 1998 by Mr. Shukla, where thousands of students
                           learned programming languages such as C, Java, PHP, ASP.Net, Android, Python, and more.
                       </p>
                       <p class="mb-2 leading-7 text-justify">
                           With a strong foundation in education and technology, Shiv Computers’ legacy paved the way
                           for Perfetto Solutions to step into the corporate world. Today, as Flipcode Solutions Pvt.
                           Ltd., we continue that legacy by driving digital transformation, delivering cutting-edge
                           solutions, and shaping the future of businesses with technology.
                       </p>

                   </div>
                   <div>
                       <img src="{{ asset('visitor/images/about.png') }}" alt="Our Team"
                           class="w-full rounded-lg shadow-lg">
                   </div>
               </div>
               <!--  -->
               <div>
                   <p class="mb-2 text-justify">
                       In the fast-changing world of technology, Perfetto Solutions began its journey with innovation
                       at its core. In 2023, we embraced a new chapter — evolving into Flipcode Solutions Pvt. Ltd. — a
                       transformation that reflects our growth, vision, and commitment to creating impactful digital
                       solutions.
                   </p>
                   <p class="mb-2 text-justify">
                       With a stronger foundation as a private limited company, Flipcode Solutions is now positioned to
                       deliver smarter, scalable, and future-ready IT services. Our team of passionate analysts,
                       developers, designers, and testers work together to craft tailored solutions that help
                       businesses accelerate growth and stay ahead in the digital era.
                   </p>
                   <p class="mb-2 text-justify">
                       At Flipcode, we don’t just build software — we build partnerships. Our mission is to provide
                       end-to-end digital solutions that empower businesses to achieve their goals with confidence and
                       agility. This transformation marks not just our growth, but our dedication to shaping the future
                       of technology alongside our clients.
                   </p>
               </div>

           </div>
           </div>
       </section>

       <!-- Mission Vision Section -->
       <section class="section" style="background-color: #f9f9f9;">
           <div class="container">
               <div class="grid md:grid-cols-2 gap-8">
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4">
                               <i class="fas fa-bullseye fa-3x" class="text-primary"></i>
                           </div>
                           <h3 class="text-2xl font-bold mb-4">Our Mission - Technology Innovation & Digital
                               Transformation</h3>
                           <p>To empower businesses through innovative technology solutions that drive growth, enhance
                               efficiency, and create competitive advantages in the digital marketplace.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4">
                               <i class="fas fa-eye fa-3x" class="text-primary"></i>
                           </div>
                           <h3 class="text-2xl font-bold mb-4">Our Vision - Leading IT Solutions Provider</h3>
                           <p>To be the leading provider of transformative IT solutions that shape the future of
                               businesses worldwide, setting new standards for innovation, quality, and client
                               satisfaction.</p>
                       </div>
                   </div>
               </div>
           </div>
       </section>

       <!-- Core Values -->
       <section class="section">
           <div class="container">
               <div class="text-center mb-8">
                   <h3 class="section-subtitle">What We Believe</h3>
                   <h2 class="section-title">Our Core Values</h2>
               </div>
               <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-check-circle fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Excellence</h4>
                           <p class="text-center">We strive for excellence in everything we do, from code quality to
                               client service.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-lightbulb fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Innovation</h4>
                           <p class="text-center">We constantly explore new ideas and technologies to deliver
                               cutting-edge solutions.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-handshake fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Integrity</h4>
                           <p class="text-center">We operate with transparency, honesty, and ethical standards in all
                               our dealings.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-users fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Teamwork</h4>
                           <p class="text-center">We value collaboration and believe the best results come from working
                               together.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-heart fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Client Focus</h4>
                           <p class="text-center">We prioritize understanding and meeting our clients' needs above all
                               else.</p>
                       </div>
                   </div>
                   <div class="card">
                       <div class="card-body">
                           <div class="mb-4 text-center">
                               <i class="fas fa-rocket fa-3x" class="text-primary"></i>
                           </div>
                           <h4 class="text-xl font-bold mb-2 text-center">Growth Mindset</h4>
                           <p class="text-center">We embrace challenges and see failures as opportunities to learn and
                               improve.</p>
                       </div>
                   </div>
               </div>
           </div>
       </section>

       <!-- Team Section -->
       <section class="section" style="background-color: #f9f9f9;">
           <div class="container">
               <div class="text-center mb-8">
                   <h3 class="section-subtitle">Meet The Team</h3>
                   <h2 class="section-title">The People Behind Our Success</h2>
               </div>
               <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                   <!-- Team Member 1 -->
                   <div class="card">
                       <img src="{{ asset('visitor/images/teams/ceo.jpg') }}" alt="Team Member" class="w-full">
                       <div class="card-body text-center">
                           <h4 class="text-xl font-bold mb-1">Ravirajsinh Gohil</h4>
                           <p class="mb-2" class="text-primary">CEO & Founder</p>
                           <p class="mb-4 text-justify">Ravirajsinh Gohil, CEO & Founder, brings over a decade of
                               experience in the
                               IT industry. With a vision for innovation and growth, he leads Flipcode Solutions toward
                               delivering future-ready products and services that empower businesses worldwide. His
                               leadership is rooted in building strong teams and fostering long-term client
                               partnerships.
                           </p>
                           {{-- Broken placeholder links kept commented until team profile URLs are available:
                           <div class="social-icons flex justify-center gap-2">
                               <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                               <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                           </div>
                           --}}
                       </div>
                   </div>

                   <!-- Team Member 2 -->
                   <div class="card">
                       <img src="{{ asset('visitor/images/teams/cto.jpg') }}" alt="Team Member" class="w-full">
                       <div class="card-body text-center">
                           <h4 class="text-xl font-bold mb-1">Jigar Parmar</h4>
                           <p class="mb-2" class="text-primary">CTO</p>
                           <p class="mb-4 text-justify">Jigar Parmar, CTO, is the backbone of our technical vision.
                               With deep
                               expertise in software architecture, cloud solutions, and emerging technologies, he
                               ensures our projects are built on solid foundations. His forward-thinking approach keeps
                               Flipcode Solutions at the forefront of digital transformation..</p>
                           {{-- Broken placeholder links kept commented until team profile URLs are available:
                           <div class="social-icons flex justify-center gap-2">
                               <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                               <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                           </div>
                           --}}
                       </div>
                   </div>

                   <!-- Team Member 3 -->
                   <div class="card">
                       <img src="{{ asset('visitor/images/teams/rudrika.jpg') }}" alt="Team Member" class="w-full">
                       <div class="card-body text-center">
                           <h4 class="text-xl font-bold mb-1">Rudrika Dave</h4>
                           <p class="mb-2" class="text-primary">Lead Full Stack Developer</p>
                           <p class="mb-4 text-justify">Rudrika Dave, Lead Full Stack Developer, is passionate about
                               building
                               seamless, user-friendly, and efficient applications. With over five years of experience
                               across both front-end and back-end technologies, she transforms ideas into powerful
                               digital solutions. Her dedication to clean code and innovative problem-solving makes her
                               an invaluable part of the development team.</p>
                           {{-- Broken placeholder links kept commented until team profile URLs are available:
                           <div class="social-icons flex justify-center gap-2">
                               <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                               <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                           </div>
                           --}}
                       </div>
                   </div>

                   <!-- Team Member 4 -->
                   <div class="card">
                       <img src="{{ asset('visitor/images/teams/praksahjpg.jpg') }}" alt="Team Member"
                           class="w-full">
                       <div class="card-body text-center">
                           <h4 class="text-xl font-bold mb-1">Prakash Kaliya</h4>
                           <p class="mb-2" class="text-primary">Lead Mobile App Developer</p>
                           <p class="mb-4 text-justify">Prakash Kaliya, Lead Mobile App Developer, brings more than
                               seven years of mobile development expertise.
                               Skilled in both native and cross-platform technologies, including React Native and
                               Flutter, he creates high-performing, scalable, and intuitive mobile applications. His
                               leadership and commitment to clean architecture help businesses turn ideas into
                               impactful mobile experiences.
                           </p>
                           {{-- Broken placeholder links kept commented until team profile URLs are available:
                           <div class="social-icons flex justify-center gap-2">
                               <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                               <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                           </div>
                           --}}
                       </div>
                   </div>
               </div>
           </div>
       </section>

       <!-- CTA Section -->
       <section class="section"
           style="background: linear-gradient(rgba(255,102,0,0.9), rgba(255,102,0,0.7)), url('images/cta-bg.jpg') center/cover no-repeat;">
           <div class="container text-center">
               <h2 style="color: white; font-size: 2.5rem; margin-bottom: 1.5rem;">Ready to Transform Your Business?
               </h2>
               <p style="color: white; margin-bottom: 2rem; max-width: 800px; margin-left: auto; margin-right: auto;">
                   Partner with FlipCode to leverage cutting-edge technology solutions tailored to your unique business
                   needs.</p>
               <a href="{{ route('visitor.contact') }}" class="btn" class=" font-semibold"
                   style="border: white 1px solid ; color: white;">Contact Us Today</a>
           </div>
       </section>
   </main>
