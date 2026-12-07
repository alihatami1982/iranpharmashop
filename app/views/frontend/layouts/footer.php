<footer class="site-footer">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-lg-4">
                <a class="footer-brand" href="#">
                    <span class="brand-mark">
                        <img
                            src="<?= BASE_URL ?>/assets/img/logo.png"
                            alt="لوگوی فروشگاه ایران"
                            class="brand-logo"
                        >
                    </span>    
                    فروشگاه ایران
                </a>
                <p class="footer-about">همراه شما برای انتخاب بهترین محصولات آرایشی، بهداشتی و مراقبتی؛ با تجربه خریدی آسان و مطمئن.</p>
                <div class="social-links">
                    <a href="#" aria-label="اینستاگرام">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>
                        </svg>
                    </a>

                    <a href="#" aria-label="تلگرام">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M21.8 4.2 18.6 20c-.2 1.1-.9 1.4-1.8.9l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.1 9.3-8.4c.4-.4-.1-.6-.6-.2L6 13.5l-5-1.6c-1.1-.3-1.1-1.1.2-1.6L20.7 3c.9-.3 1.6.2 1.1 1.2z"/>
                        </svg>
                    </a>

                    <a href="#" aria-label="واتساپ">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.7A8.5 8.5 0 1 1 20.5 11.5z"/>
                            <path d="M8.5 8.5c.3-.5.6-.5.9-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.2 0 .4-.1.6l-.6.7c-.2.2-.2.4-.1.6.5.9 1.2 1.6 2.1 2.1.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-1.9.6-1.1-.2-2.3-.8-3.5-1.9-1.2-1-2-2.3-2.3-3.4-.3-1 .1-1.9.5-2.4z"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h4>دسترسی سریع</h4>
                <a href="#products">فروشگاه</a>
                <a href="#offers">پیشنهادهای ویژه</a>
                <a href="<?= BASE_URL ?>/about">درباره ما</a>
                <a href="<?= BASE_URL ?>/contact">تماس با ما</a>
            </div>
            <div class="col-6 col-lg-2">
                <h4>خدمات مشتریان</h4>
                <a href="#">راهنمای خرید</a>
                <a href="<?= BASE_URL ?>/shipping">رویه ارسال سفارش</a>
                <a href="#">شرایط بازگشت کالا</a>
                <a href="#">سوالات متداول</a>
            </div>
            <div class="col-lg-4"><h4>عضویت در خبرنامه</h4><p class="footer-about">از جدیدترین تخفیف‌ها و محصولات باخبر شو.</p>
            <form class="newsletter"><input type="email" placeholder="آدرس ایمیل شما">
                <button type="submit" aria-label="عضویت">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m22 2-7 20-4-9-9-4Z"/>
                        <path d="M22 2 11 13"/>
                    </svg>
                </button>
            </form>
        </div>
        </div>
        <div class="footer-bottom">تمامی حقوق این وب‌سایت برای فروشگاه ایران محفوظ است.<?= date('Y') ?></div>
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="بازگشت به بالا">
    <svg viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 19V5"/>
        <path d="m5 12 7-7 7 7"/>
    </svg>
</button>
<div class="toast-container position-fixed bottom-0 start-0 p-3">
    <div id="cartToast" class="toast text-bg-success border-0" role="alert">
        <div class="d-flex"><div class="toast-body">محصول به سبد خرید اضافه شد.</div><button type="button" class="btn-close btn-close-white ms-2 m-auto" data-bs-dismiss="toast"></button></div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=2"></script>
</body>
</html>