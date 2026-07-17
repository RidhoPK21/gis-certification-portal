<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title','Dashboard') - GIS Certification Portal</title><link rel="stylesheet" href="{{ asset('assets/app.css') }}"></head><body>
<div class="app-shell"><aside class="sidebar" id="sidebar"><a class="brand" href="{{ route('dashboard') }}"><img class="brand-logo" src="{{ asset('assets/gis-logo.png') }}" alt="Logo GIS"><span>Certification Portal<small>PT Global Inspeksi Sertifikasi</small></span></a><nav class="sidebar-nav">
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'active':'' }}"><span class="nav-icon">⌂</span>Dashboard</a>
@if(auth()->user()->hasRole('client'))
<div class="sidebar-label">Permohonan</div><a href="{{ route('client.applications.schemes') }}" class="{{ request()->routeIs('client.applications.schemes')?'active':'' }}"><span class="nav-icon">＋</span>Ajukan Baru</a><a href="{{ route('client.applications.index') }}" class="{{ request()->routeIs('client.applications.*')&&!request()->routeIs('client.applications.schemes')?'active':'' }}"><span class="nav-icon">▤</span>Permohonan Saya</a><a href="{{ route('client.corrective-actions.index') }}" class="{{ request()->routeIs('client.corrective-actions.*')?'active':'' }}"><span class="nav-icon">✓</span>Tindakan Koreksi</a>
@endif
@if(auth()->user()->hasRole(['admin_application','superadmin']))
<div class="sidebar-label">Admin Permohonan</div><a href="{{ route('internal.applications.index') }}" class="{{ request()->routeIs('internal.applications.*')?'active':'' }}"><span class="nav-icon">⌕</span>Review Permohonan</a>
@endif
@if(auth()->user()->hasRole(['finance','superadmin']))
<div class="sidebar-label">Finance</div><a href="{{ route('finance.index') }}" class="{{ request()->routeIs('finance.*')?'active':'' }}"><span class="nav-icon">Rp</span>Invoice & Pembayaran</a>
@endif
@if(auth()->user()->hasRole(['auditor','superadmin']))
<div class="sidebar-label">Audit</div><a href="{{ route('audit.index') }}" class="{{ request()->routeIs('audit.*')?'active':'' }}"><span class="nav-icon">◎</span>Audit & Temuan</a>
@endif
@if(auth()->user()->hasRole(['technical','superadmin']))
<div class="sidebar-label">Tim Teknis</div><a href="{{ route('technical.index') }}" class="{{ request()->routeIs('technical.*')?'active':'' }}"><span class="nav-icon">▣</span>Sertifikat</a>
@endif
@if(auth()->user()->hasRole('superadmin'))
<div class="sidebar-label">Superadmin</div><a href="{{ route('superadmin.schemes.index') }}" class="{{ request()->routeIs('superadmin.schemes.*')?'active':'' }}"><span class="nav-icon">⚙</span>Skema & Form</a><a href="{{ route('superadmin.sni-products.index') }}" class="{{ request()->routeIs('superadmin.sni-products.*')?'active':'' }}"><span class="nav-icon">SNI</span>Master Produk SNI</a><a href="{{ route('superadmin.users.index') }}" class="{{ request()->routeIs('superadmin.users.*')?'active':'' }}"><span class="nav-icon">♙</span>User & Role</a><a href="{{ route('superadmin.audit-trail.index') }}" class="{{ request()->routeIs('superadmin.audit-trail.*')?'active':'' }}"><span class="nav-icon">≡</span>Audit Trail</a>
@endif
<div class="sidebar-label">Akun</div><a href="{{ route('notifications.index') }}"><span class="nav-icon">●</span>Notifikasi</a><a href="{{ route('profile.edit') }}"><span class="nav-icon">◉</span>Profil</a>
</nav></aside><main class="app-main"><header class="topbar"><button class="btn btn-light mobile-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')">☰ Menu</button><div><strong>@yield('topbar','Portal Sertifikasi')</strong></div><div class="topbar-user"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->roles->pluck('name')->join(', ') }}</small></div></header><div class="content">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('warning'))<div class="alert alert-warning">{{ session('warning') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data berikut:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</div></main></div>
<script>document.addEventListener('click',function(e){const s=document.getElementById('sidebar');if(s&&s.classList.contains('open')&&!s.contains(e.target)&&!e.target.closest('.mobile-menu'))s.classList.remove('open')});</script>@stack('scripts')</body></html>
