<div
    x-data="{
        isOpen: false,
        activeImage: '',
        activeCaption: '',
        activeIndex: 0,
        images: [],
        open(imagesList, index = 0) {
            this.images = imagesList;
            this.activeIndex = index;
            this.activeImage = imagesList[index].url;
            this.activeCaption = imagesList[index].caption || '';
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.isOpen = false;
            document.body.style.overflow = '';
        },
        next() {
            if (this.activeIndex < this.images.length - 1) {
                this.activeIndex++;
            } else {
                this.activeIndex = 0;
            }
            this.updateCurrent();
        },
        prev() {
            if (this.activeIndex > 0) {
                this.activeIndex--;
            } else {
                this.activeIndex = this.images.length - 1;
            }
            this.updateCurrent();
        },
        updateCurrent() {
            this.activeImage = this.images[this.activeIndex].url;
            this.activeCaption = this.images[this.activeIndex].caption || '';
        }
    }"
    @open-lightbox.window="open($event.detail.images, $event.detail.index || 0)"
    @keydown.escape.window="close()"
    @keydown.arrow-right.window="if(isOpen) next()"
    @keydown.arrow-left.window="if(isOpen) prev()"
    x-show="isOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/95 backdrop-blur-xl select-none"
>
    <!-- Top Bar Controls -->
    <div class="absolute top-0 inset-x-0 p-6 flex items-center justify-between z-10 text-stone-300">
        <div class="text-xs uppercase tracking-widest font-mono text-stone-400">
            <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
        </div>

        <button
            @click="close()"
            class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-all duration-200"
            title="Close Lightbox"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Main Active Image -->
    <div class="relative max-w-7xl max-h-[85vh] w-full px-4 flex items-center justify-center">
        <!-- Prev Button -->
        <button
            @click="prev()"
            x-show="images.length > 1"
            class="absolute left-6 z-10 w-12 h-12 rounded-full bg-stone-900/60 hover:bg-stone-900/90 text-white flex items-center justify-center backdrop-blur-md transition-all shadow-xl"
            title="Previous"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <div class="flex flex-col items-center">
            <img
                :src="activeImage"
                :alt="activeCaption"
                class="max-h-[75vh] max-w-full rounded-xl object-contain shadow-2xl border border-white/10"
            />
            <p
                x-show="activeCaption"
                x-text="activeCaption"
                class="mt-4 text-sm text-stone-300 text-center max-w-xl font-light tracking-wide"
            ></p>
        </div>

        <!-- Next Button -->
        <button
            @click="next()"
            x-show="images.length > 1"
            class="absolute right-6 z-10 w-12 h-12 rounded-full bg-stone-900/60 hover:bg-stone-900/90 text-white flex items-center justify-center backdrop-blur-md transition-all shadow-xl"
            title="Next"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>
</div>
