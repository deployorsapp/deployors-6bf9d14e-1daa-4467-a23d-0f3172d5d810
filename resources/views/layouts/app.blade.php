<!DOCTYPE html>
  <html lang="ar" dir="rtl" data-font="ibm-plex-sans-arabic" data-font-heading="reem-kufi">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مشغل — شركة تصميم ومشاريع')</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Crect width='48' height='48' rx='10' fill='%23C4452B'/%3E%3Cpath d='M14 34h20v3H14zM14 10l20 20H14z' fill='%23F6F5F2'/%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
    @yield('content')
  </body>
  </html>