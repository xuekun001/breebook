<script>
    function app() {
        return {
            open: false,
            isTop: false,
            showHeader: true,
            init() {
                //监听页面到底部时弹出菜单
                window.addEventListener("scroll", () => {
                    if (document.documentElement.scrollTop > 100 && this.isTop == false) {
                        this.isTop = true;
                        this.showHeader = false;
                    } else if (document.documentElement.scrollTop < 100 && this.isTop == true) {
                        this.isTop = false;
                        this.showHeader = true;
                    }
                })
            },
            scrollTop() {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                })
            }
        }
    }
</script>
