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
        <div class="section-header"><h1>Rasmni Tahrirlash</h1></div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="form-group"><label>Rasm</label>@if($gallery->image)<div class="mb-2"><img src="{{ asset($gallery->image) }}" alt="Current Image" width="200" class="img-thumbnail"></div>@endif<input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">@error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="form-text text-muted">Yangi rasm yuklasangiz, eski rasm o'chiriladi. Maksimal hajm: 2MB</small></div>
                        <div class="form-group"><button type="submit" class="btn btn-primary">Yangilash</button><a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">Bekor qilish</a></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
