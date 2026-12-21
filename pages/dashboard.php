<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireLogin();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard | Klinik Hewan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css?v=pink20261221" rel="stylesheet">
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="brand"><span class="brand-mark">KH</span><div><strong>Klinik Hewan</strong><small><?= htmlspecialchars($user['role']) ?></small></div></div>
  <a class="active" href="dashboard.php">Dashboard</a>
  <a href="pets.php">Pasien Hewan</a>
  <a href="visits.php">Kunjungan & Antrean</a>
  <a href="#" id="logout">Keluar</a>
</aside>
<main class="main-content">
  <header class="topbar"><button class="btn btn-outline-secondary mobile-menu" id="menu">Menu</button><strong>Dashboard</strong><span><?= htmlspecialchars($user['full_name']) ?></span></header>
  <div class="page">
    <div id="alert"></div>
    <div class="row g-3 mb-4">
      <div class="col-md-4"><div class="card"><div class="card-body"><div class="card-title">Kunjungan Hari Ini</div><div class="metric" id="today">-</div></div></div></div>
      <div class="col-md-4"><div class="card"><div class="card-body"><div class="card-title">Antrean Aktif</div><div class="metric" id="active">-</div></div></div></div>
      <div class="col-md-4"><div class="card"><div class="card-body"><div class="card-title">Darurat Menunggu</div><div class="metric text-danger" id="emergency">-</div></div></div></div>
    </div>
    <section class="card">
      <div class="card-body">
        <h2 class="h5 mb-3">Antrean Terdekat</h2>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Hewan</th><th>Pemilik</th><th>Urgensi</th><th>Status</th><th>Kedatangan</th></tr></thead><tbody id="queue"><tr><td colspan="5">Memuat...</td></tr></tbody></table></div>
      </div>
    </section>
  </div>
</main>
<script src="../assets/js/api.js"></script>
<script src="../assets/js/chatbot.js?v=ai-toggle20261221"></script>
<script>
document.getElementById('menu').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));
document.getElementById('logout').addEventListener('click',async(e)=>{e.preventDefault();try{await apiRequest('auth/logout',{method:'POST'});location.href='login.php';}catch(error){showAlert('alert',error.message||'Logout gagal.','danger');}});
async function loadDashboard(){
 try{
  const result=await apiRequest('dashboard');
  const d=result.data;
  document.getElementById('today').textContent=d.today_visits;
  document.getElementById('active').textContent=d.active_visits;
  document.getElementById('emergency').textContent=d.emergency_waiting;
  document.getElementById('queue').innerHTML=d.queue.length?d.queue.map(v=>`<tr><td>${escapeHtml(v.pet_name)}</td><td>${escapeHtml(v.owner_name)}<br><small>${escapeHtml(v.phone)}</small></td><td><span class="urgency-badge urgency-${escapeHtml(v.urgency)}">${escapeHtml(v.urgency)}</span></td><td><span class="status-badge">${escapeHtml(v.status)}</span></td><td>${escapeHtml(v.arrived_at)}</td></tr>`).join(''):'<tr><td colspan="5">Tidak ada antrean aktif.</td></tr>';
 }catch(error){showAlert('alert',error.message||'Data dashboard gagal dimuat.','danger');if(error.status===401)location.href='login.php';}
}
loadDashboard();
</script>
</body>
</html>
