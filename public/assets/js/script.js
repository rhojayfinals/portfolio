/* Portfolio behavior only. All content is rendered by PHP (see app/Config/Portfolio.php). */
const $ = (id) => document.getElementById(id);

/* Mobile menu */
const nav = $("nav");
const menuBtn = $("menuBtn");
menuBtn.addEventListener("click", () => {
  const open = nav.classList.toggle("open");
  menuBtn.setAttribute("aria-expanded", String(open));
});
nav.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => {
  nav.classList.remove("open");
  menuBtn.setAttribute("aria-expanded", "false");
}));

/* Name switch: close when clicking outside or pressing Escape */
const who = $("who");
document.addEventListener("click", (e) => { if (who.open && !who.contains(e.target)) { who.open = false; } });
document.addEventListener("keydown", (e) => { if (e.key === "Escape") { who.open = false; } });

/* Active nav link on scroll + back to top button */
const links = Array.from(nav.querySelectorAll("a")).filter((a) => a.hash && document.querySelector(a.hash));
const sections = links.map((a) => document.querySelector(a.hash));
const topBtn = $("topBtn");
function onScroll() {
  const y = window.scrollY + $("header").offsetHeight + 80;
  let cur = 0;
  sections.forEach((s, i) => { if (s.offsetTop <= y) { cur = i; } });
  if (window.innerHeight + window.scrollY >= document.body.scrollHeight - 4) { cur = sections.length - 1; }
  links.forEach((a, i) => {
    a.classList.toggle("active", i === cur);
    if (i === cur) { a.setAttribute("aria-current", "true"); } else { a.removeAttribute("aria-current"); }
  });
  topBtn.classList.toggle("show", window.scrollY > 400);
}
window.addEventListener("scroll", onScroll, { passive: true });
window.addEventListener("resize", onScroll);
onScroll();
topBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

/* Contact form (frontend demonstration only). Only exists on the portfolio page. */
const form = $("contactForm");
if (form) {
const mailFallback = $("mailFallback");
function mailtoLink() {
  const body = "Name: " + $("fName").value + "\nEmail: " + $("fEmail").value + "\n\n" + $("fMessage").value;
  return "mailto:" + form.dataset.email + "?subject=" + encodeURIComponent($("fSubject").value || "Portfolio message") + "&body=" + encodeURIComponent(body);
}
mailFallback.addEventListener("click", () => { mailFallback.href = mailtoLink(); });
form.addEventListener("submit", (e) => {
  e.preventDefault();
  const checks = [
    ["fName", "eName", (v) => v.trim().length >= 2, "Please enter your full name."],
    ["fEmail", "eEmail", (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()), "Please enter a valid email address."],
    ["fSubject", "eSubject", (v) => v.trim().length >= 3, "Please enter a subject."],
    ["fMessage", "eMessage", (v) => v.trim().length >= 10, "Please write a message of at least 10 characters."]
  ];
  let ok = true;
  checks.forEach((c) => {
    const valid = c[2]($(c[0]).value);
    $(c[1]).textContent = valid ? "" : c[3];
    $(c[0]).setAttribute("aria-invalid", String(!valid));
    if (!valid) { ok = false; }
  });
  const msg = $("formOk");
  if (ok) {
    msg.hidden = false;
    msg.textContent = "Thank you! Your message is valid. Since this form is a demonstration, please use \"Send via email app\" below to send it.";
    mailFallback.href = mailtoLink();
    form.reset();
  } else {
    msg.hidden = true;
  }
});
}
