document.addEventListener('DOMContentLoaded',()=>{
 const cfg=window.SKY_CONFIG||{};
 const $=s=>document.querySelector(s);
 const nav=$('#nav'),hamb=$('#hamb');
 hamb?.addEventListener('click',()=>nav.classList.toggle('open'));
 nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>nav.classList.remove('open')));
 $('#year').textContent=new Date().getFullYear();
 $('#address').textContent=cfg.address||'[ISI ALAMAT LENGKAP SKY GARAGE]';
 $('#phone').textContent=cfg.whatsappNumber?('+'+cfg.whatsappNumber):'[ISI NOMOR WHATSAPP RESMI]';
 $('#hours').textContent=cfg.hours||'[ISI JAM OPERASIONAL]';
 $('#map-frame').src='https://www.google.com/maps?q='+encodeURIComponent(cfg.mapsQuery||'SKY Garage, Ende, Nusa Tenggara Timur')+'&output=embed';
 const wa=(message)=>{const n=String(cfg.whatsappNumber||'').replace(/\D/g,'');if(!n){alert('Nomor WhatsApp belum diisi. Buka js/config.js untuk mengaturnya.');return;}window.open('https://wa.me/'+n+'?text='+encodeURIComponent(message),'_blank','noopener');};
 $('#wa-contact').addEventListener('click',e=>{e.preventDefault();wa('Halo Sky Garage, saya ingin bertanya tentang layanan.');});
 (window.SKY_GALLERY||[]).forEach(item=>{const fig=document.createElement('figure'),img=document.createElement('img'),cap=document.createElement('figcaption');img.src=item.src;img.alt=item.title;img.loading='lazy';cap.textContent=item.title;fig.append(img,cap);$('#gallery-grid').append(fig);});
 document.querySelectorAll('.select-service').forEach(btn=>btn.addEventListener('click',()=>{$('#b-service').value=btn.dataset.service;$('#booking').scrollIntoView({behavior:'smooth'});}));
 const date=$('#b-date');const today=()=>{const d=new Date();return [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');};date.min=today();date.max=today();date.value=today();
 $('#booking-form').addEventListener('submit',e=>{e.preventDefault();const data={name:$('#b-name').value.trim(),wa:$('#b-wa').value.trim(),plate:$('#b-plate').value.trim(),car:$('#b-car').value.trim(),service:$('#b-service').value,date:date.value,time:$('#b-time').value,note:$('#b-note').value.trim()};const out=$('#booking-feedback');if(!data.name||!data.wa||!data.plate||!data.car||!data.service||!data.time){out.textContent='Lengkapi semua data wajib terlebih dahulu.';return;}if(data.date!==today()){out.textContent='Booking hanya dapat diajukan untuk hari ini.';return;}let records=[];try{records=JSON.parse(localStorage.getItem('skygarage_demo_bookings')||'[]');}catch(_){}const duplicate=records.some(x=>x.wa.replace(/\D/g,'')===data.wa.replace(/\D/g,'')&&x.date===data.date);if(duplicate){out.textContent='Nomor WhatsApp ini sudah memiliki pengajuan booking hari ini (data prototipe pada browser ini).';return;}data.id='SG-'+Date.now().toString().slice(-6);data.status='Menunggu Konfirmasi';data.createdAt=new Date().toISOString();records.push(data);localStorage.setItem('skygarage_demo_bookings',JSON.stringify(records));out.textContent='Pengajuan tersimpan pada prototipe browser dengan status Menunggu Konfirmasi. Admin perlu memeriksa ketersediaan dan mengonfirmasi jadwal. Ini belum tersimpan ke database server.';e.target.reset();date.value=today();});
});
