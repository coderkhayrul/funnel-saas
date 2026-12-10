import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.bootstrap = bootstrap;
window.Sortable = Sortable;

const createOneStepCheckout = (config = {}) => ({
    isDigital: Boolean(config.isDigital),
    preview: Boolean(config.preview),
    bundles: Array.isArray(config.bundles) && config.bundles.length
        ? config.bundles
        : [{ qty: 1, label: '১ পিস রেগুলার প্যাক', price: 990, free_delivery: false, badge: 'Standard' }],
    funnelPageId: config.funnelPageId ?? null,
    selectedIndex: 0,
    deliveryZone: 'inside_dhaka',
    insideFee: Number(config.insideFee ?? 60),
    outsideFee: Number(config.outsideFee ?? 120),
    customerName: '',
    customerPhone: '',
    customerAddress: '',
    selectedSize: '',
    selectedColor: '',
    leadSentFor: '',
    submitting: false,
    orderMessage: '',
    get activeBundle() {
        return this.bundles[this.selectedIndex] || this.bundles[0];
    },
    get subtotal() {
        return Number(this.activeBundle?.price || 0);
    },
    get deliveryCharge() {
        if (this.isDigital || this.activeBundle?.free_delivery) {
            return 0;
        }
        return this.deliveryZone === 'inside_dhaka' ? this.insideFee : this.outsideFee;
    },
    get totalAmount() {
        return this.subtotal + this.deliveryCharge;
    },
    handleVariantEvent(detail = {}) {
        this.selectedSize = detail.size || '';
        this.selectedColor = detail.color || '';
    },
    maybeCaptureLead() {
        const phone = this.customerPhone.trim();
        if (this.preview || this.leadSentFor === phone) {
            return;
        }
        if (!/^(?:\+?88)?01[3-9]\d{8}$/.test(phone)) {
            return;
        }
        this.leadSentFor = phone;
        const token = window.getXsrfToken ? window.getXsrfToken() : '';
        const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-XSRF-TOKEN': token,
        };
        if (metaToken && metaToken !== '__CSRF_TOKEN__') {
            headers['X-CSRF-TOKEN'] = metaToken;
        }
        fetch('/capture-lead', {
            method: 'POST',
            headers,
            body: JSON.stringify({
                funnel_page_id: this.funnelPageId,
                name: this.customerName,
                phone,
                address: this.customerAddress,
                cart: {
                    bundle_index: this.selectedIndex,
                    bundle: this.activeBundle,
                    delivery_zone: this.deliveryZone,
                    size: this.selectedSize,
                    color: this.selectedColor,
                    total: this.totalAmount,
                },
            }),
        }).catch(() => {});
    },
    handleSubmit(event) {
        if (this.preview) {
            event.preventDefault();
            const variantList = [this.selectedSize, this.selectedColor].filter(Boolean);
            const variantText = variantList.length ? ' (' + variantList.join(' / ') + ')' : '';
            this.orderMessage = 'ডেমো অর্ডার প্রিভিউ: ' + (this.activeBundle?.label || 'প্যাক') + variantText + ' — মোট ৳' + this.totalAmount.toLocaleString() + ' (লাইভ স্টোরে এখান থেকেই অর্ডার সেভ হবে!)';
            return;
        }
        if (window.syncCsrfTokenInputs) {
            window.syncCsrfTokenInputs();
        }
    },
});

const registerOneStepCheckout = (alpineInstance) => {
    if (!alpineInstance || window.__oneStepCheckoutRegistered) {
        return;
    }
    alpineInstance.data('oneStepCheckout', createOneStepCheckout);
    window.__oneStepCheckoutRegistered = true;
};

document.addEventListener('alpine:init', () => {
    registerOneStepCheckout(window.Alpine);
});

// Livewire bundles and boots its own Alpine instance on dashboard/admin pages.
// Boot standalone Alpine.js only when Livewire is not active on the page.
if (!document.documentElement.hasAttribute('data-livewire') && !window.Alpine) {
    window.Alpine = Alpine;
    registerOneStepCheckout(Alpine);
    Alpine.start();
}

// Lightweight GPU-accelerated IntersectionObserver scroll-reveal for storefronts & central pages
const initScrollReveal = () => {
    const targets = document.querySelectorAll('[data-animate="fade-up"]');
    if (!targets.length) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    document.documentElement.classList.add('js-animate-ready');

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -24px 0px',
    });

    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.95) {
            el.classList.add('is-visible');
        } else {
            observer.observe(el);
        }
    });
};

document.addEventListener('DOMContentLoaded', initScrollReveal);
document.addEventListener('livewire:navigated', initScrollReveal);
