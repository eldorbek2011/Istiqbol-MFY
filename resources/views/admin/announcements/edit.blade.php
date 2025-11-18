@extends('layouts.adminlayouts')
@section('adminContent')
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand"><a href="{{ route('admin.dashboard') }}"><img alt="image" src="{{ asset('assets/img/logo.png') }}" class="header-logo" /><span class="logo-name">Admin</span></a></div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li><a class="nav-link" href="{{ route('admin.dashboard') }}"><i data-feather="monitor"></i><span>{{ __('messages.admin_dashboard') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.news.index') }}"><i data-feather="file-text"></i><span>{{ __('messages.nav_news') }}</span></a></li>
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.announcements.index') }}"><i data-feather="volume-2"></i><span>{{ __('messages.nav_announcements') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.gallery.index') }}"><i data-feather="image"></i><span>{{ __('messages.nav_gallery') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>{{ __('messages.admin_statistics') }}</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>{{ __('messages.admin_chairman') }}</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>E'lonni Tahrirlash</h1></div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Sarlavha (O'zbekcha) <span class="text-danger">*</span></label><input type="text" name="title_uz" class="form-control @error('title_uz') is-invalid @enderror" value="{{ old('title_uz', $announcement->title_uz) }}" required>@error('title_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group"><label>Sarlavha (Ruscha) <span class="text-danger">*</span></label><input type="text" name="title_ru" class="form-control @error('title_ru') is-invalid @enderror" value="{{ old('title_ru', $announcement->title_ru) }}" required>@error('title_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Sarlavha (Inglizcha) <span class="text-danger">*</span></label><input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en', $announcement->title_en) }}" required>@error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Matn (O'zbekcha) <span class="text-danger">*</span></label><textarea name="body_uz" rows="6" class="form-control @error('body_uz') is-invalid @enderror" required>{{ old('body_uz', $announcement->body_uz) }}</textarea>@error('body_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group"><label>Matn (Ruscha) <span class="text-danger">*</span></label><textarea name="body_ru" rows="6" class="form-control @error('body_ru') is-invalid @enderror" required>{{ old('body_ru', $announcement->body_ru) }}</textarea>@error('body_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group"><label>Matn (Inglizcha) <span class="text-danger">*</span></label><textarea name="body_en" rows="6" class="form-control @error('body_en') is-invalid @enderror" required>{{ old('body_en', $announcement->body_en) }}</textarea>@error('body_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="form-group"><label>Rasm</label>@if($announcement->image)<div class="mb-2"><img src="{{ asset($announcement->image) }}" alt="Current Image" width="200" class="img-thumbnail"></div>@endif<input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">@error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="form-text text-muted">Yangi rasm yuklasangiz, eski rasm o'chiriladi. Maksimal hajm: 2MB</small></div>
                        <div class="form-group"><button type="submit" class="btn btn-primary">Yangilash</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Bekor qilish</a></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
