 <aside class="sidebar">
     <div class="sidebar-header">
         <img src="{{ asset('images/logo.png') }}" alt="Admin Logo">
     </div>

     <div class="sidebar-menu">
         <ul>
             <li>
                 <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                     <i class="fas fa-tachometer-alt"></i> Dashboard
                 </a>
             </li>

             <li>
                 <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">
                     <i class="fas fa-blog"></i> Blog
                 </a>
             </li>

             <li>
                 <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                     <i class="fas fa-project-diagram"></i> Projects
                 </a>
             </li>

             <li>
                 <a href="{{ route('service.index') }}" class="{{ request()->routeIs('service.*') ? 'active' : '' }}">
                     <i class="fa fa-cog"></i> Services
                 </a>
             </li>
             <li>
                 <a href="{{ route('technology.index') }}"
                     class="{{ request()->routeIs('technology.*') ? 'active' : '' }}">
                     <i class="fa fa-code"></i> Technologies
                 </a>
             </li>
             <li>
                 <a href="{{ route('career.index') }}" class="{{ request()->routeIs('career.*') ? 'active' : '' }}">
                     <i class="fa fa-briefcase"></i> Career
                 </a>
             </li>

             {{--
             <li>
                 <a href="#">
                     <i class="fas fa-newspaper"></i> Newsletter
                 </a>
             </li> --}}

             <li>
                 <a href="javascript:void(0)" id="logout">
                     <i class="fas fa-sign-out-alt"></i> Logout
                 </a>
             </li>
             <!-- Hidden logout form (Laravel default) -->
             <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none;">
                 @csrf
             </form>
         </ul>
     </div>
 </aside>
 <script>
     document.addEventListener("DOMContentLoaded", () => {
         const logoutBtn = document.getElementById("logout");
         const logoutForm = document.getElementById("logout-form");
         if (!logoutBtn || !logoutForm) return;

         logoutBtn.addEventListener("click", function(e) {
             e.preventDefault();

             Swal.fire({
                 title: 'Are you sure?',
                 text: "You want to logout?",
                 icon: 'warning',
                 showCancelButton: true,
                 confirmButtonText: 'Yes, Logout'
             }).then((result) => {
                 if (result.isConfirmed) {
                     // show toast
                     Swal.fire({
                         icon: 'success',
                         title: 'Logged out successfully!',
                         showConfirmButton: false,
                         timer: 1200,
                         toast: true,
                         position: 'top-end'
                     });
                     setTimeout(() => {
                         logoutForm
                             .submit();
                     }, 1200);
                 }
             });
         });
     });
 </script>
