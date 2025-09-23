<?php /* index.php - catálogo (fix JS) */ ?>
<!doctype html>
<html lang="pt-BR">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Biblioteca Digital</title>
<style>
  :root { --pad:16px; }
  body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;background:#0f1115;color:#e8e8e8;margin:0}
  header{display:flex;justify-content:space-between;align-items:center;padding:20px var(--pad);max-width:1100px;margin:0 auto}
  header h1{margin:0;font-size:22px}
  .wrap{max-width:1100px;margin:0 auto;padding:0 var(--pad) 40px}
  #catalog{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px}
  .card{background:#171a21;border:1px solid #222;border-radius:12px;padding:12px;display:grid;gap:8px}
  .card h3{margin:0 0 2px;font-size:16px}
  .meta{opacity:.75;font-size:13px}
  .actions{display:flex;gap:8px;flex-wrap:wrap}
  button,a.btn{cursor:pointer;border:1px solid #2a2f3a;background:#222735;color:#e8e8e8;border-radius:8px;padding:8px 10px;text-decoration:none}
  button:hover,a.btn:hover{background:#2a3040}
  .empty{opacity:.7;padding:20px}
</style>
<body>
  <header>
    <h1>📚 Biblioteca</h1>
    <nav><a class="btn" href="admin/login.php">Admin</a></nav>
  </header>

  <div class="wrap">
    <div id="catalog" aria-live="polite"><p class="empty">Carregando catálogo…</p></div>
  </div>

<script>
(async function loadCatalog(){
  const cat = document.getElementById('catalog');
  const url = '/biblioteca/admin/catalog.json.php?ts=' + Date.now(); // absoluto + no-cache
  try {
    const resp = await fetch(url, { cache:'no-store' });
    if (!resp.ok) {
      cat.innerHTML = `<p class="empty">Erro ${resp.status} ao buscar catálogo.</p>`;
      console.error('HTTP status', resp.status);
      return;
    }

    const raw = await resp.text();
    let items;
    try { items = JSON.parse(raw); }
    catch(e){
      cat.innerHTML = '<p class="empty">Resposta não é JSON válido (veja Console).</p>';
      console.error('JSON inválido:', raw);
      return;
    }

    if (!Array.isArray(items)) items = [items];
    if (items.length === 0){
      cat.innerHTML = '<p class="empty">Nenhum livro cadastrado ainda.</p>';
      return;
    }

    cat.innerHTML = items.map(x=>{
      const title  = (x.title  || '').toString().replace(/</g,'&lt;');
      const author = (x.author || '').toString().replace(/</g,'&lt;');
      const file   = (x.file   || '').toString().replace(/\\/g,'/'); // normaliza

      const botaoDownload = file
        ? '<a class="btn" href="'+file+'" download>Baixar</a>'
        : '<span class="meta">Sem arquivo</span>';

      return `
        <article class="card">
          <div>
            <h3>${title || '(sem título)'}</h3>
            <div class="meta">${author || ''}</div>
          </div>
          <div class="actions">
            ${botaoDownload}
            <button onclick="sendByBot(${x.id||0})">Enviar no Telegram</button>
          </div>
        </article>`;
    }).join('');
  } catch(err){
    cat.innerHTML = '<p class="empty">Falha de rede ao carregar catálogo.</p>';
    console.error(err);
  }
})();

async function sendByBot(id){
  const chatId = prompt('Digite seu chat_id do Telegram (apenas teste):');
  if (!chatId) return;
  const form = new FormData();
  form.append('catalog_id', id);
  form.append('chat_id', chatId);
  try {
    const r = await fetch('/biblioteca/api/send_telegram.php', { method:'POST', body: form });
    const j = await r.json().catch(()=> ({}));
    alert(j.ok ? 'Enviado no Telegram!' : ('Erro: ' + (j.error || 'falha')));
  } catch(e){ alert('Erro de rede.'); }
}
</script>
</body>
</html>
