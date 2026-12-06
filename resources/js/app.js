import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('heroSlider', (slidesCount) => ({
    current: 0,
    timer: null,

    next() {
        this.current = (this.current + 1) % slidesCount;
    },

    previous() {
        this.current = (this.current - 1 + slidesCount) % slidesCount;
    },

    goTo(index) {
        this.current = index;
    },

    start() {
        if (slidesCount < 2) return;

        this.timer = setInterval(() => {
            this.next();
        }, 6000);
    },

    stop() {
        if (this.timer !== null) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },

    init() {
        this.start();
    },

    destroy() {
        this.stop();
    },
}));

Alpine.start();

import Editor from '@toast-ui/editor';
import '@toast-ui/editor/dist/toastui-editor.css';

document.addEventListener('DOMContentLoaded', () => {
    const element = document.querySelector('#article-editor');

    if (!element) {
        return;
    }

    const content = document.querySelector('#article-content');
    const form = document.querySelector('#article-create-form');

    const editor = new Editor({
        el: element,
        height: '480px',
        initialEditType: 'wysiwyg',
        previewStyle: 'vertical',
        hideModeSwitch: true,
        initialValue: content.value,
        usageStatistics: false,
        toolbarItems: [
            ['heading', 'bold', 'italic', 'strike'],
            ['hr', 'quote'],
            ['ul', 'ol', 'task'],
            ['table', 'link'],
            ['code', 'codeblock'],
        ],
    });

    form.addEventListener('submit', () => {
        content.value = editor.getMarkdown();
    });
});