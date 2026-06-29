<x-guest-layout>
    <h2 class="text-[20px] font-semibold text-center mb-1">Buat Akun</h2>
    <p class="text-[#64748b] text-[13px] text-center mb-6">Daftar dengan nomor HP untuk mulai chatting</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Nama Lengkap</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama kamu" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-[12px]" />
        </div>

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Nomor HP</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
            <x-input-error :messages="$errors->get('phone')" class="mt-1.5 text-[12px]" />
        </div>

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Password</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <input type="password" name="password" required placeholder="Min. 6 karakter" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[12px]" />
        </div>

        <div>
            <label class="block text-[12px] text-[#94a3b8] mb-1.5 font-medium">Ulangi Password</label>
            <div class="relative">
                <svg class="w-5 h-5 text-[#64748b] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <input type="password" name="password_confirmation" required placeholder="Ketik ulang password" class="w-full bg-[#1e293b] text-[#e2e8f0] pl-11 pr-4 py-3 rounded-xl text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] text-white font-semibold py-3 rounded-xl shadow-lg shadow-[#0ea5e9]/25 hover:from-[#0284c7] hover:to-[#1d4ed8] transition active:scale-[0.98]">Daftar</button>
    </form>

    <p class="text-center mt-6 text-[13px] text-[#64748b]">Sudah punya akun? <a href="{{ route('login') }}" class="text-[#0ea5e9] font-semibold hover:text-[#38bdf8]">Masuk</a></p>
</x-guest-layout>
