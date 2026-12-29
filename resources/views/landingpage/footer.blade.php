    <footer>
        <div class="company">
            <div class="container">
                <div class="row">
                    <div class="company-information">
                        <img src="/img/logo_new.png" class="img-fluid logo_company" alt="">
                        <span class="title-company">{{__('company-infor')}}</span>
                        <div class="link-icon">
                            <a href="{{__('holomia_facebook')}}"><i class="fab fa-facebook"></i></a>
                            <a href="{{__('holomia_youtube')}}"><i class="fab fa-youtube"></i></a>
                            <a href="{{__('holomia_instagram')}}"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="company-contact">
                        <h4>{{__('company-contact')}}</h4>
                        <div class="contact">
                            <span><i class="fas fa-map-marker-alt pr-3"></i>{{__('company-address')}}</span>
                            {{--  <span><i class="fas fa-map-marker-alt pr-3"></i>{{__('company-address1')}}</span>  --}}
                            {{-- <span><a href="tel:{{__('company-phone')}}"><i class="fas fa-phone-alt pr-3"></i>{{__('company-phone')}}</a></span> --}}
                            <span><a href="mailto:{{__('company-email')}}"><i class="fas fa-envelope pr-3"></i>{{__('company-email')}}</a></span>
                        </div>
                    </div>
                    <div class="company-project">
                        <h4>{{__('legal')}}</h4>
                        @php
                            try {
                                $legalPolicies = \App\Models\Policy::orderBy('id_priority')->get(['slug', 'title_vn', 'title_en']);
                            } catch (\Illuminate\Database\QueryException $e) {
                                $legalPolicies = collect(); // chưa chạy migration
                            }
                        @endphp
                        <ul>
                            {{-- Link các trang chính sách: đang ẩn, bỏ comment khối dưới để hiển thị
                            @foreach ($legalPolicies as $item)
                                <li><a href="/chinh-sach/{{ $item->slug }}">{{ $item->translated('title') }}</a></li>
                            @endforeach
                            --}}
                            <li>
                                <a href="/privacy.html" target="_blank">{{__('privacy')}}</a>
                            </li>
                            <li>
                                <a href="/term_of_use.html" target="_blank">{{__('term_of_use')}}</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
        <div class="footer_copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="left_end">
                            Copyright @ 2022 Holomia Technology
                        </div>
                        {{--  <div class="right_end">
                            <a href="index.html"> <span>About</span></a>
                            <a href="page/immersive.html"><span>News</span></a>
                        </div>  --}}
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <style>
        .company-contact a,
        .company-project a {
            text-decoration: none !important;
            color: #ffffffb3 !important;
        }
    </style>
