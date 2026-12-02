<script>
    import { FieldtypeMixin as Fieldtype } from '@statamic/cms';
    import { Button, Input } from '@statamic/cms/ui';

    export default {
        mixins: [Fieldtype],

        components: { Button, Input },

        data() {
            return { copied: false };
        },

        computed: {
            labels() {
                return this.meta?.labels ?? {};
            },
        },

        methods: {
            async copy() {
                try {
                    await navigator.clipboard.writeText(this.meta.url);
                    this.copied = true;
                    setTimeout(() => (this.copied = false), 2000);
                } catch (e) {

                }
            },

            save(blob, extension) {
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `short-link-${this.meta.code}.${extension}`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(link.href), 1000);
            },

            downloadSvg() {
                this.save(new Blob([this.meta.qr], { type: 'image/svg+xml;charset=utf-8' }), 'svg');
            },

            downloadPng() {
                const size = 1024;
                const url = URL.createObjectURL(new Blob([this.meta.qr], { type: 'image/svg+xml;charset=utf-8' }));
                const image = new Image();

                image.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = canvas.height = size;
                    const context = canvas.getContext('2d');
                    context.fillStyle = '#fff';
                    context.fillRect(0, 0, size, size);
                    context.imageSmoothingEnabled = false;
                    context.drawImage(image, 0, 0, size, size);
                    URL.revokeObjectURL(url);
                    canvas.toBlob((blob) => blob && this.save(blob, 'png'), 'image/png');
                };

                image.src = url;
            },
        },
    };
</script>

<template>
    <div>
        <p v-if="!meta?.url" class="text-sm text-gray-600 dark:text-gray-400">
            {{ labels.pending }}
        </p>

        <div v-else class="space-y-4">
            <div class="flex items-center gap-2">
                <Input class="flex-1" :model-value="meta.url" readonly @focus="$event.target.select()" />
                <Button type="button" :text="copied ? labels.copied : labels.copy" @click="copy" />
            </div>

            <div class="flex items-start gap-4">
                <div class="short-link-qr rounded border bg-white p-1" v-html="meta.qr" />
                <div class="flex flex-col gap-2">
                    <Button type="button" :text="labels.download_svg" @click="downloadSvg" />
                    <Button type="button" :text="labels.download_png" @click="downloadPng" />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .short-link-qr {
        width: 168px;
        height: 168px;
    }

    .short-link-qr :deep(svg) {
        display: block;
        width: 100%;
        height: 100%;
    }
</style>
