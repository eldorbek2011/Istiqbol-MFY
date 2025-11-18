@extends('layouts.adminlayouts')
@section('adminContent')
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand"><a href="{{ route('admin.dashboard') }}"><img alt="image" src="{{ asset('assets/img/logo.png') }}" class="header-logo" /><span class="logo-name">Admin</span></a></div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li><a class="nav-link" href="{{ route('admin.dashboard') }}"><i data-feather="monitor"></i><span>Dashboard</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.news.index') }}"><i data-feather="file-text"></i><span>Yangiliklar</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.announcements.index') }}"><i data-feather="volume-2"></i><span>E'lonlar</span></a></li>
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.gallery.index') }}"><i data-feather="image"></i><span>Galereya</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>Statistika</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>Maxalla Raisi</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>Rasm Qo'shish</h1></div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group"><label>Rasm <span class="text-danger">*</span></label><input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" required>@error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="form-text text-muted">Maksimal hajm: 2MB. Formatlar: JPEG, PNG, JPG, GIF</small></div>
                        <div class="form-group"><button type="submit" class="btn btn-primary">Saqlash</button><a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Bekor qilish</a></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
