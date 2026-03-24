<div id="spinner" class="flex items-center justify-center" x-data="{ loading:true }" x-init="()=>{
loading=false; window.addEventListener('beforeunload', (event) => { loading=true });
}">
    <div x-show="loading" class="flex items-center justify-center p-2">
        <div class="w-10 h-10 border-b-2 border-blue-400 rounded-full animate-spin"></div>
    </div>
</div>
