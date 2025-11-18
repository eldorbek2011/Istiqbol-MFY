@extends('layouts.adminlayouts')
@section('adminContent')
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand"><a href="{{ route('admin.dashboard') }}"><img alt="image" src="{{ asset('assets/img/logo.png') }}" class="header-logo" /><span class="logo-name">Admin</span></a></div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li><a class="nav-link" href="{{ route('admin.dashboard') }}"><i data-feather="monitor"></i><span>{{ __('messages.admin_dashboard') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.news.index') }}"><i data-feather="file-text"></i><span>{{ __('messages.admin_news') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.announcements.index') }}"><i data-feather="volume-2"></i><span>{{ __('messages.admin_announcements') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.gallery.index') }}"><i data-feather="image"></i><span>{{ __('messages.admin_gallery') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>{{ __('messages.admin_statistics') }}</span></a></li>
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>{{ __('messages.admin_chairman') }}</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>{{ __('messages.admin_chairman') }}</h1><div class="section-header-breadcrumb"><a href="{{ route('admin.mahalla-chairman.create') }}" class="btn btn-primary">{{ __('messages.admin_chairman_create') }}</a></div></div>
        <div class="section-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
            @endif
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead><tr><th>#</th><th>Ismi (UZ)</th><th>Ismi (RU)</th><th>Telefon</th><th>Qabul Kunlari</th><th>Amallar</th></tr></thead>
                            <tbody>
                                @forelse($chairmen as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name_uz }}</td>
                                        <td>{{ $item->name_ru }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->reception_days }}</td>
                                        <td>
                                            <a href="{{ route('admin.mahalla-chairman.edit', $item) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('admin.mahalla-chairman.destroy', $item) }}" method="POST" style="display: inline-block;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('O\'chirishni xohlaysizmi?')"><i class="fas fa-trash"></i></button></form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">Ma'lumotlar topilmadi</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $chairmen->links() }}</div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
