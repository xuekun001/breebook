<nav id="head" class="h-20 bg-white shadow-md">
    <div class="items-center justify-between h-20 px-5 mx-auto max-w-7xl">
        <div class="flex flex-col items-center justify-between w-full h-20 sm:flex-row">
            <div class="flex items-center w-full sm:w-auto">
                <a href="/">
                    <img src="https://hanman.pages.dev/mfhm.png" alt="" class="h-8 aspect-[240/73] md:h-16" />
                </a>
                <ul class="flex items-center h-10 sm:h-16">
                    <li class="hidden h-full px-2 sm:px-5 md:block">
                        <a href="/" class="flex items-center h-full">
                            <p class="text-gray-800 truncate duration-500">首页</p>
                        </a>
                    </li>
                    <li class="h-full px-2 sm:px-5">
                        <a href="/cartoon/all?status=1" class="flex items-center h-full">
                            <p class="text-gray-800 truncate duration-500">更新</p>
                        </a>
                    </li>
                    <li class="h-full px-2 sm:px-5">
                        <a href="/cartoon/all?status=2" class="flex items-center h-full">
                            <p class="text-gray-800 truncate duration-500">连载</p>
                        </a>
                    </li>
                    <li class="h-full px-2 sm:px-5">
                        <a href="/cartoon/all?status=3" class="flex items-center h-full">
                            <p class="text-gray-800 truncate duration-500">已完结</p>
                        </a>
                    </li>
                    <li class="h-full px-2 sm:px-5">
                        <a href="{{ env('CPA_APP') }}" class="flex items-center h-full">
                            <p class="text-gray-800 truncate duration-500">APP下载</p>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="flex items-center w-full mb-2 sm:mb-0 sm:w-auto">
                <div
                    class="w-full h-8 mr-3 overflow-hidden duration-300 ease-in bg-gray-100 rounded-l-full focus-within:shadow-gary-200 focus-within:shadow-md sm:h-9 sm:w-48">
                    <form method="get" action="/cartoon/search" class="flex items-center h-full">
                        <input placeholder="请输入关键词" name="q"
                            class="m-0 ml-5 h-full w-full bg-[#F2F3F6] py-0 text-sm text-black placeholder:text-gray-500 focus:outline-none" />
                        <button type="submit" class="h-full w-10 bg-[#EFEFEF]">
                            <svg class="mx-2 h-6 w-6 fill-[#6B6B6B]" viewBox="0 0 1024 1024"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M469.333 192c153.174 0 277.334 124.16 277.334 277.333 0 68.054-24.534 130.411-65.216 178.688L846.336 818.24l-48.341 49.877L630.4 695.125a276.053 276.053 0 0 1-161.067 51.542C316.16 746.667 192 622.507 192 469.333S316.16 192 469.333 192z m0 64C351.51 256 256 351.51 256 469.333s95.51 213.334 213.333 213.334 213.334-95.51 213.334-213.334S587.157 256 469.333 256z">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
                <button type="submit" class="w-10 h-full">
                    <svg class="mx-2 h-6 w-6 fill-[#6B6B6B]" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M512 58.181818A453.818182 453.818182 0 1 1 58.181818 512 454.516364 454.516364 0 0 1 512 58.181818M512 0a512 512 0 1 0 512 512A512 512 0 0 0 512 0z m219.694545 759.156364a29.090909 29.090909 0 0 0-34.676363-46.545455 309.527273 309.527273 0 0 1-369.803637 0 29.090909 29.090909 0 1 0-34.90909 46.545455 367.709091 367.709091 0 0 0 439.38909 0z"
                            p-id="5509"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
