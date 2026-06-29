<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>LinkChat</title>
@vite(['resources/css/app.css','resources/js/app.js'])
<style>
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
body{font-family:'Segoe UI',system-ui,sans-serif;margin:0;background:#0a0f1a;color:#edf2f7}
.scr::-webkit-scrollbar{width:5px}.scr::-webkit-scrollbar-thumb{background:#2d3748;border-radius:4px}
.bbl-s{border-radius:18px 18px 4px 18px}.bbl-r{border-radius:18px 18px 18px 4px}
@keyframes up{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}.up{animation:up .15s ease}
</style>
</head>
<body>
<div x-data="App()" x-init="start()" class="h-[100dvh] flex">
<!-- ===== SIDEBAR ===== -->
<aside x-show="showSidebar" class="w-full md:w-[380px] h-full flex flex-col bg-[#0f172a] border-r border-[#1e293b] shrink-0">
  <!-- Header -->
  <div class="h-[60px] bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] flex items-center justify-between px-4 shrink-0">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-white/20 backdrop-blur flex items-center justify-center text-white font-bold text-sm">{{ strtoupper(mb_substr(Auth::user()->name,0,1)) }}</div>
      <span class="text-white text-[14px] font-semibold">{{ Auth::user()->name }}</span>
    </div>
    <div class="flex items-center gap-3 text-white/80">
      <button @click="panel='add'" title="Tambah Kontak"><svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg></button>
      <button @click="panel='grp'" title="Buat Grup"><svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
      <div x-data="{o:false}" class="relative">
        <button @click="o=!o"><svg class="w-[22px] h-[22px]" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg></button>
        <div x-show="o" @click.away="o=false" class="absolute right-0 top-10 bg-[#1e293b] rounded-xl shadow-2xl py-2 w-44 z-50 text-[14px] border border-[#334155]">
          <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 hover:bg-[#334155] rounded-lg mx-1">Profil</a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full text-left px-4 py-2.5 hover:bg-[#334155] rounded-lg mx-1">Keluar</button></form>
        </div>
      </div>
    </div>
  </div>
  <!-- Search -->
  <div class="px-3 py-2 shrink-0">
    <div class="relative"><svg class="w-4 h-4 text-[#64748b] absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <input x-model="q" placeholder="Cari chat..." class="w-full bg-[#1e293b] text-[13px] text-[#e2e8f0] rounded-full pl-10 pr-4 py-[8px] border-0 focus:ring-2 focus:ring-[#0ea5e9]/50 placeholder-[#64748b]"></div>
  </div>
  <!-- Tabs -->
  <div class="flex gap-2 px-4 pb-2 shrink-0">
    <button @click="tab='c'" class="px-4 py-[5px] rounded-full text-[12px] font-medium transition" :class="tab=='c'?'bg-[#0ea5e9] text-white shadow-lg shadow-[#0ea5e9]/30':'bg-[#1e293b] text-[#94a3b8] hover:text-white'">Chats</button>
    <button @click="tab='g'" class="px-4 py-[5px] rounded-full text-[12px] font-medium transition" :class="tab=='g'?'bg-[#0ea5e9] text-white shadow-lg shadow-[#0ea5e9]/30':'bg-[#1e293b] text-[#94a3b8] hover:text-white'">Grup</button>
  </div>
  <!-- Chat/Group List -->
  <div class="flex-1 overflow-y-auto scr">
    <div x-show="loading" class="flex justify-center py-8"><div class="w-5 h-5 border-2 border-[#0ea5e9] border-t-transparent rounded-full animate-spin"></div></div>
    <!-- Contacts -->
    <div x-show="tab=='c'&&!loading">
      <div x-show="filtered.length==0" class="text-center py-12 text-[#64748b] text-sm">Belum ada kontak<br><button @click="panel='add'" class="text-[#0ea5e9] mt-2 font-medium">+ Tambah Kontak</button></div>
      <template x-for="c in filtered" :key="c.id">
        <div @click="openChat(c,'p')" class="flex items-center gap-3 px-4 py-3 cursor-pointer rounded-xl mx-2 mb-[2px] transition" :class="active&&active.id==c.id&&mode=='p'?'bg-[#1e293b]':'hover:bg-[#1e293b]/60'">
          <div class="w-[48px] h-[48px] rounded-full bg-gradient-to-br from-[#0ea5e9] to-[#6366f1] flex items-center justify-center text-white text-lg font-semibold shrink-0 relative shadow-lg shadow-[#0ea5e9]/20">
            <span x-text="c.name[0].toUpperCase()"></span>
            <span x-show="c.online" class="absolute bottom-0 right-0 w-3 h-3 bg-[#22c55e] rounded-full border-2 border-[#0f172a]"></span>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex justify-between items-baseline"><span class="text-[15px] font-medium truncate" x-text="c.name"></span><span class="text-[11px] shrink-0 ml-2" :class="c.unread_count?'text-[#0ea5e9]':'text-[#64748b]'" x-text="c.last_message_time||''"></span></div>
            <div class="flex justify-between items-center mt-[2px]"><span class="text-[13px] text-[#94a3b8] truncate" x-text="c.last_message||'Ketuk untuk chat'"></span><span x-show="c.unread_count>0" class="bg-[#0ea5e9] text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center shrink-0 shadow shadow-[#0ea5e9]/40" x-text="c.unread_count"></span></div>
          </div>
        </div>
      </template>
    </div>
    <!-- Groups -->
    <div x-show="tab=='g'&&!loading">
      <div x-show="groups.length==0" class="text-center py-12 text-[#64748b] text-sm">Belum ada grup<br><button @click="panel='grp'" class="text-[#0ea5e9] mt-2 font-medium">+ Buat Grup</button></div>
      <template x-for="g in groups" :key="g.id">
        <div @click="openChat(g,'g')" class="flex items-center gap-3 px-4 py-3 cursor-pointer rounded-xl mx-2 mb-[2px] transition" :class="active&&active.id==g.id&&mode=='g'?'bg-[#1e293b]':'hover:bg-[#1e293b]/60'">
          <div class="w-[48px] h-[48px] rounded-full bg-gradient-to-br from-[#8b5cf6] to-[#0ea5e9] flex items-center justify-center text-white shrink-0 shadow-lg shadow-[#8b5cf6]/20"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div>
          <div class="flex-1 min-w-0">
            <div class="flex justify-between"><span class="text-[15px] font-medium truncate" x-text="g.name"></span><span class="text-[11px] text-[#64748b]" x-text="g.last_message_time||''"></span></div>
            <span class="text-[13px] text-[#94a3b8] truncate block mt-[2px]" x-text="g.last_message||(g.member_count+' anggota')"></span>
          </div>
        </div>
      </template>
    </div>
  </div>
</aside>
<!-- ===== RIGHT PANEL ===== -->
<main x-show="showRight" class="flex-1 flex flex-col h-full bg-[#0a0f1a]">
  <!-- Add Contact -->
  <div x-show="panel=='add'" class="flex-1 flex flex-col bg-[#0f172a]">
    <div class="h-[60px] bg-[#1e293b] flex items-center gap-3 px-4 shrink-0"><button @click="panel=null" class="text-[#94a3b8]"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></button><span class="text-[17px] font-semibold">Kontak Baru</span></div>
    <div class="flex-1 flex items-start justify-center pt-12 px-4">
      <div class="w-full max-w-sm">
        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#0ea5e9] to-[#6366f1] flex items-center justify-center shadow-xl shadow-[#0ea5e9]/30"><svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg></div>
        <p class="text-[#94a3b8] text-center text-[14px] mb-6">Masukkan nomor HP yang terdaftar di LinkChat</p>
        <input x-model="addPhone" type="tel" placeholder="08xxxxxxxxxx" class="w-full bg-[#1e293b] text-[#e2e8f0] rounded-xl px-4 py-3 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] mb-3">
        <input x-model="addNick" type="text" placeholder="Simpan sebagai (opsional)" class="w-full bg-[#1e293b] text-[#e2e8f0] rounded-xl px-4 py-3 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] mb-5">
        <button @click="doAddContact()" :disabled="!addPhone.trim()" class="w-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] hover:from-[#0284c7] hover:to-[#1d4ed8] disabled:opacity-40 text-white font-semibold py-3 rounded-xl shadow-lg shadow-[#0ea5e9]/25 transition">Simpan Kontak</button>
        <p x-show="addMsg" class="mt-4 text-center text-[14px]" :class="addErr?'text-red-400':'text-[#0ea5e9]'" x-text="addMsg"></p>
      </div>
    </div>
  </div>
  <!-- New Group -->
  <div x-show="panel=='grp'" class="flex-1 flex flex-col bg-[#0f172a]">
    <div class="h-[60px] bg-[#1e293b] flex items-center gap-3 px-4 shrink-0"><button @click="panel=null" class="text-[#94a3b8]"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></button><span class="text-[17px] font-semibold">Grup Baru</span></div>
    <div class="flex-1 flex items-start justify-center pt-12 px-4">
      <div class="w-full max-w-sm">
        <input x-model="grpName" placeholder="Nama grup" class="w-full bg-[#1e293b] text-[#e2e8f0] rounded-xl px-4 py-3 text-[14px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/50 focus:border-[#0ea5e9] placeholder-[#64748b] mb-4">
        <p class="text-[#94a3b8] text-[13px] mb-2">Pilih anggota:</p>
        <div class="max-h-48 overflow-y-auto scr space-y-1 mb-5">
          <template x-for="c in contacts" :key="'gm'+c.id"><label class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#1e293b] cursor-pointer border border-transparent hover:border-[#334155]"><input type="checkbox" :value="c.id" x-model="grpMem" class="w-[18px] h-[18px] rounded bg-[#1e293b] border-[#475569] text-[#0ea5e9] focus:ring-[#0ea5e9]"><span class="text-[14px]" x-text="c.name"></span></label></template>
          <p x-show="contacts.length==0" class="text-[#64748b] text-sm px-3">Tambahkan kontak dulu</p>
        </div>
        <button @click="doCreateGroup()" :disabled="!grpName.trim()||grpMem.length==0" class="w-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] hover:from-[#0284c7] hover:to-[#1d4ed8] disabled:opacity-40 text-white font-semibold py-3 rounded-xl shadow-lg shadow-[#0ea5e9]/25 transition">Buat Grup</button>
        <p x-show="grpMsg" class="mt-4 text-center text-[14px] text-[#0ea5e9]" x-text="grpMsg"></p>
      </div>
    </div>
  </div>
  <!-- Contact Profile Panel -->
  <div x-show="panel=='profile'" class="flex-1 flex flex-col bg-[#0f172a]">
    <div class="h-[60px] bg-[#1e293b] flex items-center gap-3 px-4 shrink-0"><button @click="panel=null" class="text-[#94a3b8]"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></button><span class="text-[17px] font-semibold">Info Kontak</span></div>
    <div class="flex-1 flex flex-col items-center pt-10 px-4">
      <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#0ea5e9] to-[#6366f1] flex items-center justify-center text-white text-[36px] font-bold shadow-xl shadow-[#0ea5e9]/30 mb-4" x-text="profileData?.name?.[0]?.toUpperCase()||'?'"></div>
      <h3 class="text-[20px] font-semibold" x-text="profileData?.name||''"></h3>
      <p class="text-[#64748b] text-[14px] mt-1" x-text="profileData?.phone||''"></p>
      <span class="inline-flex items-center gap-1.5 mt-2 text-[12px] px-3 py-1 rounded-full" :class="profileData?.online?'bg-[#22c55e]/10 text-[#22c55e]':'bg-[#64748b]/10 text-[#64748b]'"><span class="w-2 h-2 rounded-full" :class="profileData?.online?'bg-[#22c55e]':'bg-[#64748b]'"></span><span x-text="profileData?.online?'Online':(profileData?.last_seen||'Offline')"></span></span>

      <div class="w-full max-w-sm mt-8 space-y-3">
        <div class="bg-[#1e293b] rounded-xl p-4 border border-[#334155]">
          <p class="text-[12px] text-[#64748b] mb-1">Tentang</p>
          <p class="text-[14px]" x-text="profileData?.about||'-'"></p>
        </div>
        <div class="bg-[#1e293b] rounded-xl p-4 border border-[#334155]">
          <p class="text-[12px] text-[#64748b] mb-1">Nomor Telepon</p>
          <p class="text-[14px]" x-text="profileData?.phone||'-'"></p>
        </div>
        <div class="bg-[#1e293b] rounded-xl p-4 border border-[#334155]">
          <p class="text-[12px] text-[#64748b] mb-1">Bergabung</p>
          <p class="text-[14px]" x-text="profileData?.joined||'-'"></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Empty State -->
  <div x-show="!panel&&!active" class="flex-1 flex items-center justify-center bg-[#0f172a]">
    <div class="text-center px-6">
      <div class="w-44 h-44 mx-auto mb-6 rounded-full bg-gradient-to-br from-[#0ea5e9]/10 to-[#6366f1]/10 flex items-center justify-center border border-[#1e293b]"><svg class="w-20 h-20 text-[#0ea5e9]/40" fill="none" stroke="currentColor" stroke-width="0.8" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></div>
      <h2 class="text-[28px] font-light bg-gradient-to-r from-[#0ea5e9] to-[#6366f1] bg-clip-text text-transparent">LinkChat</h2>
      <p class="text-[#64748b] text-[14px] mt-2">Kirim pesan, stiker, dan panggilan<br>secara real-time</p>
      <p class="text-[#475569] text-[12px] mt-4">Login: {{ Auth::user()->name }}</p>
    </div>
  </div>

  <!-- Active Chat -->
  <template x-if="active&&!panel">
    <div class="flex-1 flex flex-col h-full">
      <!-- Chat Header with Call buttons -->
      <div class="h-[60px] bg-[#1e293b] flex items-center gap-3 px-3 shrink-0 border-b border-[#334155]">
        <button @click="closeChat()" class="md:hidden text-[#94a3b8] mr-1"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg></button>
        <div @click="mode=='p'&&viewProfile()" class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold shrink-0 shadow-lg cursor-pointer" :class="mode=='g'?'bg-gradient-to-br from-[#8b5cf6] to-[#0ea5e9]':'bg-gradient-to-br from-[#0ea5e9] to-[#6366f1]'"><span x-text="active.name[0].toUpperCase()"></span></div>
        <div @click="mode=='p'&&viewProfile()" class="flex-1 min-w-0 cursor-pointer"><h3 class="text-[16px] font-semibold truncate" x-text="active.name"></h3><p class="text-[12px]" :class="active.online?'text-[#22c55e]':'text-[#64748b]'" x-text="mode=='g'?(active.member_count+' anggota'):(active.online?'online':'offline')"></p></div>
        <!-- CALL & MENU -->
        <div class="flex items-center gap-1">
          <button @click="alert('Fitur voice call akan segera hadir!')" class="w-9 h-9 rounded-full hover:bg-[#334155] flex items-center justify-center text-[#0ea5e9] transition" title="Voice Call"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></button>
          <button @click="alert('Fitur video call akan segera hadir!')" class="w-9 h-9 rounded-full hover:bg-[#334155] flex items-center justify-center text-[#0ea5e9] transition" title="Video Call"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></button>
          <div x-data="{cm:false}" class="relative">
            <button @click="cm=!cm" class="w-9 h-9 rounded-full hover:bg-[#334155] flex items-center justify-center text-[#94a3b8] transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg></button>
            <div x-show="cm" @click.away="cm=false" class="absolute right-0 top-10 bg-[#1e293b] border border-[#334155] rounded-xl shadow-2xl py-2 w-48 z-50 text-[14px]">
              <button @click="viewProfile();cm=false" x-show="mode=='p'" class="w-full text-left px-4 py-2.5 hover:bg-[#334155] flex items-center gap-3"><svg class="w-4 h-4 text-[#94a3b8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>Lihat Profil</button>
              <button @click="doDeleteChat();cm=false" class="w-full text-left px-4 py-2.5 hover:bg-[#334155] flex items-center gap-3 text-[#ef4444]"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Hapus Chat</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Messages Area -->
      <div x-ref="msgbox" class="flex-1 overflow-y-auto scr px-[4%] md:px-[7%] py-3 bg-[#0a0f1a]">
        <div x-show="msgLoading" class="flex justify-center py-8"><div class="w-5 h-5 border-2 border-[#0ea5e9] border-t-transparent rounded-full animate-spin"></div></div>
        <template x-for="m in messages" :key="m.id">
          <div class="mb-[3px] up" :class="m.is_mine?'flex justify-end':'flex justify-start'">
            <div :class="m.is_mine?'bbl-s bg-gradient-to-br from-[#0ea5e9] to-[#2563eb] text-white':'bbl-r bg-[#1e293b] text-[#e2e8f0]'" class="max-w-[80%] md:max-w-[60%] px-3 pt-[6px] pb-1 shadow-sm">
              <p x-show="mode=='g'&&!m.is_mine" class="text-[11px] text-[#38bdf8] font-semibold mb-[2px]" x-text="m.sender_name||''"></p>
              <span x-show="m.type=='sticker'" class="text-[44px] block text-center py-1" x-text="m.message"></span>
              <span x-show="m.type!='sticker'" class="text-[14.2px] leading-[20px] whitespace-pre-wrap break-words" x-text="m.message"></span>
              <span class="flex items-center justify-end gap-[3px] mt-[2px]">
                <span class="text-[10px]" :class="m.is_mine?'text-white/60':'text-[#64748b]'" x-text="m.time"></span>
                <svg x-show="m.is_mine&&mode=='p'" class="w-[15px] h-[11px]" :class="m.read_at?'text-[#7dd3fc]':'text-white/40'" fill="currentColor" viewBox="0 0 16 11"><path d="M11.07.66L4.89 6.84 2.41 4.37 1 5.78l3.89 3.89L12.48 2.07z"/><path x-show="m.read_at" d="M14.07.66L7.89 6.84 6.78 5.73 5.37 7.14l2.52 2.53L15.48 2.07z"/></svg>
              </span>
            </div>
          </div>
        </template>
        <div x-show="!msgLoading&&messages.length==0" class="flex justify-center items-center h-full"><span class="bg-[#1e293b] text-[#64748b] text-[13px] px-4 py-2 rounded-full border border-[#334155]">Kirim pesan pertamamu! 💬</span></div>
      </div>
      <!-- Sticker Panel -->
      <div x-show="stickerOpen" class="bg-[#1e293b] border-t border-[#334155] px-3 py-3 shrink-0">
        <div class="grid grid-cols-8 gap-1"><template x-for="s in stickers" :key="s.id"><button @click="doSendSticker(s.emoji)" class="h-10 text-[24px] rounded-lg hover:bg-[#334155] flex items-center justify-center transition" x-text="s.emoji"></button></template></div>
      </div>
      <!-- Input Bar -->
      <div class="h-[62px] bg-[#1e293b] flex items-center gap-2 px-3 shrink-0 border-t border-[#334155]">
        <button @click="stickerOpen=!stickerOpen" class="w-10 h-10 rounded-full hover:bg-[#334155] flex items-center justify-center shrink-0 transition" :class="stickerOpen?'text-[#0ea5e9]':'text-[#64748b]'"><svg class="w-[24px] h-[24px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg></button>
        <input x-model="text" @keydown.enter="doSend()" :disabled="sending" placeholder="Ketik pesan..." class="flex-1 min-w-0 bg-[#0f172a] text-[#e2e8f0] text-[15px] rounded-full px-5 py-[9px] border border-[#334155] focus:ring-2 focus:ring-[#0ea5e9]/40 focus:border-[#0ea5e9] placeholder-[#64748b] transition">
        <button @click="doSend()" class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 transition" :class="text.trim()?'bg-[#0ea5e9] text-white shadow-lg shadow-[#0ea5e9]/30 hover:bg-[#0284c7]':'text-[#64748b] hover:bg-[#334155]'"><svg x-show="text.trim()" class="w-5 h-5 ml-[2px]" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg><svg x-show="!text.trim()" class="w-[24px] h-[24px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m-4 0h8m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg></button>
      </div>
    </div>
  </template>
</main>
</div>
<script>
function App(){return{
  contacts:[],groups:[],messages:[],stickers:[],
  active:null,mode:null,text:'',q:'',tab:'c',panel:null,
  loading:true,msgLoading:false,sending:false,stickerOpen:false,
  mobile:innerWidth<768,
  addPhone:'',addNick:'',addMsg:'',addErr:false,
  grpName:'',grpMem:[],grpMsg:'',
  _pm:null,_pc:null,
  get showSidebar(){return !this.mobile||(!this.active&&!this.panel)},
  get showRight(){return !this.mobile||this.active||this.panel},
  get filtered(){if(!this.q)return this.contacts;let s=this.q.toLowerCase();return this.contacts.filter(c=>c.name.toLowerCase().includes(s)||(c.phone||'').includes(s))},
  csrf:'{{csrf_token()}}',uid:{{Auth::id()}},
  H(){return{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}},
  HP(){return{...this.H(),'Content-Type':'application/json','X-CSRF-TOKEN':this.csrf}},

  async start(){
    addEventListener('resize',()=>this.mobile=innerWidth<768);
    await Promise.all([this.lc(),this.lg(),this.ls()]);
    if(window.Echo){try{window.Echo.private('chat.'+this.uid).listen('MessageSent',e=>this.onRT(e))}catch(e){}}
    this._pc=setInterval(()=>{this.lc(1);this.lg(1)},3000);
    setInterval(()=>fetch('/chat/heartbeat',{method:'POST',headers:this.HP()}),25000);
  },
  async lc(s){if(!s)this.loading=true;try{let r=await fetch('/contacts',{headers:this.H()});if(r.ok)this.contacts=await r.json()}catch(e){}if(!s)this.loading=false},
  async lg(s){try{let r=await fetch('/groups',{headers:this.H()});if(r.ok)this.groups=await r.json()}catch(e){}},
  async ls(){try{let r=await fetch('/chat/stickers',{headers:this.H()});if(r.ok)this.stickers=await r.json()}catch(e){}},

  async doAddContact(){
    this.addMsg='';this.addErr=false;
    try{let r=await fetch('/contacts',{method:'POST',headers:this.HP(),body:JSON.stringify({phone:this.addPhone,nickname:this.addNick||null})});let d=await r.json();
      if(r.ok){this.addMsg=d.name+' berhasil disimpan!';this.addPhone='';this.addNick='';this.lc(1)}
      else{this.addMsg=d.error||'Gagal';this.addErr=true}
    }catch(e){this.addMsg='Koneksi gagal';this.addErr=true}
  },
  async doCreateGroup(){
    this.grpMsg='';
    try{let r=await fetch('/groups',{method:'POST',headers:this.HP(),body:JSON.stringify({name:this.grpName,members:this.grpMem})});
      if(r.ok){this.grpMsg='Grup dibuat!';this.grpName='';this.grpMem=[];this.lg(1);setTimeout(()=>{this.panel=null;this.tab='g'},800)}
    }catch(e){this.grpMsg='Gagal'}
  },
  async openChat(item,type){
    this.active=item;this.mode=type;this.panel=null;this.stickerOpen=false;this.messages=[];this.msgLoading=true;this.stopPoll();
    let url=type=='p'?'/chat/messages/'+item.id:'/groups/'+item.id+'/messages';
    try{let r=await fetch(url,{headers:this.H()});if(r.ok)this.messages=await r.json();
      if(type=='p'){let i=this.contacts.findIndex(c=>c.id==item.id);if(i>-1)this.contacts[i].unread_count=0}
    }catch(e){}
    this.msgLoading=false;this.$nextTick(()=>this.scroll());
    this._pm=setInterval(()=>this.poll(),1500);
  },
  closeChat(){this.active=null;this.mode=null;this.stopPoll()},
  stopPoll(){if(this._pm){clearInterval(this._pm);this._pm=null}},

  async poll(){
    if(!this.active)return;
    let url=this.mode=='p'?'/chat/messages/'+this.active.id:'/groups/'+this.active.id+'/messages';
    try{let r=await fetch(url,{headers:this.H()});if(r.ok){let d=await r.json();
      if(d.length!=this.messages.length){this.messages=d;this.$nextTick(()=>this.scroll())}
      else if(this.mode=='p'){for(let i=0;i<d.length;i++)if(d[i].read_at&&!this.messages[i].read_at)this.messages[i].read_at=d[i].read_at}
    }}catch(e){}
  },

  async doSend(){
    let t=this.text.trim();if(!t||this.sending)return;this.sending=true;this.text='';
    let url=this.mode=='g'?'/groups/'+this.active.id+'/send':'/chat/send';
    let body=this.mode=='g'?{message:t,type:'text'}:{receiver_id:this.active.id,message:t,type:'text'};
    try{let r=await fetch(url,{method:'POST',headers:this.HP(),body:JSON.stringify(body)});
      if(r.ok){let m=await r.json();this.messages.push(m);this.$nextTick(()=>this.scroll())}else this.text=t
    }catch(e){this.text=t}this.sending=false;
  },

  async doSendSticker(emoji){
    this.stickerOpen=false;
    let url=this.mode=='g'?'/groups/'+this.active.id+'/send':'/chat/send';
    let body=this.mode=='g'?{message:emoji,type:'sticker'}:{receiver_id:this.active.id,message:emoji,type:'sticker'};
    try{let r=await fetch(url,{method:'POST',headers:this.HP(),body:JSON.stringify(body)});
      if(r.ok){let m=await r.json();this.messages.push(m);this.$nextTick(()=>this.scroll())}
    }catch(e){}
  },

  onRT(e){
    if(this.active&&this.mode=='p'&&this.active.id==e.sender_id){this.messages.push(e);this.$nextTick(()=>this.scroll());fetch('/chat/read/'+e.sender_id,{method:'POST',headers:this.HP()})}
    else{let i=this.contacts.findIndex(c=>c.id==e.sender_id);if(i>-1){this.contacts[i].unread_count=(this.contacts[i].unread_count||0)+1;this.contacts[i].last_message=e.message;this.contacts[i].last_message_time=e.time}}
  },
  scroll(){let b=this.$refs.msgbox;if(b)b.scrollTop=b.scrollHeight}
}}
</script>
</body>
</html>
