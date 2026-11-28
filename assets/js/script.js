// Data obat: sumber utama kartu daftar dan halaman detail.
const medicines = [
  {name:'Paracetamol', category:'analgesik', label:'Analgesik', image:'/KenalObat/assets/obat/paracetamol.png', active:'Paracetamol 500 mg', description:'Meredakan demam dan nyeri ringan.', info:['Membantu menurunkan demam dan meredakan nyeri ringan hingga sedang.','Gunakan sesuai petunjuk pada kemasan atau anjuran tenaga kesehatan.','Penggunaan berlebihan dapat meningkatkan risiko gangguan hati.','Jangan melebihi dosis dan perhatikan obat lain yang mengandung Paracetamol.']},
  {name:'Amoxicillin', category:'antibiotik', label:'Antibiotik', image:'/KenalObat/assets/obat/amoxcillin.jpg', active:'Amoxicillin', description:'Antibiotik untuk infeksi bakteri tertentu.', info:['Digunakan untuk mengatasi infeksi bakteri tertentu sesuai diagnosis tenaga kesehatan.','Minum sesuai resep dan habiskan sesuai durasi yang ditentukan.','Dapat menyebabkan mual, diare, atau reaksi alergi pada sebagian orang.','Jangan gunakan tanpa resep atau jika memiliki alergi terhadap penisilin.']},
  {name:'Cetirizine', category:'antihistamin', label:'Antihistamin', image:'/KenalObat/assets/obat/cetirezine.jpg', active:'Cetirizine', description:'Membantu meredakan gejala alergi.', info:['Membantu meredakan bersin, hidung berair, gatal, dan mata berair karena alergi.','Gunakan sesuai aturan pada kemasan atau anjuran tenaga kesehatan.','Rasa kantuk, lelah, atau mulut kering dapat terjadi.','Hindari mengemudi jika merasa mengantuk setelah menggunakannya.']},
  {name:'Oralit', category:'rehidrasi', label:'Rehidrasi', image:'/KenalObat/assets/obat/oralit.jpg', active:'Elektrolit oral', description:'Mengganti cairan dan elektrolit tubuh.', info:['Membantu mengganti cairan dan elektrolit yang hilang saat diare atau muntah.','Larutkan sesuai takaran air pada kemasan dan gunakan dalam batas waktu yang dianjurkan.','Rasa mual dapat muncul jika diminum terlalu cepat.','Segera cari bantuan medis jika dehidrasi berat atau kondisi tidak membaik.']},
  {name:'Ibuprofen', category:'analgesik', label:'Analgesik', image:'/KenalObat/assets/obat/ibuprofen.png', active:'Ibuprofen', description:'Meredakan nyeri dan peradangan ringan.', info:['Membantu meredakan nyeri, demam, dan peradangan ringan.','Minum sesuai petunjuk dan sebaiknya setelah makan jika lambung sensitif.','Dapat menyebabkan nyeri lambung, mual, atau pusing.','Hindari penggunaan jika memiliki riwayat alergi NSAID atau gangguan lambung tertentu.']},
  {name:'Azithromycin', category:'antibiotik', label:'Antibiotik', image:'/KenalObat/assets/obat/Azithromycin.png', active:'Azithromycin', description:'Antibiotik untuk infeksi bakteri tertentu.', info:['Digunakan untuk infeksi bakteri tertentu berdasarkan resep tenaga kesehatan.','Gunakan sesuai dosis dan durasi resep; jangan berbagi obat dengan orang lain.','Mual, diare, atau nyeri perut dapat terjadi.','Laporkan reaksi alergi atau keluhan berat kepada tenaga kesehatan.']}
];

// Template kartu obat: membuat visual, kategori, ringkasan, dan link detail.
function medicineCard(item){
  const visual = item.image
    ? `<img src="${item.image}" alt="Kemasan ${item.name}" loading="lazy">`
    : `<div class="medicine-placeholder" role="img" aria-label="Gambar ${item.name} belum tersedia"><i class="bi bi-capsule" aria-hidden="true"></i><span>Gambar belum tersedia</span></div>`;
  return `<article class="medicine-card"><div class="medicine-image">${visual}</div><div class="medicine-body"><span class="medicine-category">${item.label}</span><h2>${item.name}</h2><p>${item.description}</p><a class="card-link" href="/KenalObat/pages/detail-obat.php?medicine=${encodeURIComponent(item.name)}">Lihat detail <i class="bi bi-arrow-right"></i></a></div></article>`;
}

// Katalog obat: membaca query URL, menjalankan pencarian, filter, dan pagination.
function initCatalog(){
  const grid=document.querySelector('#medicineGrid');
  if(!grid)return;
  const search=document.querySelector('#searchMedicine');
  const filter=document.querySelector('#categoryFilter');
  const empty=document.querySelector('#emptyState');
  const pagination=document.querySelector('.pagination-wrap');
  const controls=[...(pagination?.querySelectorAll('.page-control')||[])];
  const previous=controls[0];
  const next=controls.at(-1);
  const pageSize=4;
  let currentPage=1;
  const params=new URLSearchParams(window.location.search);
  if(search)search.value=params.get('q')||'';
  if(filter)filter.value=params.get('category')||'all';
  const render=()=>{
    const query=(search?.value||'').trim().toLowerCase();
    const category=filter?.value||'all';
    const result=medicines.filter(item=>(!query||item.name.toLowerCase().includes(query)||item.label.toLowerCase().includes(query)||item.active.toLowerCase().includes(query))&&(category==='all'||item.category===category));
    const totalPages=Math.max(1,Math.ceil(result.length/pageSize));
    currentPage=Math.min(currentPage,totalPages);
    const start=(currentPage-1)*pageSize;
    grid.innerHTML=result.slice(start,start+pageSize).map(medicineCard).join('');
    empty?.classList.toggle('d-none',result.length>0);
    grid.classList.toggle('d-none',result.length===0);
    controls.slice(1,-1).forEach((button,index)=>{
      const page=index+1;
      button.hidden=page>totalPages;
      button.classList.toggle('active',page===currentPage);
      button.setAttribute('aria-current',page===currentPage?'page':'false');
    });
    if(previous){previous.disabled=currentPage===1||result.length===0;previous.hidden=result.length===0;}
    if(next){next.disabled=currentPage===totalPages||result.length===0;next.hidden=result.length===0;}
    if(pagination)pagination.hidden=result.length===0;
  };
  controls.slice(1,-1).forEach((button,index)=>button.addEventListener('click',()=>{currentPage=index+1;render();}));
  previous?.addEventListener('click',()=>{if(currentPage>1){currentPage--;render();}});
  next?.addEventListener('click',()=>{currentPage++;render();});
  search?.addEventListener('input',()=>{currentPage=1;render();});
  filter?.addEventListener('change',()=>{currentPage=1;render();});
  render();
}

// Detail obat: mengisi halaman berdasarkan parameter medicine pada URL.
function initDetail(){
  const heading=document.querySelector('.detail-summary h1');
  if(!heading)return;
  const requested=new URLSearchParams(window.location.search).get('medicine');
  const item=medicines.find(entry=>entry.name.toLowerCase()===requested?.trim().toLowerCase());
  if(!item){
    document.title='Obat Tidak Ditemukan — KenalObat';
    heading.textContent='Obat tidak ditemukan';
    const summary=document.querySelector('.detail-summary p');
    if(summary)summary.textContent='Nama obat pada URL tidak tersedia di katalog KenalObat.';
    const category=document.querySelector('.category-pill');
    if(category)category.textContent='Tidak tersedia';
    const image=document.querySelector('.product-visual img');
    if(image){image.hidden=true;image.parentElement.classList.add('product-placeholder');image.parentElement.innerHTML='<i class="bi bi-search" aria-hidden="true"></i><span>Obat tidak ditemukan</span>';}
    return;
  }
  document.title=`${item.name} — KenalObat`;
  const category=document.querySelector('.category-pill');
  const image=document.querySelector('.product-visual img');
  const breadcrumb=document.querySelector('.small-breadcrumb span');
  const summary=document.querySelector('.detail-summary p');
  const active=document.querySelector('.active-substance strong');
  heading.textContent=item.name;
  if(category)category.textContent=item.label;
  if(breadcrumb)breadcrumb.textContent=item.name;
  if(summary)summary.textContent=item.description;
  if(active)active.textContent=item.active;
  // Detail cards: menyamakan isi manfaat, aturan, efek samping, dan peringatan dengan obat terpilih.
  const detailInfo=document.querySelectorAll('.info-list article p');
  if(item.info&&detailInfo.length===item.info.length)detailInfo.forEach((paragraph,index)=>paragraph.textContent=item.info[index]);
  if(image){
    if(item.image){image.src=item.image;image.alt=`Kemasan ${item.name}`;image.hidden=false;}
    else{image.parentElement.classList.add('product-placeholder');image.parentElement.innerHTML='<i class="bi bi-capsule" aria-hidden="true"></i><span>Gambar belum tersedia</span>';}
  }
}

// Navigasi sidebar langsung: mencegah Bootstrap/offcanvas menghentikan perpindahan halaman.
function initSidebarNavigation(){
  const drawer=document.querySelector('#siteMenu');
  if(!drawer)return;
  drawer.querySelectorAll('a[href]').forEach(link=>link.addEventListener('click',(event)=>{
    const href=link.getAttribute('href');
    if(!href||href==='#')return;
    event.preventDefault();
    event.stopImmediatePropagation();
    window.location.href=new URL(href,document.baseURI).href;
  },true));
}

// Fallback sidebar: membuka dan menutup sidebar jika Bootstrap CDN gagal dimuat.
function initSidebarFallback(){
  const drawer=document.querySelector('#siteMenu');
  const trigger=document.querySelector('[data-bs-target="#siteMenu"]');
  if(!drawer||!trigger||window.bootstrap)return;
  trigger.addEventListener('click',()=>drawer.classList.toggle('show'));
  drawer.classList.add('fallback-drawer');
}

// Inisialisasi semua perilaku setelah DOM tersedia.
document.addEventListener('DOMContentLoaded',()=>{
  initCatalog();
  initDetail();
  initSidebarNavigation();
  initSidebarFallback();
});
