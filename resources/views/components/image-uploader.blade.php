<div
    x-data="{
        files: [],
        isDropping: false,
        handleFiles(fileList) {
            Array.from(fileList).forEach(file => {
                if (!file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.files.push({
                        id: 'file_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9),
                        file: file,
                        name: file.name,
                        size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
                        url: e.target.result,
                        type: 'gallery', // default type
                        caption: ''
                    });
                };
                reader.readAsDataURL(file);
            });
        },
        removeFile(index) {
            this.files.splice(index, 1);
        },
        syncInput(event) {
            this.handleFiles(event.target.files);
        }
    }"
    class="w-full space-y-4"
>
    <!-- Drop Zone -->
    <div
        @dragover.prevent="isDropping = true"
        @dragleave.prevent="isDropping = false"
        @drop.prevent="isDropping = false; handleFiles($event.dataTransfer.files)"
        :class="isDropping ? 'border-amber-600 bg-amber-50/40 ring-2 ring-amber-500/20' : 'border-stone-300 hover:border-stone-400 bg-[#faf8f5]'"
        class="relative border-2 border-dashed rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer group"
        @click="$refs.fileInput.click()"
    >
        <input
            x-ref="fileInput"
            type="file"
            name="new_images[]"
            multiple
            accept="image/png,image/jpeg,image/webp,image/avif"
            class="hidden"
            @change="syncInput($event)"
        />

        <div class="flex flex-col items-center justify-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-600 group-hover:scale-105 transition-transform duration-200 shadow-sm">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-stone-800">
                    Click to upload renders or drag and drop
                </p>
                <p class="text-xs text-stone-500 mt-1">
                    4K Renders, Architectural Photography, Floor Plans (JPG, PNG, WebP up to 25MB each)
                </p>
                <p class="text-[11px] text-stone-400 mt-0.5">
                    Images will be automatically converted to optimized WebP & responsive thumbnails on save
                </p>
            </div>
        </div>
    </div>

    <!-- Live Preview Grid of Selected Images -->
    <template x-if="files.length > 0">
        <div class="space-y-3">
            <div class="flex items-center justify-between text-xs font-semibold text-stone-600 uppercase tracking-wider px-1">
                <span>Selected New Files (<span x-text="files.length"></span>)</span>
                <span class="text-stone-400 lowercase font-normal">Assign role: Gallery, Before, After, or Floor Plan</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="(item, index) in files" :key="item.id">
                    <div class="relative bg-white border border-stone-200/90 rounded-2xl p-3 shadow-sm hover:shadow-md transition-shadow duration-200 space-y-3">
                        <!-- Image Preview -->
                        <div class="relative aspect-[16/10] w-full rounded-xl overflow-hidden bg-stone-100 border border-stone-200/50">
                            <img :src="item.url" :alt="item.name" class="w-full h-full object-cover">
                            
                            <!-- Remove Button -->
                            <button
                                type="button"
                                @click="removeFile(index)"
                                class="absolute top-2 right-2 w-7 h-7 rounded-full bg-stone-900/80 hover:bg-red-700 text-white flex items-center justify-center transition-colors shadow-md"
                                title="Remove file"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <!-- Size Pill -->
                            <div class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-stone-900/70 backdrop-blur-sm text-[10px] text-stone-200" x-text="item.size"></div>
                        </div>

                        <!-- Type Selector (Gallery / Before / After / Floor Plan) -->
                        <div>
                            <label class="block text-[11px] font-medium text-stone-500 uppercase tracking-wider mb-1">
                                Image Purpose:
                            </label>
                            <select
                                :name="'new_image_types[' + index + ']'"
                                x-model="item.type"
                                class="w-full text-xs rounded-lg border-stone-200 bg-stone-50/50 py-1.5 px-2.5 focus:border-stone-500 focus:ring-1 focus:ring-stone-500 text-stone-800 font-medium"
                            >
                                <option value="gallery">Gallery Render</option>
                                <option value="before">Before (Raw / Construction)</option>
                                <option value="after">After (Finished Space)</option>
                                <option value="floor_plan">2D / 3D Floor Plan</option>
                            </select>
                        </div>

                        <!-- Optional Caption -->
                        <div>
                            <input
                                type="text"
                                :name="'new_image_captions[' + index + ']'"
                                x-model="item.caption"
                                placeholder="Optional architectural caption..."
                                class="w-full text-xs rounded-lg border-stone-200 bg-stone-50/50 py-1.5 px-2.5 placeholder-stone-400 focus:border-stone-500 focus:ring-1 focus:ring-stone-500 text-stone-700"
                            />
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>
