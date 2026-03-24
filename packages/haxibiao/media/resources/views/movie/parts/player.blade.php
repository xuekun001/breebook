<div class="w-full bg-[#1c1d30]" x-data="player()">
    <div class="flex flex-col lg:flex-row">
        <div class="relative w-full transition-all duration-300 ease-in-out"
            :class="{ 'w-full': !Sidebar, 'lg:w-3/4': Sidebar, }">
            {{-- <video class="w-full " controls>
                <source src="" type="video/mp4">
            </video> --}}

            <div id="player" class="w-full sm:h-[32rem] h-[16rem]"></div>

            <div class="w-full h-12 bg-[#0f0f1e] flex p-2 items-center justify-between">
                <div class="flex items-center">
                    <button class="items-center hidden mr-3 text-center focus:outline-none sm:flex">
                        <svg class="inline-block w-5 h-5" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1014.88968 411.786477l-364.412811-400.854093c-14.576512-14.576512-36.441281-14.576512-51.017794 0C584.882562 25.508897 584.882562 32.797153 584.882562 47.373665l0 211.359431c-298.818505 0-583.060498 247.800712-583.060498 546.619217 0 80.170819 36.441281 182.206406 72.882562 218.647687 43.729537-225.935943 269.66548-400.854093 510.177936-400.854093 0 21.864769 0 218.647687 0 218.647687 0 7.288256 0 14.576512 7.288256 29.153025 14.576512 14.576512 43.729537 7.288256 51.017794 0l364.412811-393.565836C1022.177936 462.80427 1022.177936 448.227758 1022.177936 440.939502 1022.177936 433.651246 1022.177936 419.074733 1014.88968 411.786477z"
                                fill="#999"></path>
                        </svg>
                        <p class="inline-block text-sm text-gray-400">分享</p>
                    </button>
                    <a href="/apps" class="items-center hidden mr-3 text-center focus:outline-none sm:flex">
                        <svg class="inline-block w-5 h-5" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M776.676 1010.080h-479.92c-28.332 0-51.33-22.999-51.33-51.33v-891.12c0-28.332 22.999-51.33 51.33-51.33h479.92c28.332 0 51.33 22.999 51.33 51.33v891.12c0 28.332-22.999 51.33-51.33 51.33v0zM536.576 958.751c19.073 0 34.221-15.426 34.221-34.221s-15.426-34.221-34.221-34.221-34.221 15.426-34.221 34.221 15.426 34.221 34.221 34.221v0zM776.676 118.96h-479.92v719.742h479.641v-719.742h0.279z"
                                fill="#999"></path>
                        </svg>
                        <p class="inline-block text-sm text-gray-400">下载APP</p>
                    </a>
                    <button class="items-center hidden mr-3 text-center focus:outline-none sm:flex">
                        <svg class="inline-block w-6 h-6" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M832 629.333333V789.333333a64 64 0 0 1-64 64H234.666667a64 64 0 0 1-64-64v-160h661.333333zM788.352 171.861333l38.656 144.256-419.285333 109.824h-0.64l-0.064 0.213334-1.877334 0.490666h1.664l-53.824 137.813334 2.24 0.853333H170.666667L170.666667 426.666667h0.085333l-21.781333-83.968a64 64 0 0 1 45.376-77.909334l515.626666-138.176a64 64 0 0 1 78.378667 45.248zM832 426.666667v138.666666H613.546667l55.68-138.666666H832z m-357.888-0.042667h126.144l-55.274667 137.813333 2.24 0.874667h-126.08l52.970667-138.666667zM726.528 188.437333l-515.626667 138.154667 20.629334 79.424 516.992-135.488-21.973334-82.090667z"
                                fill="#999"></path>
                        </svg>
                        <p class="inline-block text-sm text-gray-400">剪辑</p>
                    </button>
                </div>
                <div class="flex items-center">
                    <button class="flex items-center mr-3 text-center focus:outline-none">
                        <svg class="inline-block w-5 h-4" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M272.448 472.064l399.232-399.232c22.08-22.08 57.792-22.08 79.872 0 22.016 22.016 22.08 57.792 0 79.872l-359.296 359.296 359.296 359.296c22.016 22.016 22.08 57.792 0 79.872s-57.792 22.016-79.872 0l-399.232-399.232c-22.016-22.08-22.016-57.792 0-79.872z"
                                fill="#999"></path>
                        </svg>
                        <p class="hidden text-sm text-gray-400 sm:inline-block">上集</p>
                    </button>
                    <button class="flex items-center mr-3 text-center focus:outline-none">
                        <svg class="inline-block w-5 h-4" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M751.552 551.936l-399.232 399.232c-22.08 22.08-57.792 22.08-79.872 0-22.016-22.016-22.08-57.792 0-79.872l359.296-359.296-359.296-359.296c-22.016-22.016-22.08-57.792 0-79.872s57.792-22.016 79.872 0l399.232 399.232c22.016 22.08 22.016 57.792 0 79.872z"
                                fill="#999"></path>
                        </svg>
                        <p class="hidden text-sm text-gray-400 sm:inline-block">下集</p>
                    </button>
                </div>
            </div>

            {{-- 侧边收展 --}}
            <div x-on:click="Sidebar = true" x-show="!Sidebar"
                class="absolute right-0 items-center hidden w-3 h-12 bg-gray-400 inset-y-1/2 lg:flex rounded-l-md"
                style="z-index:999;">
                <svg class="inline-block w-3 h-3" viewBox="0 0 1024 1024" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M272.448 472.064l399.232-399.232c22.08-22.08 57.792-22.08 79.872 0 22.016 22.016 22.08 57.792 0 79.872l-359.296 359.296 359.296 359.296c22.016 22.016 22.08 57.792 0 79.872s-57.792 22.016-79.872 0l-399.232-399.232c-22.016-22.08-22.016-57.792 0-79.872z"
                        fill="#eee"></path>
                </svg>
            </div>
        </div>



        <div x-show.transition.origin.right.duration.200ms="Sidebar" class="relative p-2 lg:w-1/4 full ">
            <div class="">
                <p class="inline-block mr-2 text-lg text-gray-200 sm:text-2xl">{{ $movie->name }}</p>
                <p class="text-lg text-[#ff5c38] inline-block">第1集</p>
            </div>
            <div class="flex justify-between my-2">
                <p class="text-sm text-gray-400">{{ $movie->score }}分 / {{ $movie->region ?? '未知' }} /
                    {{ $movie->type_name ?? '未知' }}</p>
                <div class="relative mr-6">
                    <button class="focus:outline-none" x-ref="button" x-on:click="toggle()"
                        x-on:keydown.escape.prevent.stop="close($refs.button)"
                        x-on:focusin.window="! $refs.panel.contains($event.target) && close()">
                        <p class="inline-block text-sm text-red-500" x-text="playLine.name"></p>
                        <svg class="inline-block w-3 h-4" viewBox="0 0 1024 1024" version="1.1"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M511.5 789.9 80.6 359c-22.8-22.8-22.8-59.8 0-82.6 22.8-22.8 59.8-22.8 82.6 0l348.3 348.3 348.3-348.3c22.8-22.8 59.8-22.8 82.6 0 22.8 22.8 22.8 59.8 0 82.6L511.5 789.9 511.5 789.9zM511.5 789.9"
                                fill="#ef4444"></path>
                        </svg>
                    </button>
                    <div class="absolute -right-5" x-on:click.outside="LinePopup = false" x-ref="panel"
                        x-show="LinePopup" x-transition.origin.top.left>
                        <div
                            style="width:0px; height: 0px; margin:auto; border: 5px solid; border-color:transparent transparent #f3f4f6;">
                        </div>
                        <ul class="py-4 bg-gray-100 rounded-lg shadow w-28 " x-on:click.outside="close($refs.button)">
                            {{-- @foreach ($movie->play_lines as $line)
                                <li class="w-full text-sm leading-8 text-center text-blue-500 hover:bg-blue-100">
                                    <a>{{ data_get($line, 'name') }}</a>
                                </li>
                            @endforeach --}}
                            <template x-for="item in playLines">
                                <li class="w-full text-sm leading-8 text-center "
                                    :class="{
                                        'text-gray-400': item.name == playLine
                                            .name,
                                        'text-blue-500 hover:bg-blue-100': item.name != playLine.name
                                    }">
                                    <button :class="{ 'cursor-not-allowed': item.name == playLine.name }"
                                        x-on:click="lineSwitching(item)" class="focus:outline-none">
                                        <a x-text='item.name'></a>
                                    </button>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-6 gap-2 overflow-auto xl:max-h-80 max-h-64 lg:ml-3">
                {{-- @foreach ($movie->series as $serie)
                    <div
                        class=" h-10 bg-gray-900 text-[#ff5c38] rounded flex items-center justify-center cursor-pointer">
                        <span class="text-sm">{{ $loop->index + 1 }}</span>
                    </div>
                @endforeach --}}
                <template x-for="(item,index) in Episodes">
                    <div x-on:click="episodeSwitch(index)"
                        class="flex items-center justify-center h-10 rounded cursor-pointer hover:bg-gray-900"
                        :class="{
                            'bg-gray-900 text-[#ff5c38]': EpisodeIndex ==
                                index,
                            'text-gray-200 hover:text-[#ff5c38]': EpisodeIndex != index
                        }">
                        <span x-text="index+1" class="text-sm"></span>
                    </div>
                </template>
            </div>
            <div x-on:click="Sidebar = false"
                class="absolute left-0 items-center hidden w-3 h-12 bg-gray-400 inset-y-1/2 lg:flex rounded-r-md">
                <svg class="inline-block w-3 h-3" viewBox="0 0 1024 1024" version="1.1"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M751.552 551.936l-399.232 399.232c-22.08 22.08-57.792 22.08-79.872 0-22.016-22.016-22.08-57.792 0-79.872l359.296-359.296-359.296-359.296c-22.016-22.016-22.08-57.792 0-79.872s57.792-22.016 79.872 0l399.232 399.232c22.016 22.08 22.016 57.792 0 79.872z"
                        fill="#eee"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        var movie = {{ Illuminate\Support\Js::from($movie) }};

        function player() {
            return {
                LinePopup: false,
                Sidebar: true,
                player: null,
                playLines: movie.play_lines, //线路列表
                Episodes: movie.series, //剧集列表
                playLine: null, //线路
                EpisodeIndex: 0, //集数下标
                m3u8: "{{ env('FALLBACK_MOVIE', 'https://v4.cdtlas.com/20211119/WXeyqkiU/index.m3u8') }}",
                init() {
                    this.playLine = movie?.play_lines[0] ?? {
                        name: '暂无线路'
                    };
                    console.log('playLine', this.playLine);
                    this.m3u8 = this.playLine.data[this.EpisodeIndex].url;
                    console.log('m3u8', this.m3u8);
                    this.player = new HlsJsPlayer({
                        id: 'player',
                        url: this.m3u8,
                        autoplay: true,
                        fluid: true,
                        playbackRate: [0.5, 0.75, 1, 1.5, 2],
                    })
                },
                //线路切换
                lineSwitching(line) {
                    if (line.name == this.playLine.name) return;
                    this.LinePopup = false;
                    this.playLine = line;
                    console.log('线路切换', line.name);
                    this.Episodes = this.playLine.data;
                    var line_url = this.Episodes[this.EpisodeIndex].url;
                    this.player.src = line_url;
                    console.log('线路地址', line_url);
                },
                //集数切换
                episodeSwitch(index) {
                    this.EpisodeIndex = index;
                    var serie_url = this.Episodes[this.EpisodeIndex].url;
                    this.player.src = serie_url;
                    console.log('集数切换', index + 1);
                    console.log('剧集地址', serie_url);
                },
                toggle() {
                    if (this.LinePopup) {
                        return this.close()
                    }

                    this.$refs.button.focus()

                    this.LinePopup = true
                },
                close(focusAfter) {
                    if (!this.open) return

                    this.LinePopup = false

                    focusAfter && focusAfter.focus()
                }
            }
        }
    </script>
@endpush
