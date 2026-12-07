// Perilaku UI dasar KenalObat yang tidak bergantung pada sumber data.
// Katalog, detail obat, edukasi, dan detail edukasi dikelola AppController
// (satu renderer, satu sumber state). Tidak ada array data obat di file ini.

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

// Inisialisasi perilaku non-data setelah DOM tersedia.
document.addEventListener('DOMContentLoaded',()=>{
  initSidebarNavigation();
  initSidebarFallback();
});
