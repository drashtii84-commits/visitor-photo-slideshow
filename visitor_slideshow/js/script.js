const form=document.getElementById('visitorForm');
const filesInput=document.getElementById('photos');
const preview=document.getElementById('preview');
const message=document.getElementById('formMessage');
const mobile=document.getElementById('mobile');
let previewUrls=[];
filesInput.addEventListener('change',()=>{
  previewUrls.forEach(URL.revokeObjectURL); previewUrls=[]; preview.innerHTML='';
  [...filesInput.files].forEach(file=>{
    const url=URL.createObjectURL(file); previewUrls.push(url);
    const img=document.createElement('img'); img.src=url; img.alt='Selected photo preview'; preview.appendChild(img);
  });
});
let lookupTimer;
mobile.addEventListener('input',()=>{
  clearTimeout(lookupTimer);
  lookupTimer=setTimeout(async()=>{
    const value=mobile.value.replace(/\D/g,'');
    const badge=document.getElementById('returningBadge');
    if(value.length<10){badge.classList.add('hidden');return;}
    try{
      const res=await fetch(`visitor/check_visitor.php?mobile=${encodeURIComponent(value)}`);
      const data=await res.json();
      if(data.exists){badge.textContent=`Welcome back, ${data.name}. Your new photos will be added to your existing visitor profile.`;badge.classList.remove('hidden');}
      else badge.classList.add('hidden');
    }catch(e){badge.classList.add('hidden');}
  },350);
});
form.addEventListener('submit',async e=>{
  e.preventDefault(); message.className=''; message.textContent='';
  if(!filesInput.files.length){message.className='error';message.textContent='Please choose at least one photo.';return;}
  for(const file of filesInput.files){
    if(file.size>5*1024*1024){message.className='error';message.textContent=`${file.name} is larger than 5 MB.`;return;}
  }
  const btn=document.getElementById('submitBtn');btn.disabled=true;btn.textContent='Uploading…';
  try{
    const response=await fetch('visitor/upload.php',{method:'POST',body:new FormData(form)});
    const data=await response.json();
    message.className=data.success?'success':'error';message.textContent=data.message;
    if(data.success){form.reset();preview.innerHTML='';document.getElementById('returningBadge').classList.add('hidden');}
  }catch(err){message.className='error';message.textContent='Could not connect to the server. Please try again.';}
  finally{btn.disabled=false;btn.textContent='Submit photos';}
});
