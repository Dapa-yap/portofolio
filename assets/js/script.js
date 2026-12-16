"use strict";
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const esc = s => String(s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const clamp = v => Math.min(1, Math.max(0, v));

/* ---------- Tab Portfolio ---------- */
const rails = { projects: $("#rail-projects"), certs: $("#rail-certs") };
function showTab(t) {
  $$(".tabs button").forEach(b => b.classList.toggle("on", b.dataset.t === t));
  const aw = t === "awards";
  $("#car").hidden = aw;
  $("#awards").hidden = !aw;
  Object.entries(rails).forEach(([k, r]) => { r.hidden = k !== t; if (k === t) r.scrollLeft = 0; });
}
$$(".tabs button").forEach(b => b.onclick = () => showTab(b.dataset.t));
const activeRail = () => $(".rail:not([hidden])");
$(".arr.l").onclick = () => activeRail().scrollBy({ left: -320, behavior: "smooth" });
$(".arr.r").onclick = () => activeRail().scrollBy({ left: 320, behavior: "smooth" });

/* ---------- Kirim data ke API PHP ---------- */
async function post(url, data) {
  const res = await fetch(url, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(data) });
  const json = await res.json().catch(() => ({}));
  if (!res.ok || !json.ok) throw new Error(json.error || I18N.error);
  return json;
}
function setNote(el, text, isErr) { el.textContent = text; el.classList.toggle("err", !!isErr); }
async function submit(btn, note, url, payload, onOk) {
  btn.disabled = true;
  try { onOk(await post(url, payload)); }
  catch (e) { setNote(note, e.message, true); }
  btn.disabled = false;
}

/* Komentar */
$("#sendC").onclick = () => {
  const name = $("#cn").value.trim(), text = $("#cc").value.trim(), note = $("#cNote");
  if (!name || !text) return setNote(note, I18N.fillComment, true);
  submit($("#sendC"), note, "api/comment.php", { name, text }, r => {
    const c = r.comment;
    $("#noC")?.remove();
    $("#cl").insertAdjacentHTML("afterbegin",
      `<div class="cm"><div class="av">${esc(Array.from(c.name)[0].toUpperCase())}</div><div style="flex:1"><b>${esc(c.name)}<span>${esc(c.date)}</span></b><p>${esc(c.text)}</p></div></div>`);
    $("#cnt").textContent = `(${r.total})`;
    $("#cn").value = $("#cc").value = "";
    setNote(note, I18N.commentSent);
  });
};

/* Pesan kontak */
$("#sendMsg").onclick = () => {
  const name = $("#mn").value.trim(), email = $("#me").value.trim(), message = $("#mm").value.trim(), note = $("#msgNote");
  if (!name || !email || !message) return setNote(note, I18N.fillMessage, true);
  submit($("#sendMsg"), note, "api/message.php", { name, email, message }, () => {
    $("#mn").value = $("#me").value = $("#mm").value = "";
    setNote(note, I18N.msgSent);
  });
};

/* ---------- Navbar + maskot ---------- */
const links = $$('#nav a[href^="#"]'), mascot = $("#mascot");
const place = a => { const r = a.getBoundingClientRect(); mascot.style.left = (r.left + r.width / 2) + "px"; };
function setOn(id) {
  links.forEach(a => a.classList.toggle("on", a.getAttribute("href") === "#" + id));
  document.body.classList.toggle("light", id === "portfolio" || id === "contact");
  place($("#nav a.on"));
}
const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) setOn(e.target.id); }), { rootMargin: "-45% 0px -50% 0px" });
$$("section").forEach(s => io.observe(s));
addEventListener("resize", () => place($("#nav a.on")));

/* ---------- Home: judul pas layar + kartu menggantung (fisika tali) ---------- */
(() => {
  const home = $("#home"), card = $("#idcard"), title = $("#heroTitle");
  const edge = $("#strapEdge"), rope = $("#strapPath");
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;

  function fit() {
    title.style.fontSize = "100px";
    const w = title.scrollWidth || 1;
    title.style.fontSize = Math.min(100 * innerWidth * .9 / w, innerHeight * .5) + "px";
  }
  fit();
  document.fonts?.ready.then(fit);
  addEventListener("resize", fit);

  const N = 9, GAP = 6;
  let W, H, ax, L, seg, cw, held = null, grab = { x: 0, y: 0 }, moved = 0, pts = [];
  function layout() {
    const r = home.getBoundingClientRect();
    W = r.width; H = r.height; cw = card.offsetWidth;
    ax = W * (W < 700 ? .74 : .78);
    L = Math.min(H * .30, 260);
    seg = L / (N - 1);
  }
  layout();
  for (let i = 0; i < N; i++) pts.push({ x: ax + i * .6, y: -14, ox: ax + i * .6 - 2.5, oy: -14 });

  function step() {
    for (let i = 1; i < N; i++) {
      const p = pts[i];
      if (p === held) continue;
      const vx = (p.x - p.ox) * .996, vy = (p.y - p.oy) * .996;
      p.ox = p.x; p.oy = p.y; p.x += vx; p.y += vy + .55;
    }
    pts[0].x = ax; pts[0].y = -14;
    for (let k = 0; k < 14; k++) {
      for (let i = 0; i < N - 1; i++) {
        const a = pts[i], b = pts[i + 1];
        const dx = b.x - a.x, dy = b.y - a.y, d = Math.hypot(dx, dy) || .0001, f = (d - seg) / d;
        const wa = i === 0 || a === held ? 0 : 1;
        const wb = b === held ? 0 : (i + 1 === N - 1 ? .4 : 1);
        const s = wa + wb;
        if (!s) continue;
        a.x += dx * f * wa / s; a.y += dy * f * wa / s;
        b.x -= dx * f * wb / s; b.y -= dy * f * wb / s;
      }
    }
    if (held) { held.ox = held.x; held.oy = held.y; }
  }

  function draw() {
    let d = `M${pts[0].x.toFixed(1)},${pts[0].y.toFixed(1)}`;
    for (let i = 1; i < N - 1; i++) {
      const p = pts[i], q = pts[i + 1];
      d += ` Q${p.x.toFixed(1)},${p.y.toFixed(1)} ${((p.x + q.x) / 2).toFixed(1)},${((p.y + q.y) / 2).toFixed(1)}`;
    }
    const e = pts[N - 1];
    d += ` L${e.x.toFixed(1)},${e.y.toFixed(1)}`;
    edge.setAttribute("d", d); rope.setAttribute("d", d);
    const a = pts[N - 2], rot = -Math.atan2(e.x - a.x, e.y - a.y);
    card.style.transform = `translate(${(e.x - cw / 2).toFixed(1)}px,${(e.y + GAP).toFixed(1)}px) rotate(${rot.toFixed(4)}rad)`;
  }

  /* tarik kartu */
  const local = ev => { const r = home.getBoundingClientRect(); return { x: ev.clientX - r.left, y: ev.clientY - r.top }; };
  card.addEventListener("pointerdown", ev => {
    if (reduce) return;
    const m = local(ev), e = pts[N - 1];
    held = e; grab = { x: m.x - e.x, y: m.y - e.y }; moved = 0;
    card.setPointerCapture(ev.pointerId); card.classList.add("drag");
  });
  card.addEventListener("pointermove", ev => {
    if (!held) return;
    const m = local(ev);
    let tx = m.x - grab.x, ty = m.y - grab.y;
    const dx = tx - ax, dy = ty + 14, d = Math.hypot(dx, dy), max = L * 1.02;
    if (d > max) { tx = ax + dx * max / d; ty = -14 + dy * max / d; }
    moved += Math.hypot(tx - held.x, ty - held.y);
    held.x = tx; held.y = ty;
  });
  const release = () => { held = null; card.classList.remove("drag"); };
  card.addEventListener("pointerup", () => {
    const wasClick = moved < 6;
    release();
    if (wasClick || reduce) flip();
  });
  card.addEventListener("pointercancel", release);
  function flip() {
    card.classList.toggle("flip");
    card.setAttribute("aria-pressed", card.classList.contains("flip"));
  }
  card.addEventListener("keydown", ev => { if (ev.key === "Enter" || ev.key === " ") { ev.preventDefault(); flip(); } });

  addEventListener("resize", () => { layout(); });

  /* loop 60Hz, berhenti saat home tidak terlihat */
  if (reduce) { for (let i = 0; i < 400; i++) step(); draw(); return; }
  let visible = true, last = 0, acc = 0;
  new IntersectionObserver(es => { visible = es[0].isIntersecting; }).observe(home);
  (function loop(t) {
    requestAnimationFrame(loop);
    if (!visible) { last = t; return; }
    acc += Math.min(50, t - (last || t)); last = t;
    while (acc >= 16.67) { step(); acc -= 16.67; }
    draw();
  })(0);
})();
setOn("home");

/* ---------- Ganti bahasa: tetap di section yang sedang dilihat ---------- */
$("#langBtn").addEventListener("click", e => {
  e.currentTarget.href = e.currentTarget.getAttribute("href").split("#")[0] + location.hash;
});
