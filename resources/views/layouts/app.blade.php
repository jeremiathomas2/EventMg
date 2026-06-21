<!DOCTYPE html>
<html lang="en">
<head>
    <script>
    // Set mode as early as possible to prevent flash
    (function() {
      try {
        const savedMode = localStorage.getItem('semcts_mode');
        document.documentElement.className = '';
        if (savedMode) {
          document.documentElement.setAttribute('data-mode', savedMode);
        } else {
          document.documentElement.setAttribute('data-mode', 'dark');
        }
      } catch (e) {
        document.documentElement.setAttribute('data-mode', 'dark');
      }
    })();
  </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SEMCTS — Smart Event Management & Contribution Tracking')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,500&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div id="app-root">
        @yield('content')
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>