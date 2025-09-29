<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">لوحة الوظائف</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">تسجيل دخول</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">تسجيل جديد</a></li>
        @endguest

        @auth
          @if(auth()->user()->isEmployer())
            <li class="nav-item"><a class="nav-link" href="{{ route('jobs.create') }}">إضافة وظيفة</a></li>
          @endif

          @if(auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.jobs.pending') }}">وظائف قيد المراجعة</a></li>
          @endif

          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-link nav-link" type="submit">تسجيل خروج</button>
            </form>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
