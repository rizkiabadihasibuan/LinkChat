<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>LinkChat</title>
@vite(['resources/css/app.css','resources/js/app.js'])
<style>body{font-family:'Segoe UI',system-ui,sans-serif;margin:0;background:#0a0f1a;color:#edf2f7}</style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center px-4 py-8">

<!-- Background glow -->
<div class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-[#0ea5e9]/5 rounded-full blur-[120px] pointer-events-none"></div>

<!-- Logo -->
<div class="relative flex flex-col items-center mb-8">
  <div class="w-16 h-16 bg-gradient-to-br from-[#0ea5e9] to-[#6366f1] rounded-2xl flex items-center justify-center shadow-xl shadow-[#0ea5e9]/25 mb-3">
    <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
  </div>
  <h1 class="text-[26px] font-bold bg-gradient-to-r from-[#0ea5e9] to-[#818cf8] bg-clip-text text-transparent">LinkChat</h1>
  <p class="text-[#64748b] text-[13px] mt-1">Real-time messaging</p>
</div>

<!-- Card -->
<div class="relative w-full max-w-[400px] bg-[#0f172a] rounded-2xl p-7 shadow-2xl border border-[#1e293b]">
  {{ $slot }}
</div>

<p class="mt-8 text-[11px] text-[#475569]">&copy; {{ date('Y') }} LinkChat &middot; Secure Messaging</p>
</body>
</html>
