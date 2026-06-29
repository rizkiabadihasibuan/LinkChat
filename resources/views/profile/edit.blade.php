<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Profil - LinkChat</title>
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
body{font-family:'Segoe UI',system-ui,sans-serif;margin:0;background:#0a0f1a;color:#edf2f7}
</style>
</head>
<body class="min-h-screen">
<!-- Header -->
<div class="bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] px-4 py-4 flex items-center gap-3">
  <a href="{{ route('chat') }}" class="text-white/80 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></a>
  <h1 class="text-white text-[18px] font-semibold">Profil</h1>
</div>

<div class="max-w-lg mx-auto px-4 py-8">

  <!-- Avatar -->
  <div class="flex flex-col items-center mb-8">
    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#0ea5e9] to-[#6366f1] flex items-center justify-center text-white text-[36px] font-bold shadow-xl shadow-[#0ea5e9]/30 mb-3">
      {{ strtoupper(mb_substr($user->name, 0, 1)) }}
    </div>
    <h2 class="text-[20px] font-semibold">{{ $user->name }}</h2>
    <p class="text-[#64748b] text-[14px] mt-1">{{ $user->phone ?? '-' }}</p>
    <p class="text-[#94a3b8] text-[13px] mt-1">{{ $user->about ?? 'Hey there! I am using LinkChat' }}</p>
  </div>

  <!-- Update Profile -->
  <form method="POST" action="{{ route('profile.update') }}" class="mb-8">
    @csrf @method('patch')
    <div class="bg-[#1e293b] rounded-2xl p-5 border border-[#334155] space-y-4">
      <h3 class="text-[16px] font-semibold text-[#0ea5e9] mb-2">Informasi Akun</h3>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
        @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Nomor HP</label>
        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
        @error('phone')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Tentang</label>
        <input type="text" name="about" value="{{ old('about', $user->about) }}" placeholder="Hey there! I am using LinkChat" class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b]">
      </div>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
      </div>

      <button type="submit" class="w-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] text-white font-semibold py-2.5 rounded-xl shadow-lg shadow-[#0ea5e9]/25 hover:from-[#0284c7] hover:to-[#1d4ed8] transition">Simpan Perubahan</button>
      @if(session('status') === 'profile-updated')<p class="text-[#0ea5e9] text-sm text-center mt-2">Profil berhasil diperbarui!</p>@endif
    </div>
  </form>
  <!-- Change Password -->
  <form method="POST" action="{{ route('password.update') }}" class="mb-8">
    @csrf @method('put')
    <div class="bg-[#1e293b] rounded-2xl p-5 border border-[#334155] space-y-4">
      <h3 class="text-[16px] font-semibold text-[#0ea5e9] mb-2">Ganti Password</h3>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Password Lama</label>
        <input type="password" name="current_password" required class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
        @error('current_password', 'updatePassword')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Password Baru</label>
        <input type="password" name="password" required class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
        @error('password', 'updatePassword')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-[12px] text-[#94a3b8] mb-1">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required class="w-full bg-[#0f172a] text-[#e2e8f0] rounded-xl px-4 py-2.5 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9]">
      </div>

      <button type="submit" class="w-full bg-[#1e293b] border border-[#0ea5e9] text-[#0ea5e9] font-semibold py-2.5 rounded-xl hover:bg-[#0ea5e9] hover:text-white transition">Ganti Password</button>
      @if(session('status') === 'password-updated')<p class="text-[#0ea5e9] text-sm text-center mt-2">Password berhasil diganti!</p>@endif
    </div>
  </form>

  <!-- Logout / Delete -->
  <div class="bg-[#1e293b] rounded-2xl p-5 border border-[#334155] space-y-3">
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="w-full bg-[#1e293b] border border-[#ef4444] text-[#ef4444] font-semibold py-2.5 rounded-xl hover:bg-[#ef4444] hover:text-white transition">Keluar dari Akun</button>
    </form>
  </div>

  <p class="text-center text-[#475569] text-[12px] mt-6">LinkChat v1.0 &middot; {{ Auth::user()->phone }}</p>
</div>
</body>
</html>
