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
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>{{ __('messages.admin_statistics') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>{{ __('messages.admin_chairman') }}</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>{{ __('messages.admin_statistics') }}</h1></div>
        <div class="section-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
            @endif
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.statistics.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Aholi Soni <span class="text-danger">*</span></label>
                                    <input type="number" name="population" class="form-control @error('population') is-invalid @enderror" value="{{ old('population', $statistic->population ?? 0) }}" required min="0">
                                    @error('population')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Xonadon Soni <span class="text-danger">*</span></label>
                                    <input type="number" name="households" class="form-control @error('households') is-invalid @enderror" value="{{ old('households', $statistic->households ?? 0) }}" required min="0">
                                    @error('households')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Xudud Maydoni (gektar) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="area" class="form-control @error('area') is-invalid @enderror" value="{{ old('area', $statistic->area ?? 0) }}" required min="0">
                                    @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group"><button type="submit" class="btn btn-primary">Yangilash</button></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
