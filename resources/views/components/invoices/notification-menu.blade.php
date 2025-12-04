<script>
    const userId = "{{ Auth::id() }}";
</script>
@vite(['resources/js/app.js'])
<script src="{{ asset('build/assets/app-73e7b1bd.js') }}"></script>
<div class="dropdown nav-item main-header-notification">
    <a class="new nav-link" href="#">
    <svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg><span class=" pulse"></span></a>
    <div class="dropdown-menu">
        <div class="menu-header-content bg-primary text-right">
            <div class="d-flex">
                <h6 class="dropdown-title mb-1 tx-15 text-white font-weight-semibold">الاشعارات</h6>
               
            </div>
           
        </div>
        
        <div class="main-notification-list">
            @foreach($notifications as $notification)
          
            @endforeach
        </div>
        <div class="dropdown-footer">
            <a href="">VIEW ALL</a>
        </div>
    </div>
</div>