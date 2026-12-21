<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireLogin();
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kunjungan & Antrean | Klinik Hewan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css?v=pink20261221" rel="stylesheet"></head>
<body>
<aside class="sidebar" id="sidebar"><div class="brand"><span class="brand-mark">KH</span><div><strong>Klinik Hewan</strong><small><?= htmlspecialchars($user['role']) ?></small></div></div><a href="dashboard.php">Dashboard</a><a href="pets.php">Pasien Hewan</a><a class="active" href="visits.php">Kunjungan & Antrean</a><a href="#" id="logout">Keluar</a></aside>
<main class="main-content"><header class="topbar"><button class="btn btn-outline-secondary mobile-menu" id="menu">Menu</button><strong>Kunjungan & Antrean</strong><span><?= htmlspecialchars($user['full_name']) ?></span></header>
<div class="page"><div id="alert"></div>
<div class="card mb-3"><div class="card-body"><div class="d-flex flex-wrap gap-2 mb-3"><input class="form-control" id="search" placeholder="Cari hewan/pemilik/HP" style="max-width:320px"><select class="form-select" id="status-filter" style="max-width:180px"><option value="">Semua status</option><option value="menunggu">Menunggu</option><option value="diperiksa">Diperiksa</option><option value="selesai">Selesai</option><option value="batal">Batal</option></select><button class="btn btn-primary" id="filter-btn">Tampilkan</button><button class="btn btn-outline-primary ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#add-visit">Daftarkan Kunjungan</button></div>
<div class="collapse" id="add-visit"><div class="border-top pt-3"><h2 class="h5">Daftar kunjungan baru</h2><form id="visit-form" class="row g-3">
<div class="col-md-6"><label class="form-label">Hewan</label><select class="form-select" id="pet_id" name="pet_id" required></select></div>
<div class="col-md-6"><label class="form-label">Urgensi final</label><select class="form-select" id="urgency" name="urgency" required><option value="">Pilih urgensi</option><option value="rendah">Rendah</option><option value="sedang">Sedang</option><option value="darurat">Darurat</option></select></div>
<div class="col-12"><label class="form-label">Keluhan pemilik</label><textarea class="form-control" id="complaint" name="complaint" minlength="3" maxlength="5000" rows="4" required></textarea></div>
<div class="col-12"><button class="btn btn-outline-primary" type="button" id="ai-btn">Minta bantuan ringkas & usul urgensi AI</button><button class="btn btn-outline-secondary" type="button" id="manual-btn">Isi urgensi manual</button></div>
<div class="col-md-12"><label class="form-label">Ringkasan untuk ditinjau</label><textarea class="form-control" id="ai_summary" name="ai_summary" maxlength="500" rows="2"></textarea><small class="text-muted">Ringkasan ini dapat diubah pengguna. AI tidak memberi diagnosis atau obat.</small></div>
<input type="hidden" id="ai_suggested_urgency" name="ai_suggested_urgency">
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="ai_reviewed" name="ai_reviewed"><label class="form-check-label" for="ai_reviewed">Saya telah meninjau keluhan dan hasil/keputusan urgensi sebelum menyimpan.</label></div></div>
<div class="col-12"><button class="btn btn-primary" type="submit">Simpan Kunjungan</button></div></form></div></div></div></div>
<section class="card"><div class="card-body"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Hewan/Pemilik</th><th>Keluhan</th><th>Urgensi</th><th>Status</th><th>Kedatangan</th><th>Aksi</th></tr></thead><tbody id="visit-list"><tr><td colspan="6">Memuat...</td></tr></tbody></table></div></div></section></div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="../assets/js/api.js"></script><script src="../assets/js/chatbot.js?v=ai-toggle20261221"></script>
<script>
document.getElementById('menu').addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));
document.getElementById('logout').addEventListener('click',async(e)=>{e.preventDefault();await apiRequest('auth/logout',{method:'POST'});location.href='login.php';});
async function loadPets(){const r=await apiRequest('pets');document.getElementById('pet_id').innerHTML='<option value="">Pilih hewan</option>'+r.data.map(p=>`<option value="${p.id}">${escapeHtml(p.name)} - ${escapeHtml(p.owner_name)} (${escapeHtml(p.phone)})</option>`).join('');}
async function loadVisits(){
 const q=document.getElementById('search').value.trim(),status=document.getElementById('status-filter').value;
 const params=new URLSearchParams();if(q)params.set('q',q);if(status)params.set('status',status);
 try{const r=await apiRequest('visits'+(params.size?'?'+params.toString():''));document.getElementById('visit-list').innerHTML=r.data.length?r.data.map(v=>{const actions=v.status==='batal'||v.status==='selesai'?'—':`<div class="d-flex flex-wrap gap-1"><button class="btn btn-sm btn-outline-secondary" onclick="setStatus(${v.id},'diperiksa')">Diperiksa</button><button class="btn btn-sm btn-outline-success" onclick="setStatus(${v.id},'selesai')">Selesai</button><button class="btn btn-sm btn-outline-danger" onclick="cancelVisit(${v.id})">Batal</button></div>`;return `<tr><td><strong>${escapeHtml(v.pet_name)}</strong><br><small>${escapeHtml(v.owner_name)} · ${escapeHtml(v.phone)}</small></td><td>${escapeHtml(v.complaint)}</td><td><span class="urgency-badge urgency-${escapeHtml(v.urgency)}">${escapeHtml(v.urgency)}</span></td><td><span class="status-badge">${escapeHtml(v.status)}</span></td><td>${escapeHtml(v.arrived_at)}</td><td>${actions}</td></tr>`}).join(''):'<tr><td colspan="6">Tidak ada kunjungan.</td></tr>'; }catch(error){showAlert('alert',error.message||'Data kunjungan gagal dimuat.','danger');}
}
document.getElementById('filter-btn').addEventListener('click',loadVisits);
document.getElementById('ai-btn').addEventListener('click',async()=>{
 const complaint=document.getElementById('complaint').value.trim();
 if(complaint.length<3){showAlert('alert','Keluhan minimal 3 karakter.','danger');return;}
 const btn=document.getElementById('ai-btn');btn.disabled=true;
 try{const r=await apiRequest('ai/analyze',{method:'POST',body:{complaint}});document.getElementById('ai_summary').value=r.data.summary;document.getElementById('ai_suggested_urgency').value=r.data.suggested_urgency;document.getElementById('urgency').value=r.data.suggested_urgency;document.getElementById('ai_reviewed').checked=false;showAlert('alert','Usulan AI diterima sebagai bahan tinjauan. Silakan periksa dan ubah jika perlu.','warning');}catch(error){showAlert('alert',(error.message||'AI gagal.')+' Anda tetap dapat mengisi urgensi secara manual.','warning');}finally{btn.disabled=false;}
});
document.getElementById('manual-btn').addEventListener('click',()=>{document.getElementById('ai_summary').value='';document.getElementById('ai_suggested_urgency').value='';document.getElementById('urgency').value='';showAlert('alert','Mode manual aktif. Pilih urgensi final dan tinjau keluhan sebelum menyimpan.','warning');});
document.getElementById('visit-form').addEventListener('submit',async(e)=>{
 e.preventDefault();if(!document.getElementById('ai_reviewed').checked){showAlert('alert','Centang peninjauan pengguna sebelum menyimpan.','danger');return;}
 const form=e.currentTarget;const f=new FormData(form);const body={pet_id:Number(f.get('pet_id')),complaint:f.get('complaint'),urgency:f.get('urgency'),ai_summary:f.get('ai_summary'),ai_suggested_urgency:f.get('ai_suggested_urgency'),ai_reviewed:document.getElementById('ai_reviewed').checked};
 try{const r=await apiRequest('visits',{method:'POST',body});showAlert('alert',r.message,'success');form.reset();document.getElementById('ai_reviewed').checked=false;await loadVisits();}catch(error){showAlert('alert',error.message||'Kunjungan gagal disimpan.','danger');}
});
async function setStatus(id,status){try{const r=await apiRequest('visits/'+id+'/status',{method:'PATCH',body:{status}});showAlert('alert',r.message,'success');loadVisits();}catch(error){showAlert('alert',error.message||'Status gagal diperbarui.','danger');}}
async function cancelVisit(id){const reason=prompt('Masukkan alasan pembatalan (wajib):');if(!reason)return;try{const r=await apiRequest('visits/'+id+'/cancel',{method:'POST',body:{reason}});showAlert('alert',r.message,'success');loadVisits();}catch(error){showAlert('alert',error.message||'Pembatalan gagal.','danger');}}
loadPets();loadVisits();
</script></body></html>
