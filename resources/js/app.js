const projects = [
  {id:1, name:"هوية مطعم شيف", category:"هوية بصرية", desc:"شعار وبطاقات قائمة وواجهة خارجية", price:15000, tag:"جديد", photo:"restaurant-interior"},
  {id:2, name:"هوية مقهى سولو", category:"هوية بصرية", desc:"شعار وأكواب وتغليف ولافتات", price:8000, tag:"", photo:"cafe-interior"},
  {id:3, name:"معرض المدينة", category:"تصميم داخلي", desc:"تصميم مساحة عرض فنية بمساحة 400م²", price:35000, tag:"الأكثر طلبًا", photo:"architecture"},
  {id:4, name:"مكتب التقنية", category:"تصميم داخلي", desc:"مساحة عمل حديثة بمناطق مفتوحة", price:45000, tag:"", photo:"meeting"},
  {id:5, name:"تطبيق حجز مواعيد", category:"واجهات وتجربة مستخدم", desc:"واجهة هاتف كاملة وشاشات التنقل", price:60000, tag:"", photo:"tablet"},
  {id:6, name:"متجر إلكتروني", category:"واجهات وتجربة مستخدم", desc:"واجهات متجر ولوحة تحكم بسيطة", price:75000, tag:"", photo:"laptop"},
  {id:7, name:"كرسي مكتب مرن", category:"تصميم منتجات", desc:"تصميم صناعي لمقعد قابل للتعديل", price:25000, tag:"", photo:"furniture-chair"},
  {id:8, name:"إضاءة ديكور", category:"تصميم منتجات", desc:"وحدة إضاءة جدارية بأشكال هندسية", price:20000, tag:"", photo:"home-decor"}
];
const fees = { "هوية بصرية":"هوية بصرية", "تصميم داخلي":"تصميم داخلي", "واجهات وتجربة مستخدم":"واجهات وتجربة مستخدم", "تصميم منتجات":"تصميم منتجات" };
const plans = ["الباقة الأساسية","الباقة المتكاملة","الباقة الشاملة"];

function cardHTML(p){
  return `<article class="bf-card" data-offer data-id="${p.id}">
    <div class="bf-art">
      <img data-photo="${p.photo}" alt="${p.name}">
      ${p.tag ? `<span class="bf-tag">${p.tag}</span>` : ""}
    </div>
    <div class="bf-info">
      <small>${p.category}</small>
      <h3>${p.name}</h3>
      <p>${p.desc}</p>
      <div class="bf-buy">
        <strong class="bf-price">${Number(p.price).toLocaleString("en-US")}<small>ر.س</small></strong>
        <button type="button" class="bf-add" data-request="${p.name}">اطلب</button>
      </div>
    </div>
  </article>`;
}
function renderOffers(list){
  const grid = document.querySelector("[data-offer-grid]");
  grid.innerHTML = list.map(cardHTML).join("");
  document.querySelector("[data-results]").textContent = `${list.length} من ${projects.length} مشاريع`;
  document.querySelector("[data-empty]").hidden = list.length !== 0;
  document.querySelectorAll("[data-request]").forEach(btn => {
    btn.addEventListener("click", () => openDrawer(btn.dataset.request));
  });
}

let activeCategory = "all";
let activeSort = "featured";
function applyFilters(){
  let list = projects.filter(p => activeCategory === "all" || p.category === activeCategory);
  if(activeSort === "low") list.sort((a,b)=>a.price-b.price);
  if(activeSort === "high") list.sort((a,b)=>b.price-a.price);
  renderOffers(list);
}
function setFilterButtons(){
  document.querySelectorAll(".bf-filters button").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".bf-filters button").forEach(b=>b.classList.remove("on"));
      btn.classList.add("on");
      activeCategory = btn.dataset.category;
      applyFilters();
    });
  });
}
function setupSort(){
  const select = document.querySelector("[data-sort]");
  select.addEventListener("change", () => {
    activeSort = select.value;
    applyFilters();
  });
}
function setupCategoryCards(){
  document.querySelectorAll(".bf-cat[data-category]").forEach(cat => {
    cat.addEventListener("click", () => {
      activeCategory = cat.dataset.category;
      document.querySelectorAll(".bf-filters button").forEach(b=>b.classList.remove("on"));
      document.querySelectorAll(`.bf-filters button[data-category="${activeCategory}"]`).forEach(b=>b.classList.add("on"));
      applyFilters();
      document.querySelector("#offers").scrollIntoView({behavior:"smooth"});
    });
  });
}

const panel = document.querySelector("[data-request-panel]");
const scrim = document.querySelector("[data-scrim]");
const closeBtn = document.querySelector("[data-request-close]");
const openBtns = document.querySelectorAll("[data-request-open]");
const form = document.querySelector("[data-request-form]");
const done = document.querySelector("[data-request-done]");
const summary = document.querySelector("[data-request-summary]");
const submitBtn = document.querySelector("[data-request-submit]");
const slots = document.querySelectorAll(".bf-slots button");

function populateServices(){
  const select = form.elements.service;
  const items = [...projects.map(p=>p.name), ...plans];
  items.forEach(name => {
    const opt = document.createElement("option");
    opt.value = name;
    opt.textContent = name;
    select.appendChild(opt);
  });
}
function openDrawer(serviceName){
  populateServices();
  if(serviceName) {
    form.elements.service.value = serviceName;
    updateSummary(serviceName);
  }
  panel.hidden = false;
  scrim.hidden = false;
  document.body.style.overflow = "hidden";
  panel.querySelector("h2").textContent = "طلب مشروع";
  form.hidden = false;
  done.hidden = true;
  submitBtn.hidden = false;
}
function closeDrawer(){
  panel.hidden = true;
  scrim.hidden = true;
  document.body.style.overflow = "";
}
function updateSummary(service){
  summary.textContent = service || "—";
}
form.elements.service.addEventListener("change", e => updateSummary(e.target.value));
slots.forEach(btn => {
  btn.addEventListener("click", () => {
    if(btn.disabled) return;
    slots.forEach(b => b.setAttribute("aria-pressed", "false"));
    btn.setAttribute("aria-pressed", "true");
  });
});
openBtns.forEach(btn => btn.addEventListener("click", () => openDrawer()));
closeBtn.addEventListener("click", closeDrawer);
scrim.addEventListener("click", closeDrawer);

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  const note = form.querySelector("[data-form-note]");
  note.textContent = "";
  const service = form.elements.service.value;
  const day = form.elements.day.value;
  const name = form.elements.name.value.trim();
  const phone = form.elements.phone.value.trim();
  const notes = form.elements.notes.value.trim();
  if(!service){ note.textContent = "اختر نوع المشروع"; return; }
  if(!day){ note.textContent = "حدد التاريخ المفضل"; return; }
  if(!name){ note.textContent = "أدخل اسمك"; return; }
  if(!phone){ note.textContent = "أدخل رقم الجوال"; return; }
  const selectedSlot = [...slots].find(b => b.getAttribute("aria-pressed") === "true");
  const slot = selectedSlot ? selectedSlot.textContent : "الظهر";
  submitBtn.disabled = true;
  submitBtn.textContent = "جارٍ الإرسال...";
  try {
    await Deployors.save("requests", { service, day, slot, name, phone, notes });
    form.hidden = true;
    done.hidden = false;
    submitBtn.hidden = true;
    summary.textContent = service;
  } catch (err) {
    note.textContent = err.message;
    submitBtn.disabled = false;
    submitBtn.textContent = "تأكيد الطلب";
  }
});

const contactForm = document.querySelector("[data-contact]");
contactForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const note = contactForm.querySelector("[data-form-note]");
  const input = contactForm.elements.contact;
  note.textContent = "";
  const val = input.value.trim();
  if(!val){ note.textContent = "أدخل رقم الجوال أو البريد"; return; }
  const btn = contactForm.querySelector("button");
  btn.disabled = true;
  btn.textContent = "جارٍ الإرسال...";
  try {
    await Deployors.save("messages", { contact: val });
    note.textContent = "تم الإرسال، سنتواصل معك.";
    input.value = "";
  } catch(err) {
    note.textContent = err.message;
  } finally {
    btn.disabled = false;
    btn.textContent = "أرسل";
  }
});

(function(){
  try {
    document.documentElement.classList.add("js");
    const toggle = document.querySelector("[data-menu-toggle]");
    const mobileNav = document.querySelector("[data-mobile-nav]");
    toggle.addEventListener("click", () => {
      const open = mobileNav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open);
    });
    setFilterButtons();
    setupSort();
    setupCategoryCards();
    populateServices();
    applyFilters();

    const reveal = document.querySelectorAll(".reveal");
    if("IntersectionObserver" in window) {
      const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if(entry.isIntersecting) { entry.target.classList.add("in"); io.unobserve(entry.target); }
        });
      }, {threshold:.15});
      reveal.forEach(el => io.observe(el));
    } else {
      reveal.forEach(el => el.classList.add("in"));
    }
    setTimeout(() => reveal.forEach(el => el.classList.add("in")), 2000);
  } catch(err) {
    console.error(err);
  }
})();