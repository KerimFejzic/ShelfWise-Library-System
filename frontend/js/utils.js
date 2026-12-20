const Utils={
 escape(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));},
 formData(form){return Object.fromEntries(new FormData(form).entries());},
 notify(message,isError=false){const box=document.querySelector('#app-alert');box.textContent=message;box.hidden=false;box.classList.toggle('error',isError);box.scrollIntoView({block:'nearest'});},
 clearAlert(){const box=document.querySelector('#app-alert');box.hidden=true;box.textContent='';},
 block(){document.querySelector('#app').classList.add('loading');},
 unblock(){document.querySelector('#app').classList.remove('loading');},
 async send(task,success){Utils.block();try{const result=await task();if(success)success(result);return result;}catch(error){Utils.notify(error.message,true);return null;}finally{Utils.unblock();}}
};
