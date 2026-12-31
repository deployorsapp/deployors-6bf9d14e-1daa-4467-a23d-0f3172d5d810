@extends('layouts.app')

@section('content')
<header class="site bf-head">
  <div class="container">
    <a class="bf-logo" href="#top" aria-label="مشغل">
      <svg width="36" height="36" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <rect width="48" height="48" rx="10" fill="var(--accent)"/>
        <path d="M14 34h20v3H14z" fill="var(--accent-ink)"/>
        <path d="M14 10l20 20H14V10z" fill="var(--accent-ink)"/>
        <rect x="17" y="36" width="14" height="2" rx="1" fill="var(--accent-ink)"/>
      </svg>
      <span>مشغل</span>
    </a>
    <nav class="bf-nav" aria-label="التنقل الرئيسي">
      <a href="#services">الخدمات</a>
      <a href="#offers">المشاريع</a>
      <a href="#plans">الباقات</a>
      <a href="#visit">الموقع</a>
      <a href="#faq">الأسئلة</a>
    </nav>
    <button type="button" class="btn btn-primary" data-request-open>اطلب مشروعك</button>
    <button type="button" class="bf-menu-toggle" data-menu-toggle aria-label="فتح القائمة" aria-expanded="false"><i data-icon="menu" aria-hidden="true"></i></button>
  </div>
  <nav class="bf-mobile-nav" data-mobile-nav aria-label="قائمة الهاتف">
    <div class="container">
      <a href="#services"><i data-icon="layers" aria-hidden="true"></i>الخدمات</a>
      <a href="#offers"><i data-icon="grid-2x2" aria-hidden="true"></i>المشاريع</a>
      <a href="#plans"><i data-icon="badge-check" aria-hidden="true"></i>الباقات</a>
      <a href="#visit"><i data-icon="map-pin" aria-hidden="true"></i>الموقع</a>
      <a href="#faq"><i data-icon="circle-help" aria-hidden="true"></i>الأسئلة</a>
      <button type="button" class="btn btn-primary" data-request-open style="margin-top:.8rem">اطلب مشروعك</button>
    </div>
  </nav>
</header>

<section class="bf-hero" id="top">
  <div class="container">
    <div class="bf-copy">
      <p class="bf-badge"><i></i>استوديو تصميم متكامل</p>
      <h1>نرسم مساحات وهويات <em>بدقة المسطرة</em></h1>
      <p class="lead">شركة تصميم متخصصة في الهوية البصرية والتصميم الداخلي والواجهات الرقمية.</p>
      <div class="bf-actions">
        <button type="button" class="btn btn-primary" data-request-open>اطلب مشروعك</button>
        <a class="btn btn-ghost" href="#offers">تصفّح المشاريع</a>
      </div>
      <ul class="bf-trust">
        <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>تسليم ملفات نهائية ومصدرية</li>
        <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>أسعار واضحة</li>
        <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>مراجعات حتى الاعتماد</li>
      </ul>
    </div>
    <div class="bf-stage" role="img" aria-label="مشروع تصميم داخلي">
      <span class="bf-ring"></span>
      <span class="bf-ring"></span>
      <div class="bf-main">
        <div class="bf-art">
          <img data-photo="architecture" alt="مشروع تصميم داخلي لمعرض فني">
          <span class="bf-tag">المشروع المميز</span>
        </div>
        <footer>
          <div><small>تصميم داخلي</small><b>معرض المدينة</b></div>
          <strong class="bf-price">35,000<small>ر.س</small></strong>
        </footer>
      </div>
      <div class="bf-mini">
        <div class="bf-art"><img data-photo="laptop-desk" alt="مشروع هوية رقمية"></div>
        <div><b>هوية رقمية</b><span>22,000 ر.س</span></div>
      </div>
      <div class="bf-toast"><i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></i>تم استلام ملخص المشروع</div>
      <div class="bf-opts"><small>اختر التخصص</small><div><span>هوية</span><span class="on">داخلي</span><span>رقمي</span></div></div>
    </div>
    <div class="bf-section-rule" aria-hidden="true">
      <svg width="72" height="24" viewBox="0 0 72 24" fill="none"><path d="M2 20h56c8 0 12-4 12-4s-4-4-12-4H14" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/><path d="M6 13v7M10 12v8" stroke="var(--accent)" stroke-width="1.5"/><rect x="58" y="7" width="8" height="8" transform="rotate(45 62 11)" fill="var(--accent-2)"/></svg>
    </div>
  </div>
</section>

<div class="bf-marquee" aria-hidden="true">
  <div>
    <span>هوية بصرية</span><i></i><span>تصميم داخلي</span><i></i><span>واجهات وتجربة مستخدم</span><i></i><span>تصميم منتجات</span><i></i><span>تغليف وطباعة</span><i></i>
    <span>هوية بصرية</span><i></i><span>تصميم داخلي</span><i></i><span>واجهات وتجربة مستخدم</span><i></i><span>تصميم منتجات</span><i></i><span>تغليف وطباعة</span><i></i>
  </div>
</div>

<section id="services">
  <div class="container">
    <div class="bf-headrow">
      <div>
        <p class="eyebrow">الخدمات</p>
        <h2>تخصصات نغطيها بالكامل</h2>
      </div>
      <a class="bf-link" href="#offers">كل المشاريع ←</a>
    </div>
    <div class="bf-cats">
      <button type="button" class="bf-cat big" data-category="هوية بصرية">
        <div class="bf-art">
          <img data-photo="laptop-desk" alt="هوية بصرية">
          <span class="bf-tag">شعارات وأنظمة بصرية</span>
        </div>
        <span><b>هوية بصرية</b><small>شعارات وأدلة استخدام وأنظمة بصرية متكاملة</small></span>
      </button>
      <button type="button" class="bf-cat" data-category="تصميم داخلي">
        <div class="bf-art"><img data-photo="architecture" alt="تصميم داخلي"></div>
        <span><b>تصميم داخلي</b><small>مساحات سكنية وتجارية مدروسة التفاصيل</small></span>
      </button>
      <button type="button" class="bf-cat" data-category="واجهات وتجربة مستخدم">
        <div class="bf-art"><img data-photo="laptop" alt="واجهات رقمية"></div>
        <span><b>واجهات وتجربة مستخدم</b><small>تطبيقات ومواقع سهلة الاستخدام وجميلة</small></span>
      </button>
      <button type="button" class="bf-cat wide dark" data-category="تصميم منتجات">
        <span><b>تصميم منتجات</b><small>من الفكرة إلى عينة التصنيع</small></span>
        <div class="bf-art"><img data-photo="furniture-chair" alt="تصميم منتجات"></div>
      </button>
    </div>
    <div class="bf-section-rule" aria-hidden="true">
      <svg width="72" height="24" viewBox="0 0 72 24" fill="none"><path d="M2 20h56c8 0 12-4 12-4s-4-4-12-4H14" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/><path d="M6 13v7M10 12v8" stroke="var(--accent)" stroke-width="1.5"/><rect x="58" y="7" width="8" height="8" transform="rotate(45 62 11)" fill="var(--accent-2)"/></svg>
    </div>
  </div>
</section>

<section id="offers" class="bf-band">
  <div class="container">
    <div class="bf-headrow">
      <div>
        <p class="eyebrow">المشاريع</p>
        <h2>مشاريع تبيّن أسلوبنا</h2>
      </div>
      <label class="bf-sort">الترتيب
        <select data-sort>
          <option value="featured">المختارة أولًا</option>
          <option value="low">السعر: الأقل</option>
          <option value="high">السعر: الأعلى</option>
        </select>
      </label>
    </div>
    <div class="bf-filters" role="group" aria-label="تصفية حسب الفئة">
      <button type="button" class="on" data-category="all">الكل</button>
      <button type="button" data-category="هوية بصرية">هوية بصرية</button>
      <button type="button" data-category="تصميم داخلي">تصميم داخلي</button>
      <button type="button" data-category="واجهات وتجربة مستخدم">واجهات وتجربة مستخدم</button>
      <button type="button" data-category="تصميم منتجات">تصميم منتجات</button>
    </div>
    <div class="bf-grid" data-offer-grid></div>
    <p class="bf-results" data-results role="status"></p>
    <div class="bf-empty" data-empty hidden>
      <b>لا توجد مشاريع</b>
      <span>اختر فئة أخرى</span>
    </div>
  </div>
</section>

<section id="story" class="bf-dark">
  <div class="container">
    <div class="bf-dark-copy">
      <p class="eyebrow">عن مشغل</p>
      <h2>من الفكرة إلى التنفيذ بدقة المسطرة</h2>
      <p>نبدأ من دراستك وفهم مشروعك، ثم نرسم الخطط وننفذها بدقة، ولا نسلّم حتى يكون كل شيء متقنًا.</p>
      <dl>
        <div><dt>التخصص</dt><dd>هوية وداخلي ورقمي</dd></div>
        <div><dt>المنهج</dt><dd>بحث فتصميم فتنفيذ</dd></div>
        <div><dt>التسليم</dt><dd>نهائي ومصدري</dd></div>
      </dl>
      <div class="bf-actions">
        <button type="button" class="btn btn-primary" data-request-open>اطلب مشروعك</button>
        <a class="btn btn-ghost" href="#visit">موقعنا وساعات العمل</a>
      </div>
    </div>
    <div class="bf-dark-art">
      <span class="bf-ring"></span>
      <div class="bf-art"><img data-photo="meeting" alt="ورشة عمل التصميم"></div>
      <div class="bf-note"><small>المنهج</small><b>كل شيء يبدأ من ورقة وقلم</b></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="bf-headrow">
      <div><p class="eyebrow">تجربتك معنا</p><h2>كل شيء واضح من أول فكرة</h2></div>
    </div>
    <div class="bf-bento">
      <article class="c4">
        <div>
          <h3>عملية واضحة من أول استيعاب</h3>
          <p>نحدد نطاق المشروع والمراحل والتسليمات قبل أن نبدأ بأي خطوة.</p>
        </div>
        <div class="bf-ui">
          <div class="row"><i></i><span><b>معرض المدينة</b><small>تصميم داخلي</small></span><strong>قيد التنفيذ</strong></div>
          <div class="row"><i></i><span><b>هوية قهوة</b><small>هوية بصرية</small></span><strong>تم التسليم</strong></div>
          <div class="total"><span>حالة المشروع</span><strong>بانتظام</strong></div>
        </div>
      </article>
      <article class="c2 tint">
        <h3>مواعيد ثابتة</h3>
        <p>نلتزم بجدول اجتماعات دوري ومحدد مسبقًا.</p>
        <div class="bf-ui pills"><span class="on">السبت</span><span>الأحد</span><span>الاثنين</span><span>الثلاثاء</span></div>
      </article>
      <article class="c2">
        <h3>أسعار معلنة</h3>
        <p>سعر كل مشروع ظاهر قبل أن تبدأ.</p>
        <div class="bf-ui pills"><span>22,000</span><span class="on">35,000</span><span>60,000</span></div>
      </article>
      <article class="c2 dark">
        <h3>نطاق المشروع</h3>
        <p>مدة وتفاصيل وتسليمات واضحة.</p>
        <div class="bf-ui pills"><span>أسبوعين</span><span class="on">شهر</span><span>شهرين</span></div>
      </article>
      <article class="c2 accent">
        <h3>تسليم مرحلي</h3>
        <p>نراجع معك كل مرحلة قبل الانتقال للي بعدها.</p>
        <div class="bf-ui bar"><i class="on"></i><i class="on"></i><i></i></div>
      </article>
    </div>
  </div>
</section>

<section id="plans" class="bf-band">
  <div class="container">
    <div class="bf-headrow">
      <div><p class="eyebrow">الباقات</p><h2>باقات تناسب حجم مشروعك</h2></div>
    </div>
    <div class="bf-plans">
      <article class="bf-plan">
        <small>للبداية</small>
        <h3>الباقة الأساسية</h3>
        <strong class="bf-price">15,000<small>ر.س</small></strong>
        <p>لمن يريد هوية بصرية احترافية</p>
        <ul>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>شعار أساسي بصيغ متعددة</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>ثلاث مقترحات مبدئية</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>دليل استخدام مختصر</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>مراجعتان</li>
        </ul>
        <button type="button" class="btn btn-ghost" data-request="الباقة الأساسية">اختر الباقة الأساسية</button>
      </article>
      <article class="bf-plan hot">
        <span class="bf-flag">خيار مقترح</span>
        <small>الأنسب لأغلب المشاريع</small>
        <h3>الباقة المتكاملة</h3>
        <strong class="bf-price">40,000<small>ر.س</small></strong>
        <p>هوية بصرية مع موقع تعريفي</p>
        <ul>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>كل مزايا الأساسية</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>موقع تعريفي متجاوب</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>تصميمات سوشال ميديا</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>أربع مراجعات</li>
        </ul>
        <button type="button" class="btn btn-primary" data-request="الباقة المتكاملة">اختر الباقة المتكاملة</button>
      </article>
      <article class="bf-plan">
        <small>للمشاريع الكاملة</small>
        <h3>الباقة الشاملة</h3>
        <strong class="bf-price">80,000<small>ر.س</small></strong>
        <p>هوية، تصميم داخلي، وواجهات</p>
        <ul>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>كل مزايا المتكاملة</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>مخططات تنفيذية</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>تصميم واجهات تطبيق</li>
          <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>مراجعات مفتوحة</li>
        </ul>
        <button type="button" class="btn btn-ghost" data-request="الباقة الشاملة">اختر الباقة الشاملة</button>
      </article>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="bf-headrow">
      <div><p class="eyebrow">كيف تطلب مشروعك</p><h2>من الفكرة إلى التسليم</h2></div>
    </div>
    <ol class="bf-steps">
      <li><b>01</b><h3>اختر الخدمة</h3><p>هوية، داخلي، رقمي، أو منتج.</p></li>
      <li><b>02</b><h3>حدد التفاصيل</h3><p>نطاق المشروع والتسليمات.</p></li>
      <li><b>03</b><h3>أدخل بياناتك</h3><p>الاسم ورقم التواصل.</p></li>
      <li><b>04</b><h3>أكد الطلب</h3><p>يصلك رد من فريقنا خلال يوم عمل.</p></li>
    </ol>
  </div>
</section>

<section id="visit" class="bf-band">
  <div class="container">
    <div class="bf-headrow">
      <div><p class="eyebrow">الموقع وساعات العمل</p><h2>تفضل بزيارة الاستوديو</h2></div>
    </div>
    <div class="bf-visit">
      <div class="bf-map" role="img" aria-label="خريطة تقريبية لموقع الاستوديو">
        <span class="bf-block" style="inset:10% 62% 54% 8%"></span>
        <span class="bf-block" style="inset:70% 12% 8% 56%"></span>
        <span class="bf-block" style="inset:12% 8% 50% 66%"></span>
        <span class="bf-pin"></span>
        <div class="bf-place"><b>مشغل</b><small>العنوان يضيفه صاحب النشاط</small></div>
      </div>
      <div class="bf-hours">
        <p class="eyebrow">ساعات العمل</p>
        <h3>نسعد باستقبالك</h3>
        <dl>
          <div><dt>السبت – الأربعاء</dt><dd>9:00 ص – 6:00 م</dd></div>
          <div><dt>الخميس</dt><dd>10:00 ص – 4:00 م</dd></div>
          <div><dt>الجمعة</dt><dd>مغلق</dd></div>
        </dl>
        <button type="button" class="btn" data-request-open>اطلب مشروعك</button>
      </div>
    </div>
  </div>
</section>

<section id="faq">
  <div class="container bf-faq">
    <div>
      <p class="eyebrow">الأسئلة الشائعة</p>
      <h2>إجابات سريعة</h2>
      <p class="lead">أسئلة يحددها النشاط، بإجابات لا تتضمن وعودًا لم يذكرها صاحبه.</p>
    </div>
    <div>
      <details open><summary>كم يستغرق مشروع الهوية البصرية؟</summary><p>يتراوح بين أسبوعين وشهر حسب حجم المشروع ونطاق التسليمات.</p></details>
      <details><summary>هل تقدمون تعديلات على التصميم؟</summary><p>نعم، تشمل كل باقة عددًا من المراجعات، وبعدها على نطاق إضافي.</p></details>
      <details><summary>هل تعملون مع عملاء خارج المدينة؟</summary><p>نعم، نتعامل عن بعد مع جلسات دورية عبر مكالمات فيديو.</p></details>
      <details><summary>كيف تبدأ عملية الدفع؟</summary><p>بعد الاتفاق على النطاق والسعر، تبدأ بجزء من المبلغ والباقي على مراحل التسليم.</p></details>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="bf-cta">
      <div>
        <h2>عندك فكرة مشروع؟</h2>
        <p>اترك رقمك وسنتواصل معك لصياغة النطاق والعرض.</p>
      </div>
      <form data-contact novalidate>
        <input type="text" name="contact" placeholder="رقم الجوال أو البريد" aria-label="رقم الجوال أو البريد" required>
        <button class="btn btn-primary" type="submit">أرسل</button>
        <p data-form-note role="status"></p>
      </form>
    </div>
  </div>
</section>

<footer class="bf-foot">
  <div class="container">
    <div>
      <a class="bf-logo" href="#top">
        <svg width="30" height="30" viewBox="0 0 48 48" fill="none"><rect width="48" height="48" rx="10" fill="var(--accent)"/><path d="M14 34h20v3H14z" fill="var(--bg)"/><path d="M14 10l20 20H14V10z" fill="var(--bg)"/></svg>
        <span>مشغل</span>
      </a>
      <p>شركة تصميم ومشاريع، هوية بصرية وداخلي ورقمي.</p>
    </div>
    <nav aria-label="النشاط">
      <b>النشاط</b>
      <a href="#services">الخدمات</a>
      <a href="#offers">المشاريع</a>
      <a href="#plans">الباقات</a>
    </nav>
    <nav aria-label="المساعدة">
      <b>المساعدة</b>
      <a href="#faq">الأسئلة الشائعة</a>
      <a href="#visit">الموقع وساعات العمل</a>
    </nav>
    <div>
      <b>تواصل</b>
      <span>بيانات التواصل يضيفها صاحب النشاط</span>
    </div>
  </div>
  <p class="bf-copy">© مشغل</p>
</footer>

<aside class="bf-drawer" data-request-panel hidden aria-label="طلب مشروع">
  <header>
    <h2>طلب مشروع</h2>
    <button type="button" data-request-close aria-label="إغلاق">×</button>
  </header>
  <div class="bf-lines">
    <form class="bf-form" data-request-form novalidate>
      <label>الخدمة<select name="service" required><option value="" disabled selected>اختر نوع المشروع</option></select></label>
      <label>التاريخ المفضل للتواصل<input type="date" name="day" required></label>
      <fieldset><legend>الفترة المفضلة</legend><div class="bf-slots" data-slots>
        <button type="button" aria-pressed="false">صباحًا</button>
        <button type="button" aria-pressed="true">الظهر</button>
        <button type="button" aria-pressed="false">مساءً</button>
        <button type="button" disabled>مكتمل</button>
      </div></fieldset>
      <label>الاسم<input type="text" name="name" autocomplete="name" required></label>
      <label>رقم الجوال<input type="tel" name="phone" autocomplete="tel" required></label>
      <label>ملاحظات<textarea name="notes" rows="2" placeholder="تفاصيل المشروع إن وُجدت"></textarea></label>
      <p data-form-note role="status"></p>
    </form>
    <div class="bf-done" data-request-done hidden>
      <i><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg></i>
      <b>وصل طلبك</b>
      <span>سيتواصل معك فريق مشغل خلال يوم عمل.</span>
    </div>
  </div>
  <footer>
    <div class="total"><span>الخدمة المختارة</span><strong data-request-summary>—</strong></div>
    <button type="submit" class="btn btn-primary" data-request-submit>تأكيد الطلب</button>
  </footer>
</aside>
<div class="bf-scrim" data-scrim hidden></div>
@endsection