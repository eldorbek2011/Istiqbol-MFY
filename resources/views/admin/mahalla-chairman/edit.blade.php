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
            <li><a class="nav-link" href="{{ route('admin.gallery.index') }}"><i data-feather="image"></i><span>Galereya</span></a></li>
            <li><a class="nav-link" href="{{ route('admin.statistics.index') }}"><i data-feather="bar-chart-2"></i><span>Statistika</span></a></li>
            <li class="dropdown active"><a class="nav-link" href="{{ route('admin.mahalla-chairman.index') }}"><i data-feather="user"></i><span>Maxalla Raisi</span></a></li>
        </ul>
    </aside>
</div>
<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>Maxalla Raisi Tahrirlash</h1></div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.mahalla-chairman.update', $mahallaChairman) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Ismi (O'zbekcha) <span class="text-danger">*</span></label><input type="text" name="name_uz" class="form-control @error('name_uz') is-invalid @enderror" value="{{ old('name_uz', $mahallaChairman->name_uz) }}" required>@error('name_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group"><label>Ismi (Ruscha) <span class="text-danger">*</span></label><input type="text" name="name_ru" class="form-control @error('name_ru') is-invalid @enderror" value="{{ old('name_ru', $mahallaChairman->name_ru) }}" required>@error('name_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Ismi (Inglizcha) <span class="text-danger">*</span></label><input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $mahallaChairman->name_en) }}" required>@error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="form-group"><label>Tavsif (O'zbekcha)</label><textarea name="description_uz" rows="4" class="form-control @error('description_uz') is-invalid @enderror">{{ old('description_uz', $mahallaChairman->description_uz) }}</textarea>@error('description_uz')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="form-group"><label>Tavsif (Ruscha)</label><textarea name="description_ru" rows="4" class="form-control @error('description_ru') is-invalid @enderror">{{ old('description_ru', $mahallaChairman->description_ru) }}</textarea>@error('description_ru')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="form-group"><label>Tavsif (Inglizcha)</label><textarea name="description_en" rows="4" class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en', $mahallaChairman->description_en) }}</textarea>@error('description_en')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="form-group">
                            <label>Rasm</label>
                            @if($mahallaChairman->image)
                                <div class="mb-2"><img src="{{ asset($mahallaChairman->image) }}" alt="Rasm" style="height:80px"></div>
                            @endif
                            <input type="file" name="image" class="form-control-file @error('image') is-invalid @enderror">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"><label>Telefon Raqami <span class="text-danger">*</span></label><input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $mahallaChairman->phone) }}" required>@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group"><label>Qabul Kunlari <span class="text-danger">*</span></label><input type="text" name="reception_days" class="form-control @error('reception_days') is-invalid @enderror" value="{{ old('reception_days', $mahallaChairman->reception_days) }}" required>@error('reception_days')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                            </div>
                        </div>
                        <div class="form-group"><button type="submit" class="btn btn-primary">Yangilash</button><a href="{{ route('admin.mahalla-chairman.index') }}" class="btn btn-secondary">Bekor qilish</a></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
