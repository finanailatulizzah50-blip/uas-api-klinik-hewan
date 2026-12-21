(() => {
  if (document.getElementById('chat-panel')) return;

  const launcher = document.createElement('button');
  launcher.id = 'chat-launcher';
  launcher.className = 'chat-launcher';
  launcher.type = 'button';
  launcher.setAttribute('aria-label', 'Buka chatbot AI');
  launcher.title = 'Chatbot AI';
  launcher.textContent = 'AI';

  const panel = document.createElement('section');
  panel.id = 'chat-panel';
  panel.className = 'chat-panel';
  panel.setAttribute('aria-label', 'Chatbot OmniRoute');
  panel.innerHTML = `
    <div class="chat-header">
      <div><strong>Asisten Klinik AI</strong><small>OmniRoute · hasil perlu ditinjau</small></div>
      <div class="chat-header-actions">
        <button class="ai-toggle" id="ai-toggle" type="button" role="switch" aria-checked="true"><span class="ai-toggle-label">AI Aktif</span></button>
        <button class="chat-close" id="chat-close" type="button" aria-label="Tutup">&times;</button>
      </div>
    </div>
    <div class="chat-messages" id="chat-messages" aria-live="polite">
      <div class="chat-message ai">Halo. Saya dapat membantu merangkum keluhan atau menjelaskan alur klinik. Saya tidak memberi diagnosis atau resep.</div>
    </div>
    <form class="chat-form" id="chat-form">
      <input class="form-control" id="chat-input" name="message" maxlength="2000" minlength="3" placeholder="Tulis pertanyaan..." autocomplete="off" required>
      <button class="btn btn-primary" id="chat-send" type="submit">Kirim</button>
    </form>`;

  const globalToggle = document.createElement('button');
  globalToggle.id = 'global-ai-toggle';
  globalToggle.className = 'global-ai-toggle';
  globalToggle.type = 'button';
  globalToggle.setAttribute('role', 'switch');
  globalToggle.setAttribute('aria-checked', 'true');
  globalToggle.textContent = 'AI Aktif';

  document.body.append(launcher, panel, globalToggle);
  const chatMessages = document.getElementById('chat-messages');

  apiRequest('ai/status')
    .then((result) => {
      const status = result.data;
      setAiStatus(status.enabled);
      if (!result.data.api_key_configured || !result.data.model_configured) {
        chatMessages.insertAdjacentHTML(
          'beforeend',
          '<div class="chat-message error">AI belum siap: API key atau model belum dikonfigurasi di server. Gunakan manual untuk proses kunjungan.</div>'
        );
      }
    })
    .catch(() => {});

  function setAiStatus(enabled) {
    const toggle = document.getElementById('ai-toggle');
    toggle.classList.toggle('off', !enabled);
    toggle.setAttribute('aria-checked', enabled ? 'true' : 'false');
    toggle.querySelector('.ai-toggle-label').textContent = enabled ? 'AI Aktif' : 'AI Nonaktif';
    const globalToggle = document.getElementById('global-ai-toggle');
    globalToggle.classList.toggle('off', !enabled);
    globalToggle.setAttribute('aria-checked', enabled ? 'true' : 'false');
    globalToggle.textContent = enabled ? 'Matikan AI' : 'Hidupkan AI';
    document.getElementById('chat-input').disabled = !enabled;
    document.getElementById('chat-send').disabled = !enabled;
  }

  document.getElementById('global-ai-toggle').addEventListener('click', async (event) => {
    const toggle = event.currentTarget;
    const enabled = toggle.getAttribute('aria-checked') !== 'true';
    toggle.disabled = true;
    try {
      const result = await apiRequest('ai/toggle', { method: 'POST', body: { enabled } });
      setAiStatus(result.data.enabled);
    } catch (error) {
      chatMessages.insertAdjacentHTML(
        'beforeend',
        `<div class="chat-message error">${escapeHtml(error.message || 'Status AI gagal diubah.')}</div>`
      );
    } finally {
      toggle.disabled = false;
    }
  });

  document.getElementById('ai-toggle').addEventListener('click', async (event) => {
    const toggle = event.currentTarget;
    const enabled = toggle.getAttribute('aria-checked') !== 'true';
    toggle.disabled = true;
    try {
      const result = await apiRequest('ai/toggle', { method: 'POST', body: { enabled } });
      setAiStatus(result.data.enabled);
      chatMessages.insertAdjacentHTML(
        'beforeend',
        `<div class="chat-message ${enabled ? 'ai' : 'error'}">${escapeHtml(result.message)}</div>`
      );
    } catch (error) {
      chatMessages.insertAdjacentHTML(
        'beforeend',
        `<div class="chat-message error">${escapeHtml(error.message || 'Status AI gagal diubah.')}</div>`
      );
    } finally {
      toggle.disabled = false;
    }
  });

  launcher.addEventListener('click', () => {
    panel.classList.toggle('open');
    if (panel.classList.contains('open')) {
      document.getElementById('chat-input').focus();
    }
  });

  document.getElementById('chat-close').addEventListener('click', () => panel.classList.remove('open'));
  document.getElementById('chat-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    const input = document.getElementById('chat-input');
    const send = document.getElementById('chat-send');
    const messages = document.getElementById('chat-messages');
    const message = input.value.trim();

    if (message.length < 3) return;

    messages.insertAdjacentHTML('beforeend', `<div class="chat-message user">${escapeHtml(message)}</div>`);
    input.value = '';
    send.disabled = true;
    messages.scrollTop = messages.scrollHeight;

    const typing = document.createElement('div');
    typing.className = 'chat-message ai';
    typing.textContent = 'AI sedang menjawab...';
    messages.appendChild(typing);
    messages.scrollTop = messages.scrollHeight;

    try {
      const result = await apiRequest('ai/chat', { method: 'POST', body: { message } });
      typing.remove();
      messages.insertAdjacentHTML('beforeend', `<div class="chat-message ai">${escapeHtml(result.data.answer)}</div>`);
    } catch (error) {
      typing.remove();
      messages.insertAdjacentHTML(
        'beforeend',
        `<div class="chat-message error">${escapeHtml(error.message || 'Chatbot AI gagal menjawab.')}</div>`
      );
    } finally {
      send.disabled = false;
      messages.scrollTop = messages.scrollHeight;
      input.focus();
    }
  });
})();
