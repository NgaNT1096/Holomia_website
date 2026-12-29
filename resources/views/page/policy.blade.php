@extends('landingpage.layout')

@section('title', $policy->translated('title'))

@section('content')
    <section class="policy-hero">
        <div class="container">
            <h1>{{ $policy->translated('title') }}</h1>
        </div>
    </section>
    <section class="policy-body">
        <div class="container">
            @if ($policy->is_published || $isAdmin)
                @unless ($policy->is_published)
                    <div class="alert alert-warning">{{ app()->getLocale() === 'en' ? 'Hidden draft, visible to administrators only.' : 'Bản nháp đang ẩn, chỉ admin nhìn thấy.' }}</div>
                @endunless
                {!! $policy->translated('content') !!}
                <p class="mt-4"><small>{{ app()->getLocale() === 'en' ? 'Last updated' : 'Cập nhật lần cuối' }}: {{ optional($policy->updated_at)->format('d/m/Y') }}</small></p>
            @else
                <p>{{ app()->getLocale() === 'en' ? 'This content is being updated.' : 'Nội dung đang được cập nhật.' }}</p>
            @endif
        </div>
    </section>
    <style>
        .policy-hero { background: #06152D; color: #fff; padding: 130px 0 40px; }
        .policy-hero h1 { font-size: 32px; margin: 0; }
        .policy-body { background: #fff; color: #222; padding: 40px 0 60px; min-height: 300px; }
        .policy-body h3 { font-size: 20px; margin-top: 24px; }
        .policy-body table { width: 100%; margin-bottom: 16px; }
        /* style.css đặt mọi link màu trắng, phải ghi đè trên nền trắng */
        .policy-body a { color: #0d6efd !important; text-decoration: underline !important; }
    </style>
@endsection
