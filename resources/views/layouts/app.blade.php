<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Attendance')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Training Attendance</a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="{{ route('participants.index') }}">Participants</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('sessions.index') }}">Sessions</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('coordinators.index') }}">Coordinators</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Reports</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('accounts.index') }}">Accounts</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('attendances.index') }}">Attendances</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admins.index') }}">Admins</a></li>
          </ul>
        </div>
      </div>
    </nav>

    @include('partials.flash')

    <main>
      @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
 </html>
