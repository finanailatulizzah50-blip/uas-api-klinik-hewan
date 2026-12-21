<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireLogin();
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pasien Hewan | Klinik Hewan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css?v=pink20261221" rel="stylesheet"></head>
<body>
<aside class="sidebar" id="sidebar"><div class="brand"><span class="brand-mark">KH</span><div><strong>Klinik Hewan</strong><small><?= htmlspecialchars($user['role']) ?></small></div></div><a href="dashboard.php">Dashboard</a><a class="active" href="pets.php">Pasien Hewan</a><a href="visits.php">Kunjungan & Antrean</a><a href="#" id="logout">Keluar</a></aside>
<main class="main-content"><header class="topbar"><button class="btn btn-outline-secondary mobile-menu" id="menu">Menu</button><strong>Pasien Hewan</strong><span><?= htmlspecialchars($user['full_name']) ?></span></header>
<div class="page"><div id="alert"></div>
<div class="card mb-3"><div class="card-body"><div class="search-row mb-3"><input class="form-control" id="search" placeholder="Cari nama hewan, pemilik, atau nomor HP"><button class="btn btn-primary" id="search-btn">Cari</button><button class="btn btn-outline-primary ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#add-pet">Tambah Pasien</button></div>
<div class="collapse" id="add-pet"><div class="border-top pt-3"><h2 class="h5">Tambah hewan dan pemilik</h2><form id="pet-form" class="row g-3">
<div class="col-md-6"><label class="form-label">Nama pemilik</label><input class="form-control" name="owner_name" required minlength="2" maxlength="100"></div>
<div class="col-md-6"><label class="form-label">Nomor HP pemilik</label><input class="form-control" name="phone" required maxlength="20"></div>
<div class="col-md-5"><label class="form-label">Nama hewan</label><input class="form-control" name="pet_name" required maxlength="100"></div>
<div class="col-md-5"><label class="form-label">Jenis hewan</label><input class="form-control" name="species" required maxlength="50"></div>
<div class="col-md-2"><label class="form-label">Umur (tahun)</label><input class="form-control" name="age_years" type="number" min="0" max="100" step="0.1"></div>
<div class="col-12"><button class="btn btn-primary" type="submit">Simpan</button></div></form></div></div></div></div>
<section class="card"><div class="card-body"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama Hewan</th><th>Jenis</th><th>Umur</th><th>Pemilik</th><th>Nomor HP</th></tr></thead><tbody id="pet-list"><tr><td colspan="5">Memuat...</td></tr></tbody></table></div></div></section></div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="../assets/js/api.js"></script><script src="../assets/js/chatbot.js?v=ai-toggle20261221"></script>
<script>
document.getElementById('menu').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));
document.getElementById('logout').addEventListener('click',async(e)=>{e.preventDefault();await apiRequest('auth/logout',{method:'POST'});location.href='login.php';});
async function loadPets(){
 const q=document.getElementById('search').value.trim();
 try{const result=await apiRequest('pets'+(q?'?q='+encodeURIComponent(q):''));document.getElementById('pet-list').innerHTML=result.data.length?result.data.map(p=>`<tr><td><strong>${escapeHtml(p.name)}</strong></td><td>${escapeHtml(p.species)}</td><td>${p.age_years==null?'—':escapeHtml(p.age_years)+' tahun'}</td><td>${escapeHtml(p.owner_name)}</td><td>${escapeHtml(p.phone)}</td></tr>`).join(''):'<tr><td colspan="5">Tidak ada data hewan.</td></tr>'; }catch(error){showAlert('alert',error.message||'Data gagal dimuat.','danger');}
}
document.getElementById('search-btn').addEventListener('click',loadPets);
document.getElementById('search').addEventListener('keydown',(e)=>{if(e.key==='Enter'){e.preventDefault();loadPets();}});
document.getElementById('pet-form').addEventListener('submit',async(e)=>{e.preventDefault();const form=e.currentTarget;const f=new FormData(form);const body={owner_name:f.get('owner_name'),phone:f.get('phone'),pet_name:f.get('pet_name'),species:f.get('species'),age_years:f.get('age_years')};try{const r=await apiRequest('pets',{method:'POST',body});showAlert('alert',r.message,'success');form.reset();await loadPets();}catch(error){showAlert('alert',error.message||'Data gagal disimpan.', 'danger');}});
loadPets();
</script></body></html>
