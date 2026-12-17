/* Interactivité de la maquette. Données de démonstration gardées dans le navigateur (localStorage). */
(async () => {
'use strict';
const page = document.body.dataset.page;
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const norm = t => (t || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/\s+/g, ' ').trim();
const esc = v => String(v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const show = (el, on) => { el.style.display = on ? '' : 'none'; };
/* Libellé d'un bouton ou lien, sans le nom de l'icône */
const label = el => { const c = el.cloneNode(true); $$('.material-symbols-outlined', c).forEach(i => i.remove()); return norm(c.textContent); };
const icon = el => $('.material-symbols-outlined', el)?.textContent.trim();
const byLabel = (text, r = document) => $$('button, a', r).find(b => label(b) === norm(text));
const byIcon = (name, r = document) => $$('button', r).find(b => icon(b) === name);
const on = (el, fn) => el && el.addEventListener('click', e => { e.preventDefault(); fn(e); });

/* ---------- Données ---------- */
const KEY = 'edusecure-demo-v1';
const defaults = () => ({
  scans: 1240, activities: [], modules: [
    { code: 'INF-101', title: 'Algorithmique I', program: 'Génie Informatique', manager: 'Pr. Benali', semester: 1, status: 'Actif' },
    { code: 'INF-204', title: 'Bases de Données', program: 'Génie Logiciel', manager: 'Pr. Mansouri', semester: 3, status: 'Actif' },
    { code: 'MGT-301', title: 'Management de Projet', program: 'Management', manager: '', semester: 5, status: 'En attente' },
    { code: 'ANGL-101', title: 'Anglais Technique', program: 'Tronc Commun', manager: 'Mme. Dubois', semester: 1, status: 'Archivé' }
  ],
  students: [
    { id: '2023-0492', name: 'Alice Lemoine', group: 'A', exam: 14.5, cc: 12, status: 'pending', log: [] },
    { id: '2023-0105', name: 'Bastien Girard', group: 'A', exam: 8, cc: 10.5, status: 'pending', log: [] },
    { id: '2023-0881', name: 'Chloé Rousseau', group: 'B', exam: 16, cc: 15.5, status: 'validated', log: [] },
    { id: '2023-0112', name: 'David Martin', group: 'B', exam: null, cc: 11, status: 'rejected', log: [] },
    { id: '2023-0334', name: 'Émilie Lefebvre', group: 'A', exam: 13, cc: 14, status: 'pending', log: [] }
  ],
  profile: null, twoFactor: true, notifications: { validation: true, import: true }, exportHistory: [], exportModel: null
});
let db = defaults();
try { db = { ...db, ...JSON.parse(localStorage.getItem(KEY) || '{}') }; } catch (e) { /* stockage indisponible */ }
const save = () => { try { localStorage.setItem(KEY, JSON.stringify(db)); } catch (e) { toast('Sauvegarde locale impossible', true); } };
const now = () => new Date().toLocaleString('fr-FR', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });

/* ---------- Serveur ---------- */
async function api(method, url, body) {
  const token = decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] || '');
  const form = body instanceof FormData;
  const res = await fetch(url, { method, body: !body || form ? body : JSON.stringify(body),
    headers: { Accept: 'application/json', 'X-XSRF-TOKEN': token, ...(form ? {} : { 'Content-Type': 'application/json' }) } });
  if (res.status === 401 || res.status === 419) location.href = '/login';
  const json = res.status === 204 ? null : await res.json().catch(() => null);
  if (!res.ok) { toast(json?.message || 'Erreur du serveur.', true); throw new Error(res.status); }
  return json;
}
const server = await api('GET', '/data');
db = { ...db, ...server };
const applyAvatar = url => $$(`[data-alt^="Portrait of the department head"], [data-alt^="User profile pict"], [data-alt^="Portrait of Profe"], [data-alt="Avatar de l'utilisateur connecté"], [data-alt^="Current user avatar"], [data-alt="Portrait of admin user"]`)
  .forEach(e => { e.style.backgroundImage = `url("${url}")`; });
if (db.profile.avatar) applyAvatar(db.profile.avatar);
const push = s => api('PATCH', `/data/students/${s.id}`, { exam: s.exam, cc: s.cc, status: s.status }).catch(() => setTimeout(() => location.reload(), 2000));

/* ---------- Composants ---------- */
function toast(msg, error) {
  const t = document.createElement('div');
  t.setAttribute('role', 'status'); t.textContent = msg;
  t.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:100;padding:12px 18px;border-radius:8px;color:#fff;font-size:14px;background:${error ? '#dc2626' : '#0d121b'};box-shadow:0 8px 24px rgba(0,0,0,.2)`;
  document.body.append(t); setTimeout(() => t.remove(), 3200);
}
function modal(title, html, onOk, okText = 'Valider') {
  const m = document.createElement('dialog');
  m.style.cssText = 'border:0;border-radius:12px;padding:24px;width:min(440px,92vw);color:#0d121b';
  m.innerHTML = `<h3 style="font-weight:700;font-size:18px;margin-bottom:12px">${esc(title)}</h3><div style="font-size:14px">${html}</div>
  <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:20px"><button data-x style="padding:8px 14px">${onOk ? 'Annuler' : 'Fermer'}</button>${onOk ? `<button data-ok style="padding:8px 14px;border-radius:8px;background:#135bec;color:#fff">${okText}</button>` : ''}</div>`;
  document.body.append(m); m.showModal();
  m.addEventListener('close', () => m.remove());
  $('[data-x]', m).onclick = () => m.close();
  if (onOk) $('[data-ok]', m).onclick = () => { if (onOk(m) !== false) m.close(); };
}
function download(name, content, type = 'text/csv;charset=utf-8') {
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob(['\ufeff' + content], { type })); a.download = name; a.click();
  setTimeout(() => URL.revokeObjectURL(a.href), 1000);
}
/* Le préfixe ' empêche un tableur d'exécuter une cellule comme formule */
const toCsv = rows => rows.map(r => r.map(v => { let s = String(v ?? ''); if (/^[=+\-@]/.test(s)) s = "'" + s; return `"${s.replace(/"/g, '""')}"`; }).join(';')).join('\r\n');
function pickFile(accept, fn) { const i = document.createElement('input'); i.type = 'file'; i.accept = accept; i.onchange = () => i.files[0] && fn(i.files[0]); i.click(); }

/* ---------- Navigation commune ---------- */
const routes = {
  'tableau de bord': '/', 'accueil': '/', 'filieres & modules': '/modules', 'gestion des modules et filieres': '/modules',
  'scanner / upload': '/importation', 'scans': '/importation', 'importation': '/importation', 'importation et numerisation des notes': '/importation',
  'feuilles de notes': '/validation', 'scolarite': '/validation', 'validation': '/validation', 'etudiants': '/etudiants', 'classes': '/classes', 'notes': '/validation',
  'consultation et validation des notes': '/validation', 'rapports': '/exportation', 'exportation des donnees': '/exportation',
  'jurys': '/exportation', 'examens': '/validation', 'gestion des notes': '/validation', 'parametres': '/profil', 'utilisateurs': '/utilisateurs'
};
$$('a[href="#"]').forEach(a => {
  const name = label(a);
  if (name === 'utilisateurs' && !db.perms.users) { a.style.display = 'none'; return; }
  if (page === 'profil' && ['informations personnelles', 'roles & permissions', 'securite', 'notifications'].includes(name)) return;
  if (page === 'modules' && ['modules', 'filieres', 'semestres', 'responsables'].includes(name)) return;
  if (routes[name]) a.href = routes[name];
  else if (name === 'deconnexion') on(a, logout);
  else if (name === 'contactez le support') on(a, () => modal('Support', '<p>Écrivez au service informatique : support@universite.edu (adresse de démonstration).</p>'));
  else on(a, () => toast('Cet écran ne figure pas dans la maquette fournie.'));
});

/* Liens vers les modules Classes et Étudiants (TP Eloquent) ajoutés à la barre de navigation de chaque écran */
(() => {
  const home = $$('a').find(a => ['tableau de bord', 'accueil'].includes(label(a)) && a.parentElement?.tagName !== 'LI' && $$('a', a.parentElement).length > 2);
  if (!home) return;
  const siblings = $$('a', home.parentElement);
  const model = siblings.find(a => !/font-bold|text-primary|bg-white|bg-primary/.test(a.className)) || home;
  [['Classes', '/classes'], ['Étudiants', '/etudiants']].forEach(([text, href]) => {
    const existing = siblings.find(a => label(a) === norm(text));
    if (existing) { existing.href = href; return; }
    const a = model.cloneNode(true);
    $$('.material-symbols-outlined', a).forEach(i => { i.textContent = text === 'Classes' ? 'groups' : 'school'; });
    if (!$('.material-symbols-outlined', a)) a.textContent = text; else a.lastChild.textContent = ' ' + text;
    a.href = href; a.className = model.className.replace(/font-bold|text-primary|bg-white|dark:bg-slate-800|rounded-full shadow-sm/g, '');
    siblings[siblings.length - 1].after(a);
  });
})();

function logout() { modal('Déconnexion', '<p>Voulez-vous quitter la session ?</p>', () => { api('POST', '/logout').then(() => { location.href = '/login'; }); }, 'Se déconnecter'); }
if (byLabel('Déconnexion')?.tagName === 'BUTTON') on(byLabel('Déconnexion'), logout);
const alerts = () => modal('Notifications', '<p><b>Moyenne critique</b><br>Module « Chimie Org. » : moyenne inférieure à 8/20.</p><p style="margin-top:8px"><b>Fichier corrompu</b><br>Scan #4024 illisible.</p>');
on(byIcon('notifications'), alerts);
on(byIcon('help'), () => modal('Aide', '<p>Cochez des étudiants, puis validez ou rejetez la sélection. Une note validée est verrouillée.</p>'));
on(byIcon('menu'), () => { const s = $('aside'); const open = getComputedStyle(s).display !== 'none'; s.style.cssText = open ? 'display:none' : 'display:flex;position:fixed;z-index:50;inset:0 auto 0 0;background:#fff'; });

/* ---------- Tableau de bord ---------- */
if (page === 'dashboard') {
  const kpi = (title, value) => { const p = $$('p').find(e => norm(e.textContent) === norm(title)); if (p) p.nextElementSibling.textContent = value; };
  const pending = db.students.filter(s => s.status === 'pending').length;
  kpi('Feuilles Scannées', db.scans.toLocaleString('en-US'));
  kpi('Modules Actifs', 12 + db.modules.filter(m => m.status === 'Actif').length - 2);
  kpi('Validations Requises', pending);
  const chip = $$('span').find(s => /en attente$/.test(s.textContent.trim())); if (chip) chip.textContent = `${pending} en attente`;
  const body = $('tbody'), model = body.rows[0];
  db.activities.slice(0, 3).reverse().forEach(a => {
    const r = model.cloneNode(true), c = r.cells;
    $('div div', c[0]).textContent = a.module.slice(0, 2).toUpperCase(); $('span', c[0]).textContent = a.module;
    c[1].textContent = 'Prof. Martin'; c[2].textContent = a.date; body.prepend(r);
  });
  $$('tr', body).forEach(r => {
    const b = $('button', r); if (!b) return;
    on(b, () => {
      const title = $('span', r.cells[0]).textContent;
      if (icon(b) === 'replay') modal('Relancer le scan', `<p>Relancer la numérisation de « ${esc(title)} » ?</p>`, () => { location.href = '/importation'; });
      else modal(title, `<p>Professeur : ${esc(r.cells[1].textContent)}<br>Date : ${esc(r.cells[2].textContent)}<br>Statut : ${esc(r.cells[3].textContent)}</p>`);
    });
  });
  on(byLabel('Tout voir'), () => modal('Toutes les activités', $$('tr', body).map(r => `<p>${esc($('span', r.cells[0]).textContent)} : ${esc(r.cells[3].textContent.trim())}</p>`).join('')));
  const search = $('header input');
  search.addEventListener('input', () => $$('tr', body).forEach(r => show(r, norm(r.textContent).includes(norm(search.value)))));
  const card = t => $$('button').find(b => norm(b.textContent).includes(norm(t)));
  on(card('Nouveau Scan'), () => location.href = '/importation');
  on(card('Upload PDF'), () => location.href = '/importation');
  on(card('Générer Rapport'), () => location.href = '/exportation');
  on(byLabel('Voir détails'), () => modal('Fichier corrompu', '<p>Scan #4024 illisible. Veuillez numériser de nouveau la feuille.</p>', () => { location.href = '/importation'; }, 'Re-scanner'));
  on($('aside button'), () => show($('aside button').closest('div.rounded-xl') || $('aside button').parentElement.parentElement, false));
  const period = $('select');
  const bars = $$('[style*="height"]', period.closest('div').parentElement.parentElement).concat($$('[class*="h-["]', period.parentElement.nextElementSibling)).filter((e, i, a) => a.indexOf(e) === i);
  const initial = bars.map(b => b.getBoundingClientRect().height);
  period.addEventListener('change', () => bars.forEach((b, i) => { b.style.height = period.selectedIndex ? `${initial[i] * [1.2, .7, .85, 1.15, .9][i % 5]}px` : ''; }));
}

/* ---------- Modules et filières ---------- */
if (page === 'modules') {
  const body = $('tbody'), samples = [...body.rows].map(r => r.cloneNode(true));
  const template = { 'Actif': samples[0], 'En attente': samples[2], 'Archivé': samples[3] };
  const selectedClass = samples[1].className;
  const head = $('thead').innerHTML;
  const panel = $$('h3').find(h => norm(h.textContent) === 'details du module').closest('div.rounded-xl, div.shadow-lg') || $$('h3')[0].parentElement.parentElement.parentElement;
  const [code, title] = $$('input[type="text"]', panel);
  const [semester, program] = $$('select', panel);
  const active = $('input[type="checkbox"]', panel);
  const managerName = $$('p', panel).find(p => /^Pr\./.test(p.textContent.trim()));
  const subtitle = $$('p', panel).find(p => /Modification/.test(p.textContent));
  const search = $('main input[placeholder^="Rechercher"]');
  const counter = $$('p').find(p => /Affichage/.test(p.textContent));
  let current = 1, pageNo = 0, filter = '', sorted = false, tab = 'modules', manager = '';
  semester.innerHTML = [1, 2, 3, 4, 5, 6].map(n => `<option value="${n}">Semestre ${n}</option>`).join('');
  program.innerHTML = [...new Set(['Génie Logiciel', 'Réseaux & Télécoms', 'Data Science', ...db.modules.map(m => m.program)])].map(p => `<option>${esc(p)}</option>`).join('');

  function open(i) {
    current = i; const m = i === null ? { code: '', title: '', semester: 1, program: 'Génie Logiciel', manager: '', status: 'Actif' } : db.modules[i];
    show(panel, true); code.value = m.code; title.value = m.title; semester.value = m.semester; program.value = m.program;
    active.checked = m.status === 'Actif'; manager = m.manager; managerName.textContent = manager || 'Non assigné';
    subtitle.textContent = i === null ? 'Nouveau module' : `Modification de ${m.code}`; render();
  }
  function render() {
    const table = body.closest('table');
    if (tab !== 'modules') {
      const key = { filieres: 'program', semestres: 'semester', responsables: 'manager' }[tab], groups = {};
      db.modules.forEach(m => { const k = tab === 'semestres' ? `Semestre ${m[key]}` : m[key] || 'Non assigné'; (groups[k] ||= []).push(m.code); });
      $('thead', table).innerHTML = '<tr><th class="px-6 py-4">Nom</th><th class="px-6 py-4">Modules</th></tr>';
      body.innerHTML = Object.entries(groups).map(([k, v]) => `<tr><td class="px-6 py-4 font-semibold">${esc(k)}</td><td class="px-6 py-4">${esc(v.join(', '))}</td></tr>`).join('');
      counter.textContent = `${Object.keys(groups).length} éléments`; return;
    }
    $('thead', table).innerHTML = head; body.innerHTML = '';
    let list = db.modules.map((m, i) => [m, i]).filter(([m]) => (!filter || m.status === filter) && norm(`${m.code} ${m.title} ${m.manager}`).includes(norm(search.value)));
    if (sorted) list.sort((a, b) => a[0].title.localeCompare(b[0].title, 'fr'));
    pageNo = Math.max(0, Math.min(pageNo, Math.ceil(list.length / 4) - 1));
    list.slice(pageNo * 4, pageNo * 4 + 4).forEach(([m, i]) => {
      const r = (m.manager ? template[m.status] : samples[2]).cloneNode(true), c = r.cells;
      c[0].textContent = m.code;
      const [t, p] = $$('span', c[1]); t.textContent = m.title; p.textContent = m.program;
      $('span', c[2]).textContent = m.manager || 'Non assigné';
      $('span', c[3]).textContent = `S${m.semester}`;
      const badge = template[m.status].cells[4].cloneNode(true); c[4].replaceWith(badge);
      if (i === current) r.className = selectedClass;
      r.style.cursor = 'pointer'; r.onclick = () => open(i); body.append(r);
    });
    counter.textContent = list.length ? `Affichage de ${pageNo * 4 + 1} à ${Math.min(list.length, pageNo * 4 + 4)} sur ${list.length} résultats` : 'Aucun résultat';
  }
  on(byLabel('Enregistrer', panel), async () => {
    const c = code.value.trim().toUpperCase(), t = title.value.trim();
    if (!c || !t) return toast('Le code et l’intitulé sont obligatoires.', true);
    if (db.modules.some((m, i) => m.code === c && i !== current)) return toast('Ce code existe déjà.', true);
    const old = current === null ? null : db.modules[current];
    const m = { code: c, title: t, semester: +semester.value, program: program.value, manager, status: active.checked ? 'Actif' : old?.status === 'En attente' ? 'En attente' : 'Archivé' };
    await api(old ? 'PUT' : 'POST', old ? `/data/modules/${encodeURIComponent(old.code)}` : '/data/modules', m);
    if (current === null) { db.modules.push(m); current = db.modules.length - 1; pageNo = 999; } else db.modules[current] = m;
    save(); open(current); toast('Module enregistré.');
  });
  on(byLabel('Annuler', panel), () => current === null ? show(panel, false) : open(current));
  on(byIcon('close', panel), () => { show(panel, false); current = -1; render(); });
  on(byIcon('delete', panel), () => { if (current === null || current < 0) return; modal('Supprimer le module', `<p>Supprimer ${esc(db.modules[current].code)} ?</p>`, () => { api('DELETE', `/data/modules/${encodeURIComponent(db.modules[current].code)}`).then(() => { db.modules.splice(current, 1); current = -1; show(panel, false); render(); }); }, 'Supprimer'); });
  on(byLabel('Changer', panel), () => modal('Responsable', `<input id="mgr" style="width:100%" value="${esc(manager)}" placeholder="Pr. Nom">`, m => { manager = $('#mgr', m).value.trim(); managerName.textContent = manager || 'Non assigné'; }));
  on(byLabel('Nouveau Module'), () => { tab = 'modules'; open(null); code.focus(); });
  on(byLabel('Importer CSV'), () => pickFile('.csv', async f => {
    let added = 0;
    for (const line of (await f.text()).replace(/^\ufeff/, '').split(/\r?\n/)) {
      const [c, t, p, s, mg] = line.split(/[;,]/).map(x => x?.trim().replace(/^"|"$/g, ''));
      if (!c || !t || norm(c) === 'code' || db.modules.some(m => m.code === c.toUpperCase())) continue;
      const m = ({ code: c.toUpperCase(), title: t, program: p || 'Tronc Commun', semester: parseInt(String(s).replace(/\D/g, '')) || 1, manager: mg || '', status: 'Actif' }); await api('POST', '/data/modules', m); db.modules.push(m); added++;
    }
    save(); render(); toast(added ? `${added} module(s) importé(s).` : 'Aucun module importé. Format : code;intitulé;filière;semestre;responsable', !added);
  }));
  on(byLabel('Filtres'), () => { const s = ['', 'Actif', 'En attente', 'Archivé']; filter = s[(s.indexOf(filter) + 1) % s.length]; pageNo = 0; render(); toast(`Filtre : ${filter || 'tous les statuts'}`); });
  on(byLabel('Trier'), () => { sorted = !sorted; render(); toast(sorted ? 'Trié par intitulé' : 'Ordre d’origine'); });
  on(byLabel('Préc.'), () => { pageNo--; render(); });
  on(byLabel('Suiv.'), () => { pageNo++; render(); });
  search.addEventListener('input', () => { pageNo = 0; render(); });
  const tabs = ['modules', 'filieres', 'semestres', 'responsables'].map(n => [n, $$('main a').find(a => label(a) === n)]);
  const onClass = tabs[0][1].className, offClass = tabs[1][1].className, bar = $$('span', tabs[0][1]).find(s => !s.textContent.trim());
  tabs.forEach(([n, a]) => on(a, () => { tab = n; tabs.forEach(([, x]) => x.className = offClass); a.className = onClass; if (bar) a.append(bar); render(); }));
  if (!db.perms.modules) {
    ['Nouveau Module', 'Importer CSV'].forEach(t => { const b = byLabel(t); if (b) b.style.display = 'none'; });
    [byLabel('Enregistrer', panel), byIcon('delete', panel), byLabel('Changer', panel)].forEach(b => { if (b) b.style.display = 'none'; });
    $$('input, select', panel).forEach(i => { i.disabled = true; });
  }
  open(1);
}

/* ---------- Importation ---------- */
if (page === 'importation') {
  const input = $('input[type="file"]'), zone = input.parentElement;
  const firstDelete = byIcon('delete'), sample = firstDelete.parentElement.cloneNode(true), list = firstDelete.parentElement.parentElement;
  const heading = $$('p').find(p => /Fichiers en attente/.test(p.textContent));
  const ready = $$('p').find(p => /fichiers sélectionnés/.test(p.textContent));
  const selects = $$('form select'), date = $('input[type="date"]');
  const steps = $$('span').filter(s => /^[123]$/.test(s.textContent.trim()));
  const stepOn = steps[0].className, stepOff = steps[1].className;
  const setStep = n => steps.forEach((s, i) => s.className = i < n ? stepOn : stepOff);
  let files = [];
  input.accept = '.pdf,.jpg,.jpeg,.png';
  function render() {
    $$(':scope > div', list).forEach(d => d.remove());
    files.forEach((f, i) => {
      const r = sample.cloneNode(true), ps = $$('p', r);
      ps[0].textContent = f.name; ps[1].textContent = `${(f.size / 1048576).toFixed(1)} MB`;
      $('.material-symbols-outlined', r).textContent = /pdf$/i.test(f.name) ? 'picture_as_pdf' : 'image';
      on($('button', r), () => { files.splice(i, 1); render(); }); list.append(r);
    });
    heading.textContent = `Fichiers en attente (${files.length})`;
    ready.textContent = `${files.length} fichier(s) sélectionné(s) pour traitement OCR`;
  }
  function add(items) {
    [...items].forEach(f => {
      if (!/\.(pdf|jpe?g|png)$/i.test(f.name)) return toast(`${f.name} : format non accepté.`, true);
      if (f.size > 25 * 1048576) return toast(`${f.name} dépasse 25 Mo.`, true);
      files.push({ name: f.name, size: f.size, file: f });
    });
    input.value = ''; render();
  }
  input.addEventListener('change', () => add(input.files));
  zone.addEventListener('dragover', e => e.preventDefault());
  zone.addEventListener('drop', e => { e.preventDefault(); add(e.dataTransfer.files); });
  selects.forEach(s => s.addEventListener('change', () => setStep(selects.every(x => x.value) && date.value ? 2 : 1)));
  date.addEventListener('change', () => setStep(selects.every(x => x.value) && date.value ? 2 : 1));
  $('form').addEventListener('submit', e => e.preventDefault());
  on(byLabel('Annuler'), () => { files = []; $('form').reset(); setStep(1); render(); toast('Importation annulée.'); });
  const go = byLabel('Numériser et Enregistrer');
  on(go, () => {
    if (!files.length) return toast('Ajoutez au moins un fichier.', true);
    const missing = selects.find(s => !s.value) || (!date.value && date);
    if (missing) { missing.focus(); return toast('Complétez la catégorisation avant de numériser.', true); }
    go.disabled = true; setStep(3); toast('Numérisation en cours (OCR simulé)…');
    const data = new FormData();
    ['department', 'program', 'semester'].forEach((k, i) => data.append(k, selects[i].value));
    data.append('module', selects[3].selectedOptions[0].textContent); data.append('exam_date', date.value);
    files.forEach(f => data.append('files[]', f.file));
    api('POST', '/data/imports', data).then(() => {
      files = []; render(); go.disabled = false;
      modal('Importation terminée', '<p>Les feuilles sont enregistrées.</p>', () => { location.href = '/validation'; }, 'Voir les notes');
    }).catch(() => { go.disabled = false; setStep(2); });
  });
  render();
}

/* ---------- Consultation et validation ---------- */
if (page === 'validation') {
  const body = $('tbody'), samples = [...body.rows].map(r => r.cloneNode(true));
  const template = { pending: samples[0], validated: samples[2], rejected: samples[3] };
  const avatars = Object.fromEntries(samples.map(r => [r.cells[2].textContent.trim(), $('div > div', r.cells[1]).outerHTML]));
  const badges = { pending: samples[0].cells[6].innerHTML, validated: samples[2].cells[6].innerHTML, rejected: samples[3].cells[6].innerHTML };
  const [program, module, status] = $$('main select');
  const search = $('main input[placeholder^="Nom"]'), all = $('thead input');
  const selected = new Set(['2023-0105', '2023-0334']);
  const count = $$('span').find(s => s.textContent.trim() === '2' && s.parentElement.textContent.includes('sélectionnés'));
  const avg = s => s.exam == null || s.cc == null ? '-' : ((s.exam + s.cc) / 2).toFixed(2).padStart(5, '0');
  const kpi = (t, v) => { const s = $$('main span').find(e => norm(e.textContent) === norm(t)); const n = s && s.closest('div').parentElement; const val = n && $$(':scope > span', n)[0]; if (val) val.textContent = v; };
  const base = { pending: 12, validated: 45, rejected: 3 }, initial = { pending: 3, validated: 1, rejected: 1 };
  const visible = () => db.students.filter(s => program.selectedIndex === 0 && module.selectedIndex === 0 && (!status.value || s.status === status.value) && norm(`${s.name} ${s.id}`).includes(norm(search.value)));
  const change = (s, st) => { s.status = st; s.log.push(`${now()} : ${{ validated: 'validée', rejected: 'rejetée', pending: 'remise en attente' }[st]}`); push(s); };
  function summary() {
    count.textContent = selected.size;
    const list = visible(); all.checked = list.length > 0 && list.every(s => selected.has(s.id));
    ['pending', 'validated', 'rejected'].forEach(k => kpi({ pending: 'En attente', validated: 'Validées auj.', rejected: 'Rejetées' }[k], base[k] - initial[k] + db.students.filter(s => s.status === k).length));
  }
  function render() {
    body.innerHTML = '';
    visible().forEach(s => {
      const r = template[s.status].cloneNode(true), c = r.cells;
      const box = $('input', c[0]); box.checked = selected.has(s.id);
      box.onchange = () => { box.checked ? selected.add(s.id) : selected.delete(s.id); summary(); };
      $('div > div', c[1]).outerHTML = avatars[s.id] || avatars['2023-0492'].replace(/>\s*AL\s*</, `>${esc(s.name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase())}<`);
      const [n, g] = $$('span', c[1]).slice(-2); n.textContent = s.name; g.textContent = `Groupe ${s.group}`;
      c[2].textContent = s.id;
      [['exam', c[3]], ['cc', c[4]]].forEach(([k, cell]) => {
        if (s.status === 'validated') { const sp = $('span', template.validated.cells[3]).cloneNode(); sp.textContent = s[k].toFixed(1); cell.replaceChildren(sp); return; }
        const i = $('input', template.pending.cells[3]).cloneNode(); i.removeAttribute('value'); i.min = 0; i.max = 20; i.step = .25; i.value = s[k] ?? ''; i.placeholder = '-';
        i.onchange = () => {
          const v = i.value === '' ? null : Number(i.value);
          if (v !== null && (v < 0 || v > 20)) { i.value = s[k] ?? ''; return toast('La note doit être comprise entre 0 et 20.', true); }
          s.log.push(`${now()} : note ${k === 'exam' ? 'examen' : 'CC'} ${s[k] ?? '-'} → ${v ?? '-'}`); s[k] = v; c[5].textContent = avg(s); push(s);
        };
        cell.replaceChildren(i);
      });
      c[5].textContent = avg(s); c[6].innerHTML = badges[s.status];
      on(byIcon('description', r), () => modal('Scan de la feuille', `<p>${esc(s.name)} (${esc(s.id)})<br>Aucune image de scan dans la démonstration.</p>`));
      if (db.perms.modules) on(byIcon('check', r), () => validate([s])); else byIcon('check', r)?.remove();
      on(byIcon('history', r), () => modal(`Historique : ${s.name}`, s.log.length ? s.log.map(l => `<p>${esc(l)}</p>`).join('') : '<p>Aucune modification enregistrée.</p>'));
      on(byIcon('replay', r), () => { change(s, 'pending'); save(); render(); toast('Scan relancé : saisissez la note manquante.'); });
      body.append(r);
    });
    if (!body.rows.length) body.innerHTML = '<tr><td colspan="8" style="padding:24px;text-align:center">Aucun étudiant ne correspond à ces filtres.</td></tr>';
    summary();
  }
  function validate(list) {
    const ok = list.filter(s => s.status === 'pending' && avg(s) !== '-');
    ok.forEach(s => change(s, 'validated')); save(); render();
    toast(ok.length ? `${ok.length} note(s) validée(s).` : 'Rien à valider : il faut une note en attente et complète.', !ok.length);
  }
  const chosen = () => db.students.filter(s => selected.has(s.id));
  if (!db.perms.modules) ['Valider la sélection', 'Rejeter la sélection'].forEach(t => { const b = byLabel(t); if (b) b.style.display = 'none'; });
  on(byLabel('Valider la sélection'), () => validate(chosen()));
  on(byLabel('Rejeter la sélection'), () => {
    const list = chosen().filter(s => s.status === 'pending');
    if (!list.length) return toast('Sélectionnez des notes en attente.', true);
    modal('Rejeter', `<p>Rejeter ${list.length} note(s) ?</p>`, () => { list.forEach(s => change(s, 'rejected')); save(); render(); }, 'Rejeter');
  });
  on(byLabel('Tout désélectionner'), () => { selected.clear(); render(); });
  all.onchange = () => { visible().forEach(s => all.checked ? selected.add(s.id) : selected.delete(s.id)); render(); };
  [program, module, status].forEach(s => s.onchange = render);
  search.oninput = render;
  const global = $('header input'); if (global) global.oninput = () => { search.value = global.value; render(); };
  const importBtn = byLabel('Importer');
  if (importBtn && importBtn.parentElement && db.perms.modules) {
    const addBtn = importBtn.cloneNode(true);
    addBtn.innerHTML = `<span class="material-symbols-outlined text-[18px]">person_add</span><span>Ajouter un étudiant</span>`;
    addBtn.className = "flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition-colors shadow-sm";
    importBtn.parentElement.insertBefore(addBtn, importBtn);
    on(addBtn, () => {
      modal('Ajouter un étudiant', `
        <div class="flex flex-col gap-3 text-sm">
          <input id="st-mat" class="border rounded-lg px-3 py-2 w-full" placeholder="Matricule (ex: 2026-0142)">
          <input id="st-name" class="border rounded-lg px-3 py-2 w-full" placeholder="Nom complet (ex: Amadou Diop)">
          <input id="st-grp" class="border rounded-lg px-3 py-2 w-full" placeholder="Groupe (ex: A)" value="A">
          <div class="grid grid-cols-2 gap-2">
            <input id="st-exam" type="number" step="0.25" min="0" max="20" class="border rounded-lg px-3 py-2 w-full" placeholder="Note Examen">
            <input id="st-cc" type="number" step="0.25" min="0" max="20" class="border rounded-lg px-3 py-2 w-full" placeholder="Note CC">
          </div>
        </div>
      `, async () => {
        const payload = {
          matricule: $('#st-mat').value.trim(),
          name: $('#st-name').value.trim(),
          group: $('#st-grp').value.trim() || 'A',
          exam: $('#st-exam').value === '' ? null : +$('#st-exam').value,
          cc: $('#st-cc').value === '' ? null : +$('#st-cc').value,
        };
        if (!payload.matricule || !payload.name) return toast('Matricule et nom obligatoires.', true);
        const created = await api('POST', '/data/students', payload);
        db.students.push(created);
        render();
        toast('Étudiant ajouté avec succès.');
      }, 'Enregistrer');
    });
  }
  on(byLabel('Exporter'), () => download('notes.csv', toCsv([['Matricule', 'Étudiant', 'Examen', 'CC', 'Moyenne'], ...visible().map(s => [s.id, s.name, s.exam, s.cc, avg(s)])])));
  on(byLabel('Importer'), () => pickFile('.csv', async f => {
    let n = 0;
    (await f.text()).split(/\r?\n/).forEach(line => {
      const c = line.split(';').map(x => x.trim().replace(/^"|"$/g, ''));
      const s = db.students.find(x => x.id === c[0]); if (!s || s.status === 'validated') return;
      const num = v => v !== '' && v !== undefined && +v.replace(',', '.') >= 0 && +v.replace(',', '.') <= 20 ? +v.replace(',', '.') : null;
      const ex = num(c[2]), cc = num(c[3]); if (ex === null || cc === null) return;
      s.exam = ex; s.cc = cc; change(s, 'pending'); n++;
    });
    save(); render(); toast(`${n} ligne(s) mise(s) à jour.`, !n);
  }));
  $$('button').filter(b => /^(\d+|chevron_left|chevron_right)$/.test(b.textContent.trim())).forEach(b => on(b, () => toast('La démonstration ne contient que la première page.')));
  render();
}

/* ---------- Exportation ---------- */
if (page === 'exportation') {
  const style = document.createElement('style');
  style.textContent = '@media print{body *{visibility:hidden}#doc,#doc *{visibility:visible}#doc{position:absolute;left:0;top:0;width:100%;transform:none!important}}';
  document.head.append(style);
  const table = $('table'), sheet = table.closest('div.bg-white') || table.parentElement.parentElement; sheet.id = 'doc';
  const title = $('h4', sheet), formats = ['PDF', 'Excel (.xlsx)', 'CSV'].map(t => byLabel(t));
  const onClass = formats[0].className, offClass = formats[1].className;
  const exportButton = $$('button').find(b => /Exporter le fichier/.test(b.textContent));
  const exportText = $$('span', exportButton).find(s => /Exporter/.test(s.textContent));
  const radios = $$('input[name="docType"]'), checks = $$('form input[type="checkbox"]'), selects = $$('form select');
  const notes = table.innerHTML;
  const students = db.students;
  let format = 0, zoom = 1;
  const rows = () => [...table.rows].map(r => [...r.cells].map(c => c.textContent.trim()));
  function preview() {
    const type = radios.findIndex(r => r.checked);
    title.textContent = ['RELEVÉ DE NOTES', 'RAPPORT DE JURY', 'LISTE DES ÉTUDIANTS', 'DONNÉES BRUTES'][type];
    const who = $$('p', sheet).find(p => norm(p.textContent) === 'etudiant')?.parentElement; if (who) show(who, type === 0 && checks[0].checked);
    if (type === 0) table.innerHTML = notes;
    else {
      const head = type === 2 ? ['Matricule', 'Nom', 'Groupe'] : type === 1 ? ['Matricule', 'Nom', 'Moyenne', 'Décision'] : ['Matricule', 'Nom', 'Examen', 'CC'];
      const line = s => {
        const m = s.exam == null ? null : (s.exam + s.cc) / 2;
        return type === 2 ? [s.id, s.name, s.group] : type === 1 ? [s.id, s.name, m == null ? '-' : m.toFixed(2), m == null ? 'En attente' : m >= 10 ? 'Admis' : 'Ajourné'] : [s.id, s.name, s.exam ?? '-', s.cc];
      };
      table.innerHTML = `<thead><tr>${head.map(h => `<th style="text-align:left;padding:8px">${h}</th>`).join('')}</tr></thead><tbody>${students.map(s => `<tr>${line(s).map(v => `<td style="padding:8px">${esc(v)}</td>`).join('')}</tr>`).join('')}</tbody>`;
    }
    if (table.tFoot) show(table.tFoot, checks[1].checked);
    const session = $$('p', sheet).find(p => /^Session/.test(p.textContent.trim()));
    if (session) session.textContent = `Session ${selects[2].value} - ${selects[1].value}`;
    const date = $$('p', sheet).find(p => /Généré le/.test(p.textContent));
    if (date) date.textContent = `Généré le: ${new Date().toLocaleDateString('fr-FR')}`;
  }
  formats.forEach((b, i) => on(b, () => { format = i; formats.forEach((x, j) => x.className = i === j ? onClass : offClass); exportText.textContent = `Exporter le fichier (${['PDF', 'XLSX', 'CSV'][i]})`; }));
  $$('form input, form select').forEach(e => e.addEventListener('change', preview));
  const record = f => { db.exportHistory.unshift(`${now()} : ${title.textContent} (${f})`); save(); };
  on(exportButton, () => {
    if (format === 0) { record('PDF'); return window.print(); }
    if (format === 2) { record('CSV'); return download('export.csv', toCsv(rows())); }
    const make = () => { const wb = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(rows()), 'Export'); XLSX.writeFile(wb, 'export.xlsx'); record('XLSX'); };
    if (window.XLSX) return make();
    const s = document.createElement('script'); s.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js'; s.onload = make;
    s.onerror = () => toast('Export Excel : connexion Internet nécessaire.', true); document.head.append(s);
  });
  on(byLabel('Imprimer'), () => window.print());
  on(byLabel('Historique'), () => modal('Historique des exports', db.exportHistory.length ? db.exportHistory.slice(0, 10).map(x => `<p>${esc(x)}</p>`).join('') : '<p>Aucun export pour le moment.</p>'));
  on(byLabel('Sauvegarder modèle'), () => { db.exportModel = { type: radios.findIndex(r => r.checked), checks: checks.map(c => c.checked) }; save(); toast('Modèle sauvegardé.'); });
  on(byIcon('add'), () => { zoom = Math.min(1.4, zoom + .1); sheet.style.transform = `scale(${zoom})`; sheet.style.transformOrigin = 'top center'; });
  on(byIcon('remove'), () => { zoom = Math.max(.6, zoom - .1); sheet.style.transform = `scale(${zoom})`; sheet.style.transformOrigin = 'top center'; });
  if (db.exportModel) { radios[db.exportModel.type].checked = true; db.exportModel.checks.forEach((v, i) => checks[i].checked = v); }
  $('form').addEventListener('submit', e => e.preventDefault());
  preview();
}

/* ---------- Profil et compte ---------- */
if (page === 'profil') {
  const fields = ['firstName', 'lastName', 'email', 'phone', 'department'].map(id => $('#' + id));
  const name = $$('main h3')[0], mail = name.nextElementSibling, avatar = name.parentElement.previousElementSibling;
  const fill = () => { name.textContent = `${fields[0].value} ${fields[1].value}`; mail.textContent = fields[2].value; };
  if (db.profile) { db.profile.fields.forEach((v, i) => fields[i].value = v); fill(); if (db.profile.avatar) avatar.style.backgroundImage = `url("${db.profile.avatar}")`; }
  let picture = db.profile?.avatar;
  const roleText = { admin: 'Les administrateurs ont un accès complet pour gérer les utilisateurs, les archives et les paramètres système.',
    scolarite: 'La scolarité gère les modules, les étudiants, l’importation, la validation et l’export des notes.',
    enseignant: 'Les enseignants saisissent les notes et importent les feuilles ; la validation est réservée à la scolarité.' }[db.role];
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  for (let n = walker.nextNode(); n; n = walker.nextNode()) {
    if (n.data.trim() === 'Administrateur') n.data = n.data.replace('Administrateur', db.roleLabel);
    else if (n.data.includes('Les administrateurs ont')) n.data = roleText;
  }
  on(byLabel('Sauvegarder'), async () => {
    if (!fields[0].value.trim() || !fields[1].value.trim()) return toast('Prénom et nom obligatoires.', true);
    if (!fields[2].value || !fields[2].checkValidity()) return toast('Adresse email invalide.', true);
    const [firstName, lastName, email, phone, department] = fields.map(f => f.value);
    await api('PUT', '/data/profile', { firstName, lastName, email, phone, department });
    db.profile = { fields: fields.map(f => f.value), avatar: picture }; save(); fill(); toast('Profil enregistré.');
  });
  on(byLabel("Changer l'avatar"), () => pickFile('image/png,image/jpeg,image/webp', async f => {
    if (f.size > 1048576) return toast('Image de 1 Mo maximum.', true);
    const data = new FormData(); data.append('avatar', f);
    const res = await api('POST', '/data/avatar', data); picture = res.avatar; applyAvatar(res.avatar); toast('Avatar enregistré.');
  }));
  const [cur, next, confirm] = ['currentPwd', 'newPwd', 'confirmPwd'].map(id => $('#' + id));
  on(byIcon('visibility'), () => cur.type = cur.type === 'password' ? 'text' : 'password');
  on(byLabel('Mettre à jour'), () => {
    if (!cur.value) return toast('Saisissez le mot de passe actuel.', true);
    if (next.value.length < 8) return toast('8 caractères minimum.', true);
    if (next.value !== confirm.value) return toast('Les mots de passe ne correspondent pas.', true);
    api('PUT', '/data/password', { current: cur.value, password: next.value, password_confirmation: confirm.value })
      .then(() => { cur.value = next.value = confirm.value = ''; toast('Mot de passe modifié.'); });
  });
  const two = $('main input[type="checkbox"]'); two.checked = db.twoFactor;
  two.onchange = () => { db.twoFactor = two.checked; save(); toast(`2FA ${two.checked ? 'activée' : 'désactivée'} (simulation).`); };
  on(byLabel('Déconnecter les autres sessions'), () => modal('Sessions', '<p>Déconnecter tous les autres appareils ?</p>', () => { toast('Autres sessions déconnectées (simulation).'); }, 'Déconnecter'));
  const heading = t => $$('main h2').find(h => norm(h.textContent).includes(t));
  const target = { 'informations personnelles': 'informations', 'roles & permissions': 'roles', 'securite': 'securite' };
  $$('aside a').forEach(a => {
    const n = label(a);
    if (target[n]) on(a, () => heading(target[n]).closest('section').scrollIntoView({ behavior: 'smooth' }));
    if (n === 'notifications') on(a, () => modal('Notifications', `<label><input type="checkbox" id="n1" ${db.notifications.validation ? 'checked' : ''}> Validations en attente</label><br><label><input type="checkbox" id="n2" ${db.notifications.import ? 'checked' : ''}> Importations terminées</label>`,
      m => { db.notifications = { validation: $('#n1', m).checked, import: $('#n2', m).checked }; save(); toast('Préférences enregistrées.'); }, 'Enregistrer'));
  });
}
})();
