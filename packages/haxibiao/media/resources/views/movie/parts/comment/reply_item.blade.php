<div class="flex py-2" x-data="{ liked: true, count_like: 1, reply: false }">
    <a href="#" class="overflow-hidden rounded-full h-7 w-7">
        <img src="{{ pwa_asset('/images/movie/noavatar.png') }}" alt="头像" class="object-cover w-full h-full" />
    </a>
    <div class="w-full ml-2">
        <p class="text-[13px] text-black">
            <span class="text-sm text-slate-600">
                @if ($reply_user ?? null)
                    <span>
                        <a href="#" class="hover:text-[#29b6f6]">匿名用户3</a>
                        <span class="mx-1">回复</span>
                    </span>
                @endif
                <a href="#" class="hover:text-[#29b6f6]">匿名用户2</a>
            </span>
            ：
            <span>评论2评论2评论2</span>
        </p>
        <div class="flex items-center mt-1 text-xs text-slate-400">
            <span class="mr-4">03-12</span>
            <div class="flex items-center mr-4 cursor-pointer">
                <svg x-show="liked" class="h-5 w-5 fill-red-400 pb-[2px]" viewBox="0 0 1024 1024"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M581.674667 170.666667c6.72 0 18.538667 1.429333 27.584 4.352 44.544 14.442667 70.186667 61.76 59.797333 109.12l-1.066667 4.437333-39.701333 148.906667h157.269333c19.093333 0 37.973333 7.082667 50.773334 21.248 14.293333 15.829333 19.861333 36.778667 15.616 57.109333l-1.066667 4.352-82.922667 295.253333a51.882667 51.882667 0 0 1-46.08 37.76l-3.84 0.128H298.666667V452.501333c84.949333-18.389333 209.194667-244.373333 209.194666-244.373333C525.525333 184.170667 546.944 170.666667 581.674667 170.666667zM234.666667 448v405.333333H170.666667V448h64z">
                    </path>
                </svg>
                <svg x-show="!liked" class="h-5 w-5 fill-slate-400 pb-[2px]" viewBox="0 0 1024 1024"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M581.674667 170.666667c6.72 0 18.538667 1.429333 27.584 4.352 44.544 14.442667 70.186667 61.76 59.797333 109.12l-1.066667 4.437333-39.701333 148.906667h157.269333c19.093333 0 37.973333 7.082667 50.773334 21.248 14.293333 15.829333 19.861333 36.778667 15.616 57.109333l-1.066667 4.352-82.922667 295.253333a51.882667 51.882667 0 0 1-46.08 37.76l-3.84 0.128H298.666667V452.501333c84.949333-18.389333 209.194667-244.373333 209.194666-244.373333C525.525333 184.170667 546.944 170.666667 581.674667 170.666667zM234.666667 448v405.333333H170.666667V448h64z m347.008-213.333333c-9.6 0-13.546667 1.109333-18.453334 6.613333l-1.706666 2.005333-8.064 14.08-8.64 14.613334a1342.848 1342.848 0 0 1-63.189334 96.426666c-24.512 33.92-48.597333 63.146667-72.234666 86.464-15.722667 15.509333-31.146667 28.437333-46.72 38.464V789.333333h346.154666L789.333333 502.485333c0-0.277333-0.128-0.448-0.490666-0.853333 0.298667 0.341333-0.853333-0.149333-3.285334-0.149333H544.981333l61.162667-229.44c4.394667-16.426667-3.626667-31.936-16.597333-36.138667a46.016 46.016 0 0 0-7.893334-1.237333z">
                    </path>
                </svg>
                <span class="ml-[2px]" x-text="count_like"></span>
            </div>
            <div class="flex items-center cursor-pointer" @click="reply = !reply">
                <svg class="w-5 h-5 fill-slate-400" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M810.667 213.333a64 64 0 0 1 64 64V704a64 64 0 0 1-64 64H478.336l-146.645 96.107a21.333 21.333 0 0 1-33.024-17.856V768h-85.334a64 64 0 0 1-64-64V277.333a64 64 0 0 1 64-64h597.334z m0 64H213.333V704h149.334v63.296L459.243 704h351.424V277.333z m-271.36 213.334v64h-176.64v-64h176.64z m122.026-128v64H362.667v-64h298.666z">
                    </path>
                </svg>
                <span class="ml-[2px]">回复</span>
            </div>
        </div>
        <div class="mt-2" x-show="reply" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90">
            @include('movie.parts.comment.input')
        </div>
    </div>
</div>
