<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title>Top-up E-Wallet (PRD only) – Laravel</title>

<style>
:root{--bg:#eef1f5;--card:#fff;--ink:#1c2430;--mut:#667085;--line:#d0d5dd;--pri:#1d5fd1;--onpri:#fff;--soft:#e8f0fd;--warn:#fff4e0;--warnb:#d98a00;--ok:#e6f6ec;--okb:#1b8a4b;--bad:#fdeaea;--badb:#c0392b;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#10141b;--card:#1b222d;--ink:#eef1f6;--mut:#9aa4b5;--line:#364152;--pri:#6ea0f5;--onpri:#0b1220;--soft:#1f2c47;--warn:#3a2d12;--warnb:#f0b03a;--ok:#12301f;--okb:#58c985;--bad:#3a1818;--badb:#f08a7e}}
:root[data-theme="dark"]{--bg:#10141b;--card:#1b222d;--ink:#eef1f6;--mut:#9aa4b5;--line:#364152;--pri:#6ea0f5;--onpri:#0b1220;--soft:#1f2c47;--warn:#3a2d12;--warnb:#f0b03a;--ok:#12301f;--okb:#58c985;--bad:#3a1818;--badb:#f08a7e}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.4 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
.wrap{max-width:420px;margin:0 auto;padding:12px}
h1{font-size:16px;margin:4px 0}.note{font-size:12.5px;color:var(--mut);margin:4px 0}
.sim{display:flex;gap:8px;align-items:flex-start;background:var(--card);border:1px solid var(--line);border-radius:10px;padding:8px 10px;font-size:12.5px;margin:8px 0}
.phone{background:var(--card);border:2px solid var(--line);border-radius:22px;min-height:620px;position:relative;overflow:hidden;display:flex;flex-direction:column}
.scr{flex:1;display:flex;flex-direction:column;padding:14px 16px 16px}.scr[hidden]{display:none}
.top{display:flex;align-items:center;gap:8px;margin-bottom:12px}.top b{font-size:17px}
button{font:inherit;cursor:pointer;border:1px solid var(--line);background:var(--card);color:var(--ink);border-radius:10px;padding:11px 12px;min-height:44px}
button.p{background:var(--pri);color:var(--onpri);border-color:var(--pri);font-weight:600}
button:disabled{opacity:.45;cursor:not-allowed}
.back{padding:6px 10px;min-height:36px}
.box{border:1px solid var(--line);border-radius:12px;padding:12px;margin-bottom:10px}
.soft{background:var(--soft);border-color:transparent}
.big{font-size:20px;font-weight:700}
label{font-size:13px;color:var(--mut)}
input[type=text],input[type=tel]{width:100%;font:inherit;padding:11px;border:1px solid var(--line);border-radius:10px;background:transparent;color:var(--ink);margin-top:4px}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0}.chips button{padding:8px 12px;min-height:38px;border-radius:20px;font-size:13px}
.chips button.on{background:var(--soft);border-color:var(--pri);font-weight:600}
.sp{flex:1}.row{display:flex;justify-content:space-between;gap:8px;padding:5px 0;font-size:14px}.row span:first-child{color:var(--mut)}
.nav{display:flex;border-top:1px solid var(--line);margin:0 -16px -16px}.nav button{flex:1;border:0;border-radius:0;font-size:13px}
.menu{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;text-align:center;font-size:12px}.menu button{padding:10px 2px;font-size:12px}
.hint{font-size:12.5px;margin:6px 0}.err{color:var(--badb);font-weight:600}
.sheet{position:absolute;inset:auto 0 0 0;background:var(--card);border-top:2px solid var(--warnb);border-radius:18px 18px 0 0;padding:16px;box-shadow:0 -8px 24px rgba(0,0,0,.25);z-index:5}
.sheet[hidden]{display:none}.dim{position:absolute;inset:0;background:rgba(0,0,0,.4);z-index:4}.dim[hidden]{display:none}
.st{display:flex;gap:10px;align-items:center;border:2px solid;border-radius:12px;padding:12px;margin-bottom:10px;font-weight:700}
.st.ok{background:var(--ok);border-color:var(--okb)}.st.w{background:var(--warn);border-color:var(--warnb)}
.dots{display:flex;gap:12px;justify-content:center;margin:18px 0}.dots i{width:14px;height:14px;border-radius:50%;border:2px solid var(--pri)}.dots i.f{background:var(--pri)}
.pad{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.pad button{font-size:20px;min-height:52px}
.toast{position:absolute;left:16px;right:16px;bottom:70px;background:#222;color:#fff;border-radius:10px;padding:10px 12px;font-size:13px;z-index:9}.toast[hidden]{display:none}
.spin{width:36px;height:36px;border:4px solid var(--line);border-top-color:var(--pri);border-radius:50%;animation:r 1s linear infinite;margin:auto}@keyframes r{to{transform:rotate(360deg)}}
@media (prefers-reduced-motion:reduce){.spin{animation:none}}
.tag{font-size:11px;color:var(--mut);text-align:center;margin-top:8px}
</style>

</head>
<body>
<div class="wrap">
<h1>Prototipe Top-up E-Wallet (data simulasi)</h1>
<p class="note">Alur utama: Beranda → Pilih tujuan → Input nominal → Peringatan → Konfirmasi → PIN → Gagal → Coba lagi → Berhasil.</p>
<label class="sim"><input type="checkbox" id="sim" checked><span>Simulasikan top-up gagal setelah PIN (satu kali). Berlaku bila nominal di atas Rp<?php echo e(number_format($batasSimulasi, 0, ',', '.')); ?>, misalnya lewat tombol “Gunakan maksimal”. Untuk melihat peringatan sebelum PIN, ketik 1215000.</span></label>
<div class="phone" id="ph">

<section class="scr" id="s1">
<div class="top"><b>Beranda</b><span class="sp"></span><button class="back" data-t="Pengaturan ada di ikon profil (di luar alur prototipe)">Profil</button></div>
<div class="box soft"><label>Total Saldo Rekening</label><div class="big" id="hTot"></div></div>
<label>Layanan</label>
<div class="menu box"><button class="p" data-go="s2">Top-up E-Wallet</button><button data-t="Di luar alur prototipe">Transfer</button><button data-t="Di luar alur prototipe">QRIS</button><button data-t="Di luar alur prototipe">Tagihan</button></div>
<div class="sp"></div>
<div class="nav"><button class="p" style="border-radius:0">Beranda</button><button data-t="Mutasi: di luar alur prototipe">Mutasi</button><button data-t="Bantuan: di luar alur prototipe">Bantuan</button></div>
</section>

<section class="scr" id="s2" hidden>
<div class="top"><button class="back" data-go="s1">←</button><b>Pilih E-Wallet</b></div>
<label>E-wallet tujuan</label>
<div class="chips" id="wal"><?php $__currentLoopData = $eWallets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button><?php echo e($nama); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<label for="num">Nomor e-wallet</label>
<input type="tel" id="num" value="081234567890" inputmode="numeric">
<div class="box" style="margin-top:14px"><label>Tujuan terakhir</label><p class="note" style="margin:6px 0 0">Belum ada tujuan tersimpan. Setelah top-up pertama, tujuan akan muncul di sini.</p></div>
<div class="sp"></div>
<button class="p" id="b2" disabled>Lanjut</button>
<p class="tag">Pilih e-wallet untuk mengaktifkan tombol Lanjut</p>
</section>

<section class="scr" id="s3" hidden>
<div class="top"><button class="back" data-go="s2">←</button><b id="t3">Top-up</b></div>
<div class="box"><div class="row"><span>Total Saldo</span><b id="tot"></b></div>
<div class="box soft" style="margin:8px 0 0"><label>Saldo yang bisa digunakan</label><div class="big" id="use"></div></div>
<p class="hint" style="color:var(--mut)"><b>Total Saldo</b> adalah seluruh uang di rekening. Rp<?php echo e(number_format($rekening->saldo_minimal, 0, ',', '.')); ?> harus tersisa (saldo minimal) dan ada biaya admin Rp<?php echo e(number_format($rekening->biaya_admin, 0, ',', '.')); ?>, jadi yang bisa dipakai lebih kecil. <a href="#" data-t="Pusat Bantuan: aturan lengkap (di luar alur prototipe)" style="color:var(--pri)">Baca aturan lengkap</a></p></div>
<label for="amt">Nominal top-up</label>
<input type="text" id="amt" inputmode="numeric" placeholder="Rp0">
<div class="hint" id="hint"></div>
<button id="mx">Gunakan maksimal</button>
<div class="chips" id="rec"></div>
<div class="sp"></div>
<button class="p" id="b3" disabled>Lanjut</button>
<div class="dim" id="dim" hidden></div>
<div class="sheet" id="warn" hidden role="alertdialog" aria-labelledby="wt">
<div class="st w"><span aria-hidden="true">⚠</span><span id="wt">Nominal melebihi batas</span></div>
<p id="wm" style="margin:0 0 12px"></p>
<button class="p" id="wmax" style="width:100%;margin-bottom:8px"></button>
<button id="wedit" style="width:100%">Ubah nominal</button>
</div>
</section>

<section class="scr" id="s4" hidden>
<div class="top"><button class="back" data-go="s3">←</button><b>Konfirmasi</b></div>
<div class="box">
<div class="row"><span>Tujuan</span><b id="cW"></b></div><div class="row"><span>Nomor</span><b id="cN"></b></div>
<div class="row"><span>Nominal</span><b id="cA"></b></div><div class="row"><span>Biaya admin</span><b>Rp<?php echo e(number_format($rekening->biaya_admin, 0, ',', '.')); ?></b></div>
<div class="row"><span>Total dipotong</span><b id="cT"></b></div><div class="row"><span>Perkiraan sisa saldo</span><b id="cS"></b></div></div>
<div class="sp"></div>
<button class="p" data-go="s5">Konfirmasi &amp; Masukkan PIN</button>
</section>

<section class="scr" id="s5" hidden>
<div class="top"><button class="back" data-go="s4">←</button><b>Masukkan PIN</b></div>
<p class="note" style="text-align:center">Purwarupa: PIN 6 angka apa saja.</p>
<div class="dots" id="dots" aria-label="PIN"></div><div class="sp"></div>
<div class="pad" id="pad"></div>
</section>

<section class="scr" id="s6" hidden>
<div class="top"><b>Top-up Gagal</b></div>
<div class="st ok" role="status"><span aria-hidden="true">✓</span><span>Status dana: uang Anda tidak terpotong</span></div>
<div class="box"><label>Penyebab</label><p id="fWhy" style="margin:4px 0 0">Saldo Anda berubah saat transaksi diproses (ada biaya otomatis Rp64.000), sehingga nominal yang diminta melebihi batas.</p></div>
<div class="box soft"><label>Nominal maksimal yang diperbolehkan</label><div class="big" id="fMax"></div></div>
<p class="hint" style="color:var(--mut)"><b>Langkah berikutnya:</b> coba lagi dengan nominal maksimal. Jika saldo sempat terpotong, dana kembali otomatis paling lama 1×24 jam (contoh; mengikuti kebijakan bank).</p>
<div class="sp"></div>
<button class="p" id="retry" style="margin-bottom:8px"></button>
<div style="display:flex;gap:8px"><button style="flex:1" data-t="Cek Mutasi: membuka menu Mutasi (di luar alur prototipe)">Cek Mutasi</button><button style="flex:1" data-t="Hubungi CS: membuka Layanan Pelanggan (di luar alur prototipe)">Hubungi CS</button></div>
</section>

<section class="scr" id="s7" hidden>
<div class="top"><b>Top-up Berhasil</b></div>
<div class="st ok" role="status"><span aria-hidden="true">✓</span><span>Top-up berhasil</span></div>
<div class="box"><div class="row"><span>Tujuan</span><b id="rW"></b></div><div class="row"><span>Nominal</span><b id="rA"></b></div><div class="row"><span>Sisa saldo</span><b id="rS"></b></div><div class="row"><span>No. referensi</span><b id="rRef">-</b></div></div>
<div class="sp"></div>
<button style="margin-bottom:8px" data-t="Bukti disimpan (simulasi)">Simpan bukti</button>
<button class="p" id="done">Selesai</button>
</section>

<section class="scr" id="s0" hidden><div class="sp"></div><div class="spin" role="status" aria-label="Memproses"></div><p class="note" style="text-align:center;margin-top:14px">Memproses top-up…</p><div class="sp"></div></section>
<div class="toast" id="toast" hidden></div>
</div>
<p class="tag">Data dan angka hanya ilustrasi; aturan saldo sebenarnya ditetapkan bank.</p>
</div>
<script>
window.APP = <?php echo json_encode(['total' => $rekening->total_saldo, 'maks' => $saldoBisaDigunakan, 'admin' => $rekening->biaya_admin, 'urlTopup' => route('topup.store')]); ?>;
</script>

<script>
var TOT=APP.total,MX=APP.maks,ADM=APP.admin,S={w:null,a:0,tot:TOT,mx:MX,pin:""},$=function(i){return document.getElementById(i)};
function rp(n){return "Rp"+n.toLocaleString("id-ID")}
function go(id){document.querySelectorAll(".scr").forEach(function(e){e.hidden=e.id!==id});if(id==="s1")$("hTot").textContent=rp(S.tot);
 if(id==="s3"){$("t3").textContent="Top-up "+S.w;$("tot").textContent=rp(S.tot);$("use").textContent=rp(S.mx);
  var r=[50000,100000,500000,1000000].filter(function(v){return v<=S.mx});$("rec").innerHTML=r.map(function(v){return '<button data-v="'+v+'">'+rp(v)+'</button>'}).join("");chk()}
 if(id==="s4"){$("cW").textContent=S.w;$("cN").textContent=$("num").value;$("cA").textContent=rp(S.a);$("cT").textContent=rp(S.a+ADM);$("cS").textContent=rp(S.tot-S.a-ADM)}
 if(id==="s5"){S.pin="";dots()}
 if(id==="s6"){$("fMax").textContent=rp(S.mx);$("retry").textContent="Coba lagi dengan nominal maksimal ("+rp(S.mx)+")"}
 if(id==="s7"){$("rW").textContent=S.w;$("rA").textContent=rp(S.a);$("rS").textContent=rp(S.tot-S.a-ADM);$("rRef").textContent=S.ref||"-"}}
function toast(m){var t=$("toast");t.textContent=m;t.hidden=false;clearTimeout(toast.h);toast.h=setTimeout(function(){t.hidden=true},2200)}
function setAmt(v){S.a=v;$("amt").value=v?v.toLocaleString("id-ID"):"";chk()}
function chk(){var v=S.a,h=$("hint");$("b3").disabled=!v;
 if(v>S.mx){h.innerHTML='<span class="err">Melebihi saldo yang bisa digunakan. Maksimal '+rp(S.mx)+'.</span>'}else if(v){h.textContent="Nominal dapat diproses."}else{h.textContent="Isi nominal atau pilih di bawah."}
 document.querySelectorAll("#rec button").forEach(function(b){b.className=+b.dataset.v===v?"on":""})}
function dots(){$("dots").innerHTML=[0,1,2,3,4,5].map(function(i){return '<i class="'+(i<S.pin.length?"f":"")+'"></i>'}).join("")}
function proc(){go("s0");var t0=Date.now();
 fetch(APP.urlTopup,{method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},
  body:JSON.stringify({tujuan:S.w,nomor_tujuan:$("num").value.replace(/\D/g,""),nominal:S.a,pin:S.pin,simulasi_gagal:$("sim").checked})})
 .then(function(r){return r.json().then(function(j){if(!r.ok)throw new Error(j.message||"Gagal memproses");return j})})
 .then(function(j){setTimeout(function(){
   if(j.status==="gagal"){$("sim").checked=false;S.tot=j.total_saldo;S.mx=j.saldo_bisa_digunakan;if(j.penyebab)$("fWhy").textContent=j.penyebab;go("s6")}
   else{S.ref=j.no_referensi;go("s7")}},Math.max(0,1300-(Date.now()-t0)))})
 .catch(function(e){go("s4");toast("Top-up tidak terkirim: "+e.message)})}
function wal(){var b=document.querySelector("#wal .on");$("b2").disabled=!(b&&$("num").value.replace(/\D/g,"").length>=8)}
document.addEventListener("click",function(e){var b=e.target.closest("[data-go],[data-t],[data-v],#wal button");if(!b)return;if(b.tagName==="A")e.preventDefault();
 if(b.dataset.t)return toast(b.dataset.t);
 if(b.dataset.v)return setAmt(+b.dataset.v);
 if(b.parentNode.id==="wal"){document.querySelectorAll("#wal button").forEach(function(x){x.className=""});b.className="on";S.w=b.textContent;return wal()}
 go(b.dataset.go)});
$("num").addEventListener("input",wal);
$("amt").addEventListener("input",function(){setAmt(parseInt(this.value.replace(/\D/g,""),10)||0)});
$("mx").onclick=function(){setAmt(S.mx)};
$("b2").onclick=function(){go("s3")};
$("b3").onclick=function(){if(S.a>S.mx){$("wm").innerHTML="Anda mengisi <b>"+rp(S.a)+"</b>, sedangkan saldo yang bisa digunakan <b>"+rp(S.mx)+"</b>. Layar PIN belum dibuka.";$("wmax").textContent="Gunakan nominal maksimal ("+rp(S.mx)+")";$("warn").hidden=false;$("dim").hidden=false}else go("s4")};
function cw(){$("warn").hidden=true;$("dim").hidden=true}
$("wedit").onclick=function(){cw();$("amt").focus()};$("dim").onclick=cw;
$("wmax").onclick=function(){cw();setAmt(S.mx)};
$("pad").innerHTML=["1","2","3","4","5","6","7","8","9","","0","⌫"].map(function(k){return k?'<button data-k="'+k+'">'+k+'</button>':"<span></span>"}).join("");
$("pad").onclick=function(e){var k=e.target.dataset.k;if(!k)return;if(k==="⌫")S.pin=S.pin.slice(0,-1);else if(S.pin.length<6)S.pin+=k;dots();if(S.pin.length===6)setTimeout(proc,200)};
$("retry").onclick=function(){S.a=S.mx;go("s4")};
$("done").onclick=function(){S.tot=TOT;S.mx=MX;S.a=0;S.ref=null;$("amt").value="";go("s1")};
go("s1");
</script>

</body>
</html>
<?php /**PATH D:\laragon\www\PRDonly\resources\views/topup.blade.php ENDPATH**/ ?>