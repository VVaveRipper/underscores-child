/**
 * Carrousel horizontal for the news cards.
 * Receives the element that carries data-js-component="Carrousel".
 */
export class Carrousel {
    constructor(element) {
        this.element = element;
        this.wrap = element.querySelector('.accueil-actualites__liste__inner');

        if (!this.wrap) {
            return;
        }

        this.progress = 0;
        this.x = 0;
        this.maxScroll = 0;
        this.rafId = null;
        this.dragging = false;

        this.calculate = this.calculate.bind(this);
        this.onPointerDown = this.onPointerDown.bind(this);
        this.onPointerMove = this.onPointerMove.bind(this);
        this.onPointerUp = this.onPointerUp.bind(this);
        this.onWheel = this.onWheel.bind(this);
        this.onKeyDown = this.onKeyDown.bind(this);

        this.calculate();
        window.addEventListener('resize', this.calculate);
        element.addEventListener('pointerdown', this.onPointerDown);
        element.addEventListener('pointermove', this.onPointerMove);
        element.addEventListener('pointerup', this.onPointerUp);
        element.addEventListener('pointercancel', this.onPointerUp);
        element.addEventListener('wheel', this.onWheel, { passive: false });
        element.addEventListener('keydown', this.onKeyDown);
    }

    calculate() {
        this.maxScroll = Math.max(0, this.wrap.scrollWidth - this.element.clientWidth);
        this.progress = Math.min(this.progress, this.maxScroll);
        this.animate();
    }

    onPointerDown(event) {
        if (this.maxScroll === 0 || event.button !== 0) return;
        if (event.target instanceof Element && event.target.closest('a, button')) return;

        this.dragging = true;
        this.startX = event.clientX;
        this.startProgress = this.progress;
        this.element.classList.add('dragging');
        this.element.setPointerCapture(event.pointerId);
    }

    onPointerMove(event) {
        if (!this.dragging) return;

        this.progress = Math.max(
            0,
            Math.min(this.startProgress + this.startX - event.clientX, this.maxScroll)
        );
        this.animate();
    }

    onPointerUp() {
        this.dragging = false;
        this.element.classList.remove('dragging');
    }

    onWheel(event) {
        if (this.maxScroll === 0) return;

        const delta = Math.abs(event.deltaX) > Math.abs(event.deltaY)
            ? event.deltaX
            : event.deltaY;
        const nextProgress = Math.max(0, Math.min(this.progress + delta, this.maxScroll));

        if (nextProgress !== this.progress) {
            event.preventDefault();
            this.progress = nextProgress;
            this.animate();
        }
    }

    onKeyDown(event) {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;

        event.preventDefault();
        const direction = event.key === 'ArrowRight' ? 1 : -1;
        this.progress = Math.max(
            0,
            Math.min(this.progress + direction * this.element.clientWidth * 0.8, this.maxScroll)
        );
        this.animate();
    }

    animate() {
        if (this.rafId !== null) return;

        const frame = () => {
            this.rafId = null;
            const distance = this.progress - this.x;

            this.x = Math.abs(distance) < 0.1
                ? this.progress
                : this.x + distance * 0.1;
            this.wrap.style.transform = `translate3d(${-this.x}px, 0, 0)`;

            if (this.x !== this.progress) {
                this.rafId = requestAnimationFrame(frame);
            }
        };

        this.rafId = requestAnimationFrame(frame);
    }
}
