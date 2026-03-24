{{-- mfhm的chapter顺序是正的了？  --}}
@php
    $chatpers = data_get($cartoon->data, 'chapters');
    // $chatpers_count = count($chatpers);
    // $chapter_index = $chatpers_count - $chapter;
    $chapter_index = $chapter - 1;
    if ($chapter_index < 0) {
        $chapter_index = 0;
    }
    $chapter_item = data_get($chatpers, $chapter_index);
    $chapter_pics = data_get($chapter_item, 'images');
    
    $chapter_prev = $chapter - 1;
    $chapter_prev = $chapter_prev ?? 1;
    $chapter_prev_url = '/cartoon/' . $cartoon->id . '/chapter/' . $chapter_prev;
    $chapter_next = $chapter + 1;
    $chapter_next_url = '/cartoon/' . $cartoon->id . '/chapter/' . $chapter_next;
@endphp

<x-guest-layout>

    <x-slot name="title">
        {{ $cartoon->name }} - {{ data_get($chapter_item, 'title', '第 ' . ($chapter ?? 1) . ' 话') }}
    </x-slot>

    <div class="bg-[#F2F3F6]">
        <div class="bg-[#F2F3F6]" x-data="app()" x-init="$watch('sticky', value => console.log(value))">

            @include('cartoon.parts.nav')

            <nav class="fixed sm:hidden top-0 left-0 right-0 z-10 h-16 bg-[#000000cc] shadow-md transition-transform duration-500"
                :class="{ 'translate-y-0': sticky, '-translate-y-full': !sticky }">
                <div class="flex items-center justify-between h-full px-5">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-1 fill-white" viewBox="0 0 1024 1024" version="1.1">
                            <path
                                d="M290.759111 481.820444a42.666667 42.666667 0 0 1 60.344889 0l382.151111 382.151112a42.666667 42.666667 0 0 1-60.344889 60.330666l-382.151111-382.151111a42.638222 42.638222 0 0 1 0-60.330667"
                                p-id="2337"></path>
                            <path
                                d="M733.255111 99.669333a42.666667 42.666667 0 0 1 0 60.316445l-382.151111 382.151111a42.666667 42.666667 0 1 1-60.344889-60.330667l382.151111-382.151111a42.666667 42.666667 0 0 1 60.344889 0"
                                p-id="2338"></path>
                        </svg>
                        <a href="/cartoon/{{ $cartoon->id }}" class="block text-white">
                            {{ data_get($chapter_item, 'title', '第 ' . ($chapter ?? 1) . ' 话') }}
                        </a>
                    </div>
                    <a class="/cartoon/{{ $cartoon->id }}">
                        <svg class="w-6 h-6 fill-white" viewBox="0 0 1024 1024" version="1.1">
                            <path
                                d="M805.695 973.009c-1.963 0-3.541-0.054-4.672-0.111L203.268 972.898c-40.042 0-63.091-16.865-75.375-31.013-26.919-31.003-24.757-73.037-23.543-84.7l0-359.53 64 0 0 363.913-0.302 1.883c-0.761 6.401-0.833 26.277 8.289 36.609 1.93 2.186 7.803 8.838 26.932 8.838l600.308 0 0.75 0.082c2.153 0.076 22.315 0.434 34.996-11.557 8.454-7.994 12.74-21.212 12.74-39.288L852.063 497.379l64 0 0 360.756c0 45.871-18.247 72.371-33.555 86.525C854.974 970.12 820.092 973.008 805.695 973.009zM136.349 527.688 38 527.688c-13.291 0-25.197-8.214-29.916-20.639-4.718-12.425-1.266-26.472 8.674-35.294l472.219-419.09c12.02-10.668 30.087-10.766 42.223-0.227l478.781 415.791c9.955 8.646 13.588 22.513 9.151 34.929s-16.035 20.84-29.216 21.219l-104.938 3.012c-0.313 0.01-0.624 0.014-0.936 0.014-17.247 0-31.471-13.729-31.97-31.082-0.507-17.666 13.403-32.398 31.069-32.905l22.931-0.658L510.448 119.179 122.266 463.688l14.083 0c17.673 0 32 14.327 32 32S154.022 527.688 136.349 527.688zM403 941.201c-14.912 0-27-12.088-27-27L376 688.355c0.002-4.866 1.234-24.9 20.021-43.995 22.8-23.173 61.458-34.923 114.901-34.923 52.638 0 90.876 11.911 113.652 35.403 19.225 19.828 20.464 40.706 20.426 46.244l0 222.25c0 14.912-12.088 27-27 27s-27-12.088-27-27L591 691.402c-0.179-1.167-1.308-6.104-8.017-11.541-7.569-6.134-26.997-16.424-72.062-16.424-52.272 0-70.848 13.145-76.408 18.795-2.73 2.775-3.876 5.136-4.357 6.627-0.073 0.225-0.123 0.411-0.157 0.549l0 224.793C430 929.113 417.912 941.201 403 941.201z"
                                p-id="5706"></path>
                        </svg>
                    </a>
                </div>
            </nav>
            <div class="fixed bottom-0 left-0 right-0 z-10 sm:hidden flex h-16 w-full items-center bg-[#000000cc] px-5 transition-transform duration-500"
                :class="{ 'translate-y-0': sticky, 'translate-y-full': !sticky }">
                <a href="/cartoon/{{ $cartoon->id }}" class="flex flex-col items-center w-1/6 focus:outline-none">
                    <svg class="w-8 h-4 mb-2 fill-white" viewBox="0 0 1024 1024" version="1.1">
                        <path
                            d="M0 102.4C0 45.846047 45.451756 0 102.4 0 158.953953 0 204.8 45.451756 204.8 102.4 204.8 158.953953 159.348244 204.8 102.4 204.8 45.846047 204.8 0 159.348244 0 102.4ZM409.6 102.4C409.6 45.846047 456.269926 0 512.253266 0L1535.746734 0C1592.440566 0 1638.4 45.451756 1638.4 102.4 1638.4 158.953953 1591.730074 204.8 1535.746734 204.8L512.253266 204.8C455.559434 204.8 409.6 159.348244 409.6 102.4ZM0 512C0 455.446047 45.451756 409.6 102.4 409.6 158.953953 409.6 204.8 455.051756 204.8 512 204.8 568.553953 159.348244 614.4 102.4 614.4 45.846047 614.4 0 568.948244 0 512ZM409.6 512C409.6 455.446047 456.269926 409.6 512.253266 409.6L1535.746734 409.6C1592.440566 409.6 1638.4 455.051756 1638.4 512 1638.4 568.553953 1591.730074 614.4 1535.746734 614.4L512.253266 614.4C455.559434 614.4 409.6 568.948244 409.6 512ZM0 921.6C0 865.046047 45.451756 819.2 102.4 819.2 158.953953 819.2 204.8 864.651756 204.8 921.6 204.8 978.153953 159.348244 1024 102.4 1024 45.846047 1024 0 978.548244 0 921.6ZM409.6 921.6C409.6 865.046047 456.269926 819.2 512.253266 819.2L1535.746734 819.2C1592.440566 819.2 1638.4 864.651756 1638.4 921.6 1638.4 978.153953 1591.730074 1024 1535.746734 1024L512.253266 1024C455.559434 1024 409.6 978.548244 409.6 921.6Z"
                            p-id="2801"></path>
                    </svg>
                    <p class="ml-1 text-xs text-white">全部章节</p>
                </a>
                <div class="flex justify-around flex-1">
                    <a href="{{ $chapter_prev_url }}" class="flex flex-col items-center focus:outline-none">
                        <svg class="w-6 h-6 mb-1 fill-white" viewBox="0 0 1024 1024" version="1.1">
                            <path
                                d="M512 85.319111c-235.633778 0-426.666667 191.032889-426.666667 426.666667 0 235.633778 191.032889 426.666667 426.666667 426.666666 235.633778 0 426.666667-191.032889 426.666667-426.666666 0-235.633778-191.032889-426.666667-426.666667-426.666667m0 85.333333c188.202667 0 341.333333 153.130667 341.333333 341.333334 0 188.216889-153.130667 341.333333-341.333333 341.333333s-341.333333-153.116444-341.333333-341.333333c0-188.202667 153.130667-341.333333 341.333333-341.333334"
                                p-id="2013"></path>
                            <path
                                d="M440.888889 554.652444a42.638222 42.638222 0 0 1-30.165333-72.832l142.222222-142.222222a42.638222 42.638222 0 0 1 60.330666 0 42.638222 42.638222 0 0 1 0 60.330667l-142.222222 142.222222a42.496 42.496 0 0 1-30.165333 12.501333"
                                p-id="2014"></path>
                            <path
                                d="M583.111111 696.874667a42.524444 42.524444 0 0 1-30.165333-12.515556l-142.222222-142.222222a42.638222 42.638222 0 0 1 0-60.316445 42.638222 42.638222 0 0 1 60.330666 0l142.222222 142.222223A42.638222 42.638222 0 0 1 583.111111 696.860444"
                                p-id="2015"></path>
                        </svg>
                        <p class="text-xs text-white">上一话</p>
                    </a>
                    <a href="{{ $chapter_next_url }}" class="flex flex-col items-center focus:outline-none">
                        <svg class="w-6 h-6 mb-1 fill-white" viewBox="0 0 1024 1024" version="1.1">
                            <path
                                d="M512 85.319111c-235.633778 0-426.666667 191.032889-426.666667 426.666667 0 235.633778 191.032889 426.666667 426.666667 426.666666 235.633778 0 426.666667-191.032889 426.666667-426.666666 0-235.633778-191.032889-426.666667-426.666667-426.666667m0 85.333333c188.202667 0 341.333333 153.130667 341.333333 341.333334 0 188.216889-153.130667 341.333333-341.333333 341.333333s-341.333333-153.116444-341.333333-341.333333c0-188.202667 153.130667-341.333333 341.333333-341.333334"
                                p-id="2175"></path>
                            <path
                                d="M440.888889 696.874667a42.638222 42.638222 0 0 1-30.165333-72.832l142.222222-142.222223a42.638222 42.638222 0 0 1 60.330666 0 42.638222 42.638222 0 0 1 0 60.330667l-142.222222 142.222222a42.524444 42.524444 0 0 1-30.165333 12.501334"
                                p-id="2176"></path>
                            <path
                                d="M583.111111 554.652444a42.524444 42.524444 0 0 1-30.165333-12.515555l-142.222222-142.222222a42.638222 42.638222 0 0 1 0-60.316445 42.638222 42.638222 0 0 1 60.330666 0l142.222222 142.222222A42.638222 42.638222 0 0 1 583.111111 554.638222"
                                p-id="2177"></path>
                        </svg>
                        <p class="text-xs text-white">下一话</p>
                    </a>
                </div>
            </div>
            <div class="mx-auto max-w-7xl sm:mt-5">
                <div class="flex flex-col mx-0 bg-white shadow-sm sm:mx-5 sm:mb-3">
                    <div x-on:click="sticky = !sticky" class="flex flex-col items-center w-full mx-auto lg:w-2/3">
                        @foreach ($chapter_pics ?? [] as $pic_path)
                            <img src="{{ cdnimg(cdn_path($pic_path)) }}" class="w-full" />
                        @endforeach
                    </div>
                    <div class="mt-4 sm:block lg:flex">
                        <div class="flex justify-between px-5 py-4 border-t border-gray-100 lg:w-1/2">
                            <p class="text-gray-800"><span class="mr-3">{{ $cartoon->name }}</span>
                                {{ data_get($chapter_item, 'title', '第 ' . ($chapter ?? 1) . ' 话') }}</p>
                            <button class="text-gray-800">简介</button>
                        </div>
                        <div class="flex justify-around py-4 border-t border-gray-100 lg:w-1/2">
                            <a href="/" class="flex items-center">
                                <svg class="mx-1 h-5 w-5 fill-[#666666]" viewBox="0 0 1024 1024"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M155.584 342.56l312.874667-224.565333a74.666667 74.666667 0 0 1 87.082666 0l312.874667 224.565333A117.333333 117.333333 0 0 1 917.333333 437.866667V800c0 64.8-52.533333 117.333333-117.333333 117.333333H224c-64.8 0-117.333333-52.533333-117.333333-117.333333V437.877333a117.333333 117.333333 0 0 1 48.917333-95.317333z m37.322667 51.989333A53.333333 53.333333 0 0 0 170.666667 437.877333V800a53.333333 53.333333 0 0 0 53.333333 53.333333h576a53.333333 53.333333 0 0 0 53.333333-53.333333V437.877333a53.333333 53.333333 0 0 0-22.24-43.328L518.218667 169.984a10.666667 10.666667 0 0 0-12.437334 0L192.906667 394.56z"
                                        p-id="3434"></path>
                                </svg>
                                <p class="text-gray-800">首页</p>
                            </a>
                            <a href="{{ $chapter_prev_url }}" class="flex items-center">
                                <svg class="mx-1 h-4 w-4 fill-[#666666]" viewBox="0 0 1024 1024"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M797.473684 1021.192982a62.877193 62.877193 0 0 1-40.421052-14.596491L219.22807 561.403509a63.438596 63.438596 0 0 1 0-98.245614L757.052632 17.403509a63.438596 63.438596 0 0 1 103.859649 48.842105v891.508772a62.877193 62.877193 0 0 1-36.491228 56.140351 64 64 0 0 1-26.947369 7.298245z m-505.263158-509.192982l482.245614 401.403509V112.280702zM275.368421 495.719298z"
                                        p-id="2847"></path>
                                    <path
                                        d="M163.087719 0m35.929825 0l-0.561404 0q35.929825 0 35.929825 35.929825l0 952.14035q0 35.929825-35.929825 35.929825l0.561404 0q-35.929825 0-35.929825-35.929825l0-952.14035q0-35.929825 35.929825-35.929825Z"
                                        p-id="2848"></path>
                                </svg>
                                <p class="text-gray-800">上一话</p>
                            </a>
                            <a href="{{ $chapter_next_url }}" class="flex items-center">
                                <p class="text-gray-800">下一话</p>
                                <svg class="mx-1 h-4 w-4 fill-[#666666]" viewBox="0 0 1024 1024"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M161.737825 1021.192982a63.438596 63.438596 0 0 1-26.947369-6.175438 62.877193 62.877193 0 0 1-36.491228-56.140351V66.245614a62.877193 62.877193 0 0 1 36.491228-56.140351 62.877193 62.877193 0 0 1 67.368421 8.421053l536.140351 444.631579a63.438596 63.438596 0 0 1 0 97.68421l-536.140351 445.192983a62.877193 62.877193 0 0 1-40.421052 15.157894zM182.509754 112.280702v802.807017l482.245614-401.403508z m501.894737 415.438596z"
                                        p-id="2692"></path>
                                    <path
                                        d="M796.123789 1024m-35.929824 0l0.561403 0q-35.929825 0-35.929824-35.929825l0-952.14035q0-35.929825 35.929824-35.929825l-0.561403 0q35.929825 0 35.929824 35.929825l0 952.14035q0 35.929825-35.929824 35.929825Z"
                                        p-id="2693"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-3 mx-0 mb-3 bg-white shadow-sm sm:mx-5 sm:block sm:p-5">
                    <p class="mb-4 text-lg text-[#FF5F00]">剧情简介</p>
                    <div class="flex flex-row">
                        <img src="{{ $cartoon->cover }}" class="w-1/3 mr-2 md:mr-5 md:w-52" />
                        <div class="flex flex-col justify-between flex-1">
                            <p class="text-xl">{{ $cartoon->name }}</p>
                            <div
                                class="flex flex-col justify-around w-full h-1/4 md:h-auto md:flex-row md:justify-start">
                                <div class="flex items-center w-full md:w-1/2">
                                    <p class="text-sm text-gray-500">作者:</p>
                                    <p class="text-sm text-gray-800">美娜讚 ,钢铁王</p>
                                </div>
                                <div class="flex items-center w-full md:w-1/2">
                                    <p class="text-sm text-gray-500">状态:</p>
                                    <p class="text-sm text-gray-800">已完结</p>
                                </div>
                            </div>
                            <div class="flex flex-col justify-around h-1/4 md:h-auto md:flex-row md:justify-start">
                                <div class="flex w-full md:w-1/2">
                                    <div class="flex items-center w-1/2">
                                        <p class="text-sm text-gray-500">分类:</p>
                                        <p class="text-sm text-gray-800">免费韩漫</p>
                                    </div>
                                    <div class="flex items-center w-1/2">
                                        <p class="text-sm text-gray-500">地区:</p>
                                        <p class="text-sm text-gray-800">韩国</p>
                                    </div>
                                </div>
                                <div class="flex items-center w-full md:w-1/2">
                                    <p class="text-sm text-gray-500">最后更新:</p>
                                    <p class="text-sm text-gray-800">2022-10-08</p>
                                </div>
                            </div>
                            <p class=" h-20 overflow-hidden text-sm text-[#707070] md:block">
                                {{ $cartoon->introduction }}
                            </p>
                            <div class="flex">
                                <a href="/cartoon/{{ $cartoon->id }}"
                                    class="block text-center mr-3 w-1/3 rounded-sm bg-[#FF5F00] py-2 md:w-32">
                                    <p class="text-sm text-white">回目录</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="h-20 items-center justify-center bg-[#fff] shadow-md flex">
                <p class="text-sm">© 2021 mfhm.top Theme by</p>
                <a href="" class="ml-2 text-sm hover:text-[#FF6C12]">免费韩漫</a>
            </footer>
        </div>
    </div>


    <script>
        function app() {
            return {
                sticky: true,
                init() {
                    //监听页面到底部时弹出菜单
                    window.addEventListener("scroll", () => {
                        if (document.documentElement.scrollHeight - document.documentElement.scrollTop == document
                            .documentElement.clientHeight) {
                            this.sticky = true;
                        }
                    })
                }
            }
        }
    </script>
</x-guest-layout>
