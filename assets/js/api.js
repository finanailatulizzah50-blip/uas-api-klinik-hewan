const API_BASE = '../api';

async function apiRequest(path, options = {}) {
  const method = options.method || 'GET';
  const config = { method, credentials: 'same-origin', headers: {} };
  if (options.body !== undefined) {
    config.headers['Content-Type'] = 'application/json';
    config.body = JSON.stringify(options.body);
  }
  const response = await fetch(API_BASE + '/' + path, config);
  const payload = await response.json().catch(() => ({
    success: false,
    message: 'Respons server tidak dapat dibaca.'
  }));
  if (!response.ok) throw payload;
  return payload;
}

function showAlert(containerId, message, type = 'success') {
  const container = document.getElementById(containerId);
  if (!container) return;
  container.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">${escapeHtml(message)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
}

function escapeHtml(value) {
  const div = document.createElement('div');
  div.textContent = value == null ? '' : String(value);
  return div.innerHTML;
}
