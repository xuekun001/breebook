<x-guest-layout>

    <x-slot name="title">
        全部漫画
    </x-slot>

    <div class="bg-[#FFFFFF]">

        @include('cartoon.parts.nav')
        @include('parts.cpa.banner')

        <div class="px-4 mx-auto bg-white max-w-7xl sm:px-16">
            <div class="mt-8">
                <div class="flex items-center justify-between">
                    <p class="my-3 text-lg">漫画分类</p>
                </div>
                <div class="m-2">
                    {{-- <ul class="flex pt-4 pb-3 pl-3 border-b-2 border-dotted">
                        <li class="my-2 mr-5 rounded-sm bg-[#FFBF99]">
                            <a href="/cartoon" class="px-2 py-1 text-sm text-[#406B8E]">全部</a>
                        </li>
                        <li class="my-2 mr-5 rounded-sm">
                            <a href="/cartoon" class="px-2 py-1 text-sm text-gray-700">连载中</a>
                        </li>
                        <li class="my-2 mr-5 rounded-sm">
                            <a href="/cartoon" class="px-2 py-1 text-sm text-gray-700">已完结</a>
                        </li>
                    </ul>
                    <ul class="flex pt-4 pb-3 pl-3 border-b-2 border-dotted">
                        <li class="my-2 mr-5 rounded-sm bg-[#FFBF99]">
                            <a href="/cartoon" class="px-2 py-1 text-sm text-[#406B8E]">全部</a>
                        </li>
                        <li class="my-2 mr-5 rounded-sm">
                            <a href="#" class="px-2 py-1 text-sm text-gray-700">清水</a>
                        </li>
                        <li class="my-2 mr-5 rounded-sm">
                            <a href="#" class="px-2 py-1 text-sm text-gray-700">有肉</a>
                        </li>
                    </ul> --}}
                    <ul class="flex flex-wrap pt-3 pb-3 pl-3 overflow-hidden border-b-2 border-dotted"
                        x-bind:class="{ 'h-24': !open, 'h-auto': open }">
                        <li class="my-2 mr-5 rounded-sm bg-[#FFBF99] self-start">
                            <a href="/cartoon" class="px-2 py-1 text-sm text-[#406B8E]">全部</a>
                        </li>
                        @foreach ($data['types'] as $type => $value)
                            <li class="my-2 mr-5 rounded-sm">
                                <a href="/cartoon?type={{ $type }}" class="px-2 py-1 text-sm text-gray-700">
                                    {{ $type }} <span class="text-[#770088]">({{ $value }})</span></a>
                            </li>
                        @endforeach
                    </ul>
                    <button class="w-full focus:outline-none" x-on:click="open = !open">
                        <p class="mt-2 text-sm text-[#BD8D71]" x-text="open==false? '展开':'收起'"></p>
                    </button>
                </div>

                <ul class="grid grid-cols-2 lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-3 gap-x-3 gap-y-5">
                    @foreach ($data['all'] as $cartoon)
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

                <div class="mt-8">
                    {!! $data['all']->appends(['type' => request('type')])->links() !!}
                </div>
            </div>
            <div class="flex flex-col items-center mt-12">
                <img src="/img/boylovetop.jpg" class="w-full lg:w-[960px]" />
            </div>
        </div>

        @include('cartoon.parts.footer')


    </div>

</x-guest-layout>
