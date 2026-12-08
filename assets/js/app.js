(() => {
  const filters = document.querySelector('#filters');
  if (filters) {
    const results = document.querySelector('#results'), count = document.querySelector('#result-count'); let timer, controller;
    const escape = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    async function load() {
      if (controller) controller.abort(); controller = new AbortController();
      try { const response = await fetch('api/search_filter.php?' + new URLSearchParams(new FormData(filters)), {signal: controller.signal}); if (!response.ok) throw new Error('Request failed'); const data = await response.json();
        count.textContent = `${data.resources.length} ${data.resources.length === 1 ? 'resource' : 'resources'}`;
        results.innerHTML = data.resources.length ? data.resources.map(r => `<article class="card"><a class="cover cover-${Number(r.category_id)%5}" href="reader.php?id=${Number(r.id)}">${r.thumbnail_path ? `<img src="${escape(r.thumbnail_path)}" alt="">` : `<span class="cover-glyph">✺</span><span class="cover-title">${escape(r.title)}</span>`}<span class="cover-label">${escape(r.language)}</span></a><div class="card-body"><span class="eyebrow">${escape(r.category)}</span><h3><a href="reader.php?id=${Number(r.id)}">${escape(r.title)}</a></h3><p>${escape(r.author)}</p><div class="card-meta"><span>${escape(r.era)}</span><span>${Number(r.views_count).toLocaleString()} views</span></div></div></article>`).join('') : '<p class="empty">No resources match these filters. Try a different search.</p>';
      } catch (error) { if (error.name !== 'AbortError') { count.textContent = 'Could not load resources.'; results.innerHTML = '<p class="empty">Please refresh the page and try again.</p>'; } }
    }
    filters.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 250); }); filters.addEventListener('change', load); filters.addEventListener('reset', () => setTimeout(load, 0)); filters.addEventListener('submit', event => event.preventDefault()); load();
  }
  const bookmark = document.querySelector('#bookmark-form');
  if (bookmark) bookmark.addEventListener('submit', async event => { event.preventDefault(); const button = bookmark.querySelector('button'), status = document.querySelector('#bookmark-status'); button.disabled = true; try { const response = await fetch(bookmark.action, {method:'POST', body:new FormData(bookmark)}); const data = await response.json(); if (!response.ok) throw new Error(data.error || 'Please try again.'); button.textContent = data.bookmarked ? '♥  Saved to library' : '♡  Save to library'; status.textContent = data.bookmarked ? 'Added to your library.' : 'Removed from your library.'; } catch (error) { status.textContent = error.message; } finally { button.disabled = false; } });
})();
