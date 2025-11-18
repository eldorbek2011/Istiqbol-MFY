@extends('layouts.adminlayouts')
@section('adminContent')
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand"><a href="{{ route('admin.dashboard') }}"><img alt="image" src="{{ asset('assets/img/logo.png') }}" class="header-logo" /><span class="logo-name">Admin</span></a></div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li><a class="nav-link" href="{{ route('admin.dashboard') }}"><i data-feather="monitor"></i><span>{{ __('messages.admin_dashboard') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.news.index') }}"><i data-feather="file-text"></i><span>{{ __('messages.nav_news') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.announcements.index') }}"><i data-feather="volume-2"></i><span>{{ __('messages.nav_announcements') }}</span></a></li>
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.gallery.index') }}"><i data-feather="image"></i><span>{{ __('messages.nav_gallery') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>{{ __('messages.admin_statistics') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>{{ __('messages.admin_chairman') }}</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>Galereya</h1><div class="section-header-breadcrumb"><a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">Rasm Qo'shish</a></div></div>
        <div class="section-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
            @endif
            <div class="row">
                @forelse($galleries as $item)
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <img src="{{ asset($item->image) }}" class="card-img-top" alt="Gallery Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" style="display: inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('O\'chirishni xohlaysizmi?')"><i class="fas fa-trash"></i></button></form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-info">Rasmlar topilmadi</div></div>
                @endforelse
            </div>
            <div class="mt-3">{{ $galleries->links() }}</div>
        </div>
    </section>
</div>
@endsection
