<header class="welcome">
    <button class="hamb" onclick="toggleMenu()" aria-label="باز کردن منو">☰</button>
    <div class="title">
        <h1 id="topTitle">سلام، روز زیبایی داشته باشید 🌿</h1>
        <p id="topSubtitle">اینجا می‌توانید فروش و عملکرد فروشگاه آرایشی و بهداشتی خود را مدیریت کنید.</p>
    </div>
    <div class="search"><span>⌕</span><input placeholder="جستجو در پنل..."></div>
    <button class="icon-btn" aria-label="اعلان‌ها">♧<i class="dot"></i></button>
    <div class="user-top">
        <div class="avatar">م</div>
        <div><b>مدیر فروشگاه</b><small>خوش آمدید</small></div>
    </div>
</header>
<section class="page active" id="page-dashboard">
    <div class="stats">
        <article class="card stat">
            <div class="stat-head">فروش امروز <span class="stat-icon">◈</span></div>
            <h3>۲۴,۸۵۰,۰۰۰</h3>
            <div class="trend">↗ ۱۲٪ <span>نسبت به دیروز</span></div>
        </article>
        <article class="card stat">
            <div class="stat-head">سفارش‌های جدید <span class="stat-icon">🛍</span></div>
            <h3>۴۸</h3>
            <div class="trend">↗ ۸٪ <span>نسبت به دیروز</span></div>
        </article>
        <article class="card stat">
            <div class="stat-head">کل محصولات <span class="stat-icon">▣</span></div>
            <h3>۱,۲۸۰</h3>
            <div class="trend">۲۴ محصول کم‌موجود</div>
        </article>
        <article class="card stat">
            <div class="stat-head">مشتریان فعال <span class="stat-icon">♙</span></div>
            <h3>۸,۴۲۰</h3>
            <div class="trend">↗ ۵.۴٪ <span>این ماه</span></div>
        </article>
    </div>
    <div class="grid2">
        <article class="card panel">
            <div class="panel-head">
                <div>
                    <h3>نمودار فروش</h3><small>مجموع فروش در هفته اخیر</small>
                </div><select class="field">
                    <option>۷ روز اخیر</option>
                    <option>۳۰ روز اخیر</option>
                    <option>امسال</option>
                </select>
            </div>
            <div class="chart"><svg viewBox="0 0 620 180" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="fade" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#0b8c52" stop-opacity=".2" />
                            <stop offset="1" stop-color="#0b8c52" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path class="gridline" d="M0 25H620 M0 70H620 M0 115H620 M0 160H620" />
                    <path class="area"
                        d="M0 145 C35 135 48 120 85 128 S145 95 175 108 S230 72 265 88 S320 48 355 68 S410 55 445 63 S500 20 535 42 S585 16 620 24 V180 H0Z" />
                    <path class="line"
                        d="M0 145 C35 135 48 120 85 128 S145 95 175 108 S230 72 265 88 S320 48 355 68 S410 55 445 63 S500 20 535 42 S585 16 620 24" />
                </svg>
                <div class="chart-labels">
                    <span>شنبه</span><span>یکشنبه</span><span>دوشنبه</span><span>سه‌شنبه</span><span>چهارشنبه</span><span>پنجشنبه</span><span>جمعه</span>
                </div>
            </div>
        </article>
        <article class="card panel">
            <div class="panel-head">
                <h3>وضعیت سفارش‌ها</h3><span class="pill">این ماه</span>
            </div>
            <div class="progress-list">
                <div>
                    <div class="pr-top"><span>تکمیل‌شده</span><b>۶۸٪</b></div>
                    <div class="bar"><i style="width:68%"></i></div>
                </div>
                <div>
                    <div class="pr-top"><span>در حال پردازش</span><b>۲۱٪</b></div>
                    <div class="bar"><i style="width:21%"></i></div>
                </div>
                <div>
                    <div class="pr-top"><span>در انتظار پرداخت</span><b>۸٪</b></div>
                    <div class="bar"><i style="width:8%"></i></div>
                </div>
                <div>
                    <div class="pr-top"><span>لغوشده</span><b>۳٪</b></div>
                    <div class="bar"><i style="width:3%;background:#d99b52"></i></div>
                </div>
            </div>
        </article>
    </div>
    <div class="card panel table-card">
        <div class="panel-head">
            <h3>آخرین سفارش‌ها</h3><button class="btn soft small" onclick="go('orders')">مشاهده همه</button>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>مشتری</th>
                        <th>شماره سفارش</th>
                        <th>مبلغ</th>
                        <th>وضعیت</th>
                        <th>تاریخ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>نگار احمدی</td>
                        <td>#۱۲۸۴</td>
                        <td>۲,۴۵۰,۰۰۰ تومان</td>
                        <td><span class="status">تکمیل‌شده</span></td>
                        <td>امروز</td>
                    </tr>
                    <tr>
                        <td>سارا محمدی</td>
                        <td>#۱۲۸۳</td>
                        <td>۱,۸۰۰,۰۰۰ تومان</td>
                        <td><span class="status pending">در حال پردازش</span></td>
                        <td>امروز</td>
                    </tr>
                    <tr>
                        <td>مریم حسینی</td>
                        <td>#۱۲۸۲</td>
                        <td>۳,۲۰۰,۰۰۰ تومان</td>
                        <td><span class="status">تکمیل‌شده</span></td>
                        <td>دیروز</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateElement = document.getElementById('dashboard-date');

        if (dateElement) {
            const today = new Intl.DateTimeFormat('fa-IR-u-ca-persian', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }).format(new Date());

            dateElement.textContent = today;
        }
    });
</script>