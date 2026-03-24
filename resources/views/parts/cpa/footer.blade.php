{{-- 横幅广告banner --}}
<div class="px-4 mx-auto my-3 sm:my-10 max-w-7xl sm:px-16">
    <div class="w-full h-full swiper footSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide bg-[#FAA]">
                <a target="_blank" href="{{ env('CPA_URL') }}">
                    <img src="https://b2.ainicheng.com/file/movieimage/img/cpa/sot.banner.png" alt=""
                        class="w-full">
                </a>
            </div>
            <div class="swiper-slide  bg-[#FFF]">
                <a target="_blank" href="{{ env('CPS_URL') }}">
                    <img src="https://b2.ainicheng.com/file/movieimage/img/cpa/xlsp.banner.gif" alt=""
                        class="w-full">
                </a>
            </div>
        </div>
        {{-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div> --}}
    </div>
</div>
