<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-[20px] font-semibold text-center mb-1">Selamat Datang</h2>
    <p class="text-[#64748b] text-[13px] text-center mb-6">Masuk dengan nomor HP kamu</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Nomor HP</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <input type="tel" name="phone" value="{{ old('phone') }}" required autofocus placeholder="08xxxxxxxxxx" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5 text-[12px]" />
        </div>

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Password</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <input type="password" name="password" required placeholder="Masukkan password" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[12px]" />
        </div>

        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-[#1e293b] border-[#475569] text-[#0ea5e9] focus:ring-[#0ea5e9]">
            <span class="text-[13px] text-[#94a3b8]">Ingat saya</span>
        </label>

        <button type="submit" class="w-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] text-white font-semibold py-3 rounded-xl shadow-lg shadow-[#0ea5e9]/25 hover:from-[#0284c7] hover:to-[#1d4ed8] transition active:scale-[0.98]">Masuk</button>
    </form>

    <p class="text-center mt-6 text-[13px] text-[#64748b]">Belum punya akun? <a href="{{ route('register') }}" class="text-[#0ea5e9] font-semibold hover:text-[#38bdf8]">Daftar</a></p>
</x-guest-layout>
