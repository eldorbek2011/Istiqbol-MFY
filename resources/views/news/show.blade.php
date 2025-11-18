@extends('layouts.siteLayout')
@section('content')
<section class="news-detail-section">
    <div class="container">
        <div class="news-detail-card">
            <div class="news-detail-image">
                <img src="{{ $news->image ? asset($news->image) : asset('assets/news1.jpg') }}" alt="{{ $news->{'name_' . ($lang ?? 'uz')} ?? $news->name_uz }}">
            </div>
            <div class="news-detail-content">
                <span class="news-detail-date"><i class="far fa-calendar"></i> {{ $news->created_at->format('d M, Y') }}</span>
                <h1 class="news-detail-title">{{ $news->{'name_' . ($lang ?? 'uz')} ?? $news->name_uz }}</h1>
                <div class="news-detail-body">{!! nl2br(e($news->{'body_' . ($lang ?? 'uz')} ?? $news->body_uz)) !!}</div>
                <div class="news-detail-actions">
                    <a href="{{ route('home') }}#news" class="btn btn-secondary">{{ __('messages.nav_news') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.news-detail-section{padding:40px 0}
.news-detail-card{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start}
.news-detail-image img{width:100%;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.08)}
.news-detail-title{margin:12px 0 16px;font-size:32px;font-weight:700}
.news-detail-date{color:#6c757d}
.news-detail-body{color:#333;line-height:1.8;font-size:16px}
@media(max-width:992px){.news-detail-card{grid-template-columns:1fr}}
</style>
@endsection