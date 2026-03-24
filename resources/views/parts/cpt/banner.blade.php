{{-- 横幅广告banner --}}
<div x-data="cptBanner()" class="px-4 mx-auto my-3 sm:my-10 max-w-7xl sm:px-16">
    <div class="overflow-hidden w-full">
        <div class="flex " x-ref="swiper" x-on:touchstart="gestureStart" x-on:touchmove="gestureConduct"
            x-on:mousedown="onSwiper" x-on:touchend="gestureEnd"
            x-bind:class="{
                'transition duration-300': transition,
                '-translate-x-0': selectIndex == 0,
                '-translate-x-[100%]': selectIndex == 1,
                '-translate-x-[200%]': selectIndex == 2,
                '-translate-x-[300%]': selectIndex == 3,
                '-translate-x-[400%]': selectIndex == 4,
                '-translate-x-[500%]': selectIndex == 5,
            }">
            {{-- 这个tsqt2首页轮播CPT包站展示到2月7号 --}}
            <div class="w-full flex-none">
                <a class="w-full block" target="_blank" href="{{ env('CPT_URL') }}">
                    <img src="https://b2.ainicheng.com/file/movieimage/img/cpa/sot.banner.png" alt=""
                        class="w-full">
                </a>
            </div>
            @include('parts.cpa.banner_items')
        </div>
    </div>
</div>

<script>
    function cptBanner() {
        return {
            selectIndex: 0,
            startPageX: 0,
            split: [],
            transition: true,
            bannerLenght: 0, //轮播图数量
            gestureStart(e) {
                clearInterval(this.Interval);
                this.transition = false;
                this.startPageX = e.changedTouches[0].pageX; //获取初始坐标
                let swipertransform = getComputedStyle(this.$refs.swiper).transform;
                this.split = swipertransform.split(',');
            },
            gestureConduct(e) {
                let distance = e.changedTouches[0].pageX - this.startPageX; //移动距离
                let translateX = distance + Number(this.split[4]);
                this.$refs.swiper.style.transform = 'translateX(' + translateX + 'px)';
            },
            gestureEnd(e) {
                this.transition = true;
                this.$refs.swiper.style.transform = null;
                let distance = e.changedTouches[0].pageX - this.startPageX;
                if (distance > 30 && this.selectIndex > 0) {
                    this.selectIndex--
                };
                if (distance < -30 && this.selectIndex < 5) {
                    this.selectIndex++
                };
                this.Interval = setInterval(() => {
                    if (this.selectIndex < 3) {
                        this.selectIndex++
                    } else {
                        this.selectIndex = 0;
                    };
                }, 3000);

            },
            onSwiper(ev) {
                clearInterval(this.Interval);
                this.transition = false;
                let e = ev || window.event;
                let mouseX = e.clientX; //鼠标按下的位置
                let swipertransform = getComputedStyle(this.$refs.swiper).transform;
                this.split = swipertransform.split(',');

                window.onmousemove = (ev) => {
                    let e = ev || window.event;
                    let distance = e.clientX - mouseX; //鼠标移动的距离
                    let translateX = distance + Number(this.split[4]);

                    this.$refs.swiper.style.transform = 'translateX(' + translateX + 'px)';

                    return false;
                }
                window.onmouseup = () => {
                    this.transition = true;
                    this.$refs.swiper.style.transform = null;
                    let distance = e.clientX - mouseX; //鼠标移动的距离
                    if (distance > 30 && this.selectIndex > 0) {
                        this.selectIndex--
                    };
                    if (distance < -30 && this.selectIndex < this.bannerLenght) {
                        this.selectIndex++
                    };
                    this.Interval = setInterval(() => {
                        if (this.selectIndex < this.bannerLenght) {
                            this.selectIndex++
                        } else {
                            this.selectIndex = 0;
                        };
                    }, 3000);
                    window.onmousemove = false;
                    return false;
                }
                return false;

            },
            init() {
                this.bannerLenght = this.$refs.swiper.children.length - 1;
                this.Interval = setInterval(() => {
                    if (this.selectIndex < this.bannerLenght) {
                        this.selectIndex++
                    } else {
                        this.selectIndex = 0;
                    };
                }, 3000);
            }
        }
    }
</script>
