@php
$home = route('catalog.index');
$main = ['Beranda' => $home, 'Katalog' => $home.'#katalog', 'Kategori' => $home.'#kategori', 'Cara Menyewa' => $home.'#cara-menyewa', 'Tentang Kami' => $home.'#tentang', 'Kontak' => '#kontak'];
$acct = [];
if (auth()->check()) {
    $acct['Pesanan Saya'] = route('rentals.index');
    if (auth()->user()->role === 'vendor') { $acct['Produk Saya'] = route('vendor.produk.index'); $acct['Pesanan Masuk'] = route('vendor.rentals.index'); }
    else { $acct['Sewakan Perlengkapan'] = route('vendor.register'); }
}
$cta = $home.'#katalog';
@endphp
<!doctype html><html lang="id" class="scroll-smooth"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'SewaBayi — Sewa Perlengkapan Bayi')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','ui-sans-serif','system-ui','sans-serif']},
colors:{cream:'#FFF9F2',beige:'#F1E5D8',sage:'#C9D8C5',blush:'#E9C6C2',cocoa:'#5B463D',
/* remap palet lama agar view yang tidak diubah (vendor, dashboard, dll.) ikut hangat */
sky:{50:'#FFF9F2',100:'#F1E5D8',700:'#5B463D',800:'#4A382F'},
slate:{50:'#FFF9F2',100:'#F1E5D8',200:'#E8D8C6',500:'#7A645A',600:'#6B564C',700:'#5B463D',800:'#5B463D'},
indigo:{100:'#F1E5D8',500:'#5B463D',600:'#5B463D',800:'#4A382F'}},
borderColor:{DEFAULT:'#E8D8C6'},borderRadius:{DEFAULT:'.75rem',xl:'1.25rem','2xl':'1.5rem','3xl':'2rem'},
boxShadow:{soft:'0 8px 30px -12px rgba(91,70,61,.25)'}}}}</script>
<style>:focus-visible{outline:2px solid #5B463D;outline-offset:3px;border-radius:.5rem}html{scroll-padding-top:5rem}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
details>summary{list-style:none}details>summary::-webkit-details-marker{display:none}</style></head>
<body class="bg-cream text-cocoa font-sans antialiased">
<a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 bg-cocoa text-cream px-4 py-2 rounded-xl">Lewati ke konten</a>
<header class="sticky top-0 z-40 bg-cream/90 backdrop-blur border-b"><div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
<a href="{{ $home }}" class="flex items-center gap-2 text-xl font-extrabold tracking-tight"><span class="w-8 h-8 rounded-full bg-blush grid place-items-center text-base" aria-hidden="true">🧸</span>SewaBayi</a>
<nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 text-sm font-medium">@foreach($main as $l => $u)<a href="{{ $u }}" class="hover:underline underline-offset-8 decoration-2 decoration-blush">{{ $l }}</a>@endforeach</nav>
<div class="flex items-center gap-2 text-sm">
<a href="{{ $cta }}" class="hidden sm:inline-block bg-cocoa text-cream font-semibold px-5 py-2.5 rounded-full hover:bg-[#4A382F] transition">Sewa Sekarang</a>
<div class="hidden lg:block relative">
@auth<details class="relative"><summary class="cursor-pointer px-4 py-2.5 rounded-full border bg-white font-medium select-none">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }} ▾</summary>
<div class="absolute right-0 mt-2 w-56 bg-white border rounded-2xl shadow-soft p-2 grid">@foreach($acct as $l => $u)<a href="{{ $u }}" class="px-3 py-2 rounded-xl hover:bg-beige">{{ $l }}</a>@endforeach
<form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full text-left px-3 py-2 rounded-xl hover:bg-beige text-slate-600">Keluar</button></form></div></details>
@else<div class="flex items-center gap-2"><a href="{{ route('login') }}" class="px-4 py-2.5 font-medium hover:underline">Masuk</a><a href="{{ route('register') }}" class="px-4 py-2.5 rounded-full border bg-white font-medium hover:bg-beige">Daftar</a></div>@endauth</div>
<button id="menuBtn" type="button" class="lg:hidden w-11 h-11 grid place-items-center rounded-full border bg-white" aria-label="Buka menu" aria-expanded="false" aria-controls="menu"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button></div></div>
<div id="menu" class="hidden lg:hidden border-t bg-cream"><div class="max-w-6xl mx-auto px-4 py-4 grid gap-1 text-sm">
@foreach($main as $l => $u)<a href="{{ $u }}" class="px-3 py-3 rounded-xl hover:bg-beige font-medium">{{ $l }}</a>@endforeach
<div class="border-t my-2"></div>
@foreach($acct as $l => $u)<a href="{{ $u }}" class="px-3 py-3 rounded-xl hover:bg-beige">{{ $l }}</a>@endforeach
@auth<form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full text-left px-3 py-3 rounded-xl hover:bg-beige text-slate-600">Keluar</button></form>
@else<a href="{{ route('login') }}" class="px-3 py-3 rounded-xl hover:bg-beige">Masuk</a><a href="{{ route('register') }}" class="px-3 py-3 rounded-xl hover:bg-beige">Daftar</a>@endauth
<a href="{{ $cta }}" class="mt-2 text-center bg-cocoa text-cream font-semibold px-5 py-3 rounded-full">Sewa Sekarang</a></div></div></header>
<main id="isi">
@if(session('ok') || session('error') || $errors->any())<div class="max-w-6xl mx-auto px-4 pt-6 grid gap-3" role="status">
@if(session('ok'))<div class="p-4 rounded-2xl bg-sage/60 border border-sage">{{ session('ok') }}</div>@endif
@if(session('error'))<div class="p-4 rounded-2xl bg-blush/50 border border-blush">{{ session('error') }}</div>@endif
@if($errors->any())<div class="p-4 rounded-2xl bg-blush/50 border border-blush" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif</div>@endif
@hasSection('wide')@yield('wide')@else<div class="max-w-6xl mx-auto px-4 py-8">@yield('content')</div>@endif
</main>
<footer id="kontak" class="mt-20 bg-beige"><div class="max-w-6xl mx-auto px-4 py-12 grid gap-10 md:grid-cols-4 text-sm">
<div class="md:col-span-2"><p class="text-xl font-extrabold">SewaBayi</p><p class="mt-3 max-w-sm text-slate-600 leading-relaxed">Platform sewa perlengkapan bayi yang bersih, aman, dan terjangkau — dari penyedia terpercaya di kotamu.</p></div>
<div><p class="font-bold mb-3">Jelajahi</p><ul class="grid gap-2 text-slate-600">@foreach(array_slice($main, 1, 4) as $l => $u)<li><a class="hover:underline" href="{{ $u }}">{{ $l }}</a></li>@endforeach</ul></div>
<div><p class="font-bold mb-3">Kontak</p><ul class="grid gap-2 text-slate-600"><li><a class="hover:underline" href="mailto:halo@sewabayi.id">halo@sewabayi.id</a></li><li>Hubungi penyedia via WhatsApp setelah pesanan dikonfirmasi.</li></ul></div></div>
<div class="border-t border-cocoa/10 py-5 text-center text-xs text-slate-600">© {{ date('Y') }} SewaBayi. Dibuat dengan cinta untuk si kecil.</div></footer>
<script>const b=document.getElementById('menuBtn'),m=document.getElementById('menu');b.addEventListener('click',()=>{const o=m.classList.toggle('hidden')===false;b.setAttribute('aria-expanded',o);b.setAttribute('aria-label',o?'Tutup menu':'Buka menu')});m.addEventListener('click',e=>{if(e.target.closest('a')){m.classList.add('hidden');b.setAttribute('aria-expanded','false')}})</script>
@stack('scripts')
</body></html>
