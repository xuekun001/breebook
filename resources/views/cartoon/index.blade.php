<x-guest-layout>

    <x-slot name="title">
        漫画 {{ env('APP_NAME_CN') }}
    </x-slot>

    @include('cartoon.parts.nav')
    <div class="bg-[#FFFFFF]">
        @include('parts.cpt.banner')

        <div class="px-4 mx-auto bg-white max-w-7xl sm:px-16">
            <div class="mt-2 sm:mt-8">
                <div class="flex items-center justify-between">
                    <button class="flex items-center justify-between">
                        <svg class="mr-1 h-7 w-7 fill-[#FFBA47]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M511.540966 112.869517a398.706759 398.706759 0 1 0 398.724413 398.689104A398.706759 398.706759 0 0 0 511.540966 112.869517z m210.273103 473.847173c-38.505931 65.641931-134.17931 106.372414-210.096552 106.372413-76.32331 0-172.102621-41.065931-210.573241-107.131586a30.649379 30.649379 0 0 1 52.965517-30.808276c27.436138 47.315862 102.964966 76.694069 157.572414 76.694069 54.324966 0 129.694897-29.14869 157.272276-76.076138a30.596414 30.596414 0 1 1 52.788965 30.967173z"
                                p-id="8790"></path>
                        </svg>
                        <p class="my-5 text-lg">每日最新</p>
                    </button>
                    <button class="flex items-center justify-between">
                        <p class="text-sm text-gray-800">看更多</p>
                        <svg class="mr-1 h-4 w-4 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M456.6 947.3l419.9-419.9c8.2-8.2 8.2-21.5 0-29.7L455.4 76.5c-16.4-16.4-43-16.4-59.3 0-16.4 16.4-16.4 43 0 59.3L765.3 505c4.1 4.1 4.1 10.7 0 14.8l-368 368c-16.4 16.4-16.4 43 0 59.3 16.4 16.6 42.9 16.6 59.3 0.2z"
                                p-id="9719"></path>
                        </svg>
                    </button>
                </div>
                <ul class="grid grid-cols-2 lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-3 gap-x-3 gap-y-5">
                    @foreach ($data['update'] as $cartoon)
                        <li class="">
                            <a href="/cartoon/{{ $cartoon->id }}" class="">
                                <div class="relative">
                                    <img src="{{ $cartoon->cover }}" alt="" class="aspect-[3/4]" />
                                    @if ($cartoon->finished == 1)
                                        <div class="absolute  left-0 top-0 bg-[#2A638C]">
                                            <p class="px-2 py-1 text-xs text-white">完结</p>
                                        </div>
                                    @else
                                        <div class="absolute  left-0 top-0 bg-[#F44336]">
                                            <p class="px-2 py-1 text-xs text-white">连载</p>
                                        </div>
                                    @endif
                                    <div class="absolute bottom-0 left-0 right-0 flex justify-between p-2"
                                        style="background-image: linear-gradient(transparent,rgba(0,0,0,.5));">
                                        <p class=" text-xs text-[#FFF]">{{ $cartoon->author }}</p>
                                        <p class="text-xs text-gray-300">{{ $cartoon->last_chapter }}</p>
                                    </div>
                                </div>
                                <p class="mt-2 mb-1 text-sm text-gray-800">{{ $cartoon->name }}</p>
                                <p class="text-xs text-gray-500">{{ $cartoon->last_chapter }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-8">
                <div class="flex items-center justify-between">
                    <button class="flex items-center justify-between">
                        <svg class="mr-1 h-7 w-7 fill-[#FFBA47]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M511.540966 112.869517a398.706759 398.706759 0 1 0 398.724413 398.689104A398.706759 398.706759 0 0 0 511.540966 112.869517z m210.273103 473.847173c-38.505931 65.641931-134.17931 106.372414-210.096552 106.372413-76.32331 0-172.102621-41.065931-210.573241-107.131586a30.649379 30.649379 0 0 1 52.965517-30.808276c27.436138 47.315862 102.964966 76.694069 157.572414 76.694069 54.324966 0 129.694897-29.14869 157.272276-76.076138a30.596414 30.596414 0 1 1 52.788965 30.967173z"
                                p-id="8790"></path>
                        </svg>
                        <p class="my-5 text-lg">排行榜</p>
                    </button>
                    <button class="flex items-center justify-between">
                        <p class="text-sm text-gray-800">看更多</p>
                        <svg class="mr-1 h-4 w-4 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M456.6 947.3l419.9-419.9c8.2-8.2 8.2-21.5 0-29.7L455.4 76.5c-16.4-16.4-43-16.4-59.3 0-16.4 16.4-16.4 43 0 59.3L765.3 505c4.1 4.1 4.1 10.7 0 14.8l-368 368c-16.4 16.4-16.4 43 0 59.3 16.4 16.6 42.9 16.6 59.3 0.2z"
                                p-id="9719"></path>
                        </svg>
                    </button>
                </div>
                <ul class="grid grid-cols-2 lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-3 gap-x-3 gap-y-5">
                    @foreach ($data['continue'] as $cartoon)
                        <li class="">
                            <a href="/cartoon/{{ $cartoon->id }}" class="">
                                <div class="relative">
                                    <img src="{{ $cartoon->cover }}" alt="" class="aspect-[3/4]" />
                                    @if ($cartoon->finished == 1)
                                        <div class="absolute  left-0 top-0 bg-[#2A638C]">
                                            <p class="px-2 py-1 text-xs text-white">完结</p>
                                        </div>
                                    @else
                                        <div class="absolute  left-0 top-0 bg-[#F44336]">
                                            <p class="px-2 py-1 text-xs text-white">连载</p>
                                        </div>
                                    @endif
                                    <div class="absolute bottom-0 left-0 right-0 flex justify-between p-2"
                                        style="background-image: linear-gradient(transparent,rgba(0,0,0,.5));">
                                        <p class=" text-xs text-[#FFF]">{{ $cartoon->author }}</p>
                                        <p class="text-xs text-gray-300">{{ $cartoon->last_chapter }}</p>
                                    </div>
                                </div>
                                <p class="mt-2 mb-1 text-sm text-gray-800">{{ $cartoon->name }}</p>
                                <p class="text-xs text-gray-500">{{ $cartoon->last_chapter }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-8">
                <div class="flex items-center justify-between">
                    <button class="flex items-center justify-between">
                        <svg class="mr-1 h-7 w-7 fill-[#FFBA47]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M511.540966 112.869517a398.706759 398.706759 0 1 0 398.724413 398.689104A398.706759 398.706759 0 0 0 511.540966 112.869517z m210.273103 473.847173c-38.505931 65.641931-134.17931 106.372414-210.096552 106.372413-76.32331 0-172.102621-41.065931-210.573241-107.131586a30.649379 30.649379 0 0 1 52.965517-30.808276c27.436138 47.315862 102.964966 76.694069 157.572414 76.694069 54.324966 0 129.694897-29.14869 157.272276-76.076138a30.596414 30.596414 0 1 1 52.788965 30.967173z"
                                p-id="8790"></path>
                        </svg>
                        <p class="my-5 text-lg">猜你喜欢</p>
                    </button>
                    <button class="flex items-center justify-between">

                        <p class="text-sm text-gray-800">看更多</p>
                        <svg class="mr-1 h-4 w-4 fill-[#333]" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M456.6 947.3l419.9-419.9c8.2-8.2 8.2-21.5 0-29.7L455.4 76.5c-16.4-16.4-43-16.4-59.3 0-16.4 16.4-16.4 43 0 59.3L765.3 505c4.1 4.1 4.1 10.7 0 14.8l-368 368c-16.4 16.4-16.4 43 0 59.3 16.4 16.6 42.9 16.6 59.3 0.2z"
                                p-id="9719"></path>
                        </svg>
                    </button>
                </div>
                <ul class="grid grid-cols-2 lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-3 gap-x-3 gap-y-5">
                    @foreach ($data['recommend'] as $cartoon)
                        <li class="">
                            <a href="/cartoon/{{ $cartoon->id }}" class="">
                                <div class="relative">
                                    <img src="{{ $cartoon->cover }}" alt="" class="aspect-[3/4]" />
                                    @if ($cartoon->finished == 1)
                                        <div class="absolute  left-0 top-0 bg-[#2A638C]">
                                            <p class="px-2 py-1 text-xs text-white">完结</p>
                                        </div>
                                    @else
                                        <div class="absolute  left-0 top-0 bg-[#F44336]">
                                            <p class="px-2 py-1 text-xs text-white">连载</p>
                                        </div>
                                    @endif
                                    <div class="absolute bottom-0 left-0 right-0 flex justify-between p-2"
                                        style="background-image: linear-gradient(transparent,rgba(0,0,0,.5));">
                                        <p class=" text-xs text-[#FFF]">{{ $cartoon->author }}</p>
                                        <p class="text-xs text-gray-300">{{ $cartoon->last_chapter }}</p>
                                    </div>
                                </div>
                                <p class="mt-2 mb-1 text-sm text-gray-800">{{ $cartoon->name }}</p>
                                <p class="text-xs text-gray-500">{{ $cartoon->last_chapter }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="flex flex-col items-center mt-12">
                <img src="/img/boylovetop.jpg" class="w-full lg:w-[960px]" />
            </div>
        </div>

        @include('cartoon.parts.footer')
    </div>
</x-guest-layout>
