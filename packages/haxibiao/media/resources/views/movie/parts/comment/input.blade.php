<div class="w-full h-[88px] rounded overflow-hidden bg-slate-100" x-data="{ login: true }">
    <div x-show="!login" class="flex items-center justify-center w-full h-full text-sm text-black">
        <p>请先<a href="#" class="text-[#29b6f6] font-bold text-base mx-1">登录</a>后发表评论(・ω・)
        </p>
    </div>
    <div x-show="login" class="w-full h-full overflow-hidden">
        <div class="w-full h-[50px] overflow-hidden">
            <textarea placeholder="我来说两句" maxlength="220"
                class="w-full h-full p-1 m-0 text-sm text-black border-0 resize-none bg-slate-100 focus:outline-none placeholder:text-slate-400"></textarea>
        </div>
        <div class="w-full h-[30px] flex justify-end items-center pr-2">
            <span class="mr-3 text-xs text-slate-400">0/220</span>
            <button class="px-5 py-1 text-xs text-white bg-red-400 rounded-full">发表</button>
        </div>
    </div>
</div>