const ENTITY_CONFIG={"books": {"endpoint": "books", "fields": [{"name": "title", "label": "Title", "kind": "text"}, {"name": "author", "label": "Author", "kind": "text"}, {"name": "isbn", "label": "ISBN", "kind": "text"}, {"name": "category_id", "label": "Category", "kind": "categories"}, {"name": "total_copies", "label": "Total copies", "kind": "number"}, {"name": "available_copies", "label": "Available copies", "kind": "number"}]}, "categories": {"endpoint": "categories", "fields": [{"name": "name", "label": "Name", "kind": "text"}, {"name": "description", "label": "Description", "kind": "text"}]}, "members": {"endpoint": "users", "fields": [{"name": "full_name", "label": "Full name", "kind": "text"}, {"name": "email", "label": "Email", "kind": "email"}, {"name": "password", "label": "Password (on edit, leave blank)", "kind": "password"}, {"name": "role", "label": "Role", "kind": "role"}]}, "loans": {"endpoint": "loans", "fields": [{"name": "user_id", "label": "Member", "kind": "users"}, {"name": "book_id", "label": "Book", "kind": "books"}, {"name": "borrowed_at", "label": "Borrowed on", "kind": "date"}, {"name": "due_at", "label": "Due date", "kind": "date"}, {"name": "returned_at", "label": "Returned on (optional)", "kind": "date"}, {"name": "status", "label": "Status", "kind": "loan-status"}]}, "reservations": {"endpoint": "reservations", "fields": [{"name": "user_id", "label": "Member", "kind": "users"}, {"name": "book_id", "label": "Book", "kind": "books"}, {"name": "reserved_at", "label": "Reserved on", "kind": "date"}, {"name": "status", "label": "Status", "kind": "reservation-status"}]}, "fines": {"endpoint": "fines", "fields": [{"name": "loan_id", "label": "Loan", "kind": "loans"}, {"name": "amount", "label": "Amount (KM)", "kind": "number"}, {"name": "status", "label": "Status", "kind": "fine-status"}]}};
const EntityPage={
 kind:'',rows:[],lookups:{},
 async init(kind){
  EntityPage.kind=kind;EntityPage.rows=[];EntityPage.lookups={};
  const config=ENTITY_CONFIG[kind];
  const user=Auth.getUser();if(!user)return;
  const canManage=Auth.isAdmin()||(kind==='reservations');
  document.querySelector('#new-item').hidden=!canManage;
  document.querySelector('#new-item').onclick=()=>EntityPage.openForm();
  document.querySelector('#cancel-item').onclick=()=>document.querySelector('#editor-panel').hidden=true;
  document.querySelector('#entity-form').onsubmit=event=>{event.preventDefault();EntityPage.save(event.currentTarget);};
  document.querySelector('#entity-search').oninput=()=>EntityPage.render();
  await EntityPage.load();
 },
 async load(){
  const config=ENTITY_CONFIG[EntityPage.kind];
  const rows=await Utils.send(()=>RestClient.get(config.endpoint));
  if(rows===null)return;
  EntityPage.rows=rows;EntityPage.render();
 },
 render(){
  const config=ENTITY_CONFIG[EntityPage.kind];const admin=Auth.isAdmin();
  const fields=config.fields.filter(f=>f.kind!=='password');
  document.querySelector('#entity-head').innerHTML='<tr>'+fields.map(f=>'<th>'+Utils.escape(f.label)+'</th>').join('')+'<th>Actions</th></tr>';
  const term=document.querySelector('#entity-search').value.toLowerCase();
  const filtered=EntityPage.rows.filter(row=>JSON.stringify(row).toLowerCase().includes(term));
  document.querySelector('#entity-rows').innerHTML=filtered.length?filtered.map(row=>{
   let actions='';
   if(admin){actions='<button class="btn outline" data-edit="'+row.id+'">Edit</button> <button class="btn outline" data-delete="'+row.id+'">Delete</button>';}
   else if(EntityPage.kind==='reservations'&&row.status==='pending')actions='<button class="btn outline" data-cancel="'+row.id+'">Cancel</button>';
   return '<tr>'+fields.map(f=>'<td>'+Utils.escape(row[f.name])+'</td>').join('')+'<td>'+actions+'</td></tr>';
  }).join(''):'<tr><td colspan="'+(fields.length+1)+'">No records found.</td></tr>';
  const table=document.querySelector('#entity-rows');
  table.onclick=event=>{
   const btn=event.target.closest('button');if(!btn)return;
   if(btn.dataset.edit)EntityPage.openForm(Number(btn.dataset.edit));
   if(btn.dataset.delete)EntityPage.remove(Number(btn.dataset.delete));
   if(btn.dataset.cancel)EntityPage.cancel(Number(btn.dataset.cancel));
  };
 },
 async loadOptions(kind){
  if(EntityPage.lookups[kind])return EntityPage.lookups[kind];
  const data=await RestClient.get(kind);
  EntityPage.lookups[kind]=data;return data;
 },
 async openForm(id=null){
  const kind=EntityPage.kind, admin=Auth.isAdmin();if(!admin&&kind!=='reservations')return;
  const row=id?EntityPage.rows.find(item=>Number(item.id)===id):{};
  const form=document.querySelector('#entity-form');form.reset();form.elements.id.value=id||'';
  if(kind==='members')form.elements.password.required=!id;
  document.querySelector('#editor-heading').textContent=(id?'Edit ':'Add ')+kind;
  const config=ENTITY_CONFIG[kind];
  Utils.block();try{
   for(const f of config.fields){
    const el=form.elements[f.name];if(!el)continue;
    const locked=!admin&&kind==='reservations'&&['user_id','reserved_at','status'].includes(f.name);
    el.closest('label').hidden=locked;
    if(locked&&f.name==='user_id'){el.innerHTML='<option value="'+Auth.getUser().id+'">My account</option>';continue;}
    if(locked&&f.name==='reserved_at'){el.value=new Date().toISOString().slice(0,10);continue;}
    if(f.kind==='role'||f.kind.endsWith('-status')){
     const options={'role':['admin','member'],'loan-status':['borrowed','returned','overdue'],'reservation-status':['pending','fulfilled','cancelled'],'fine-status':['unpaid','paid','waived']}[f.kind];
     el.innerHTML=options.map(o=>'<option value="'+o+'">'+o+'</option>').join('');
    }else if(['users','books','categories','loans'].includes(f.kind)){
     const data=await EntityPage.loadOptions(f.kind);
     el.innerHTML='<option value="">Select…</option>'+data.map(item=>{
      const label=item.title||item.full_name||item.name||('Loan #'+item.id);
      return '<option value="'+item.id+'">'+Utils.escape(label)+'</option>';
     }).join('');
    }
    el.value=row?.[f.name]??'';
   }
   document.querySelector('#editor-panel').hidden=false;
   document.querySelector('#editor-panel').scrollIntoView({behavior:'smooth'});
  }catch(error){Utils.notify(error.message,true);}finally{Utils.unblock();}
 },
 async save(form){
  const config=ENTITY_CONFIG[EntityPage.kind];const id=form.elements.id.value;
  const data=Utils.formData(form);delete data.id;
  if(EntityPage.kind==='members'&&!data.password)delete data.password;
  if(!Auth.isAdmin()&&EntityPage.kind==='reservations'){
   data.user_id=Auth.getUser().id;data.reserved_at=new Date().toISOString().slice(0,10);data.status='pending';
  }
  for(const [key,value]of Object.entries(data))if(value==='')delete data[key];
  const result=await Utils.send(()=>id?RestClient.put(config.endpoint+'/'+id,data):RestClient.post(config.endpoint,data));
  if(result!==null){document.querySelector('#editor-panel').hidden=true;Utils.notify('Saved successfully.');await EntityPage.load();}
 },
 async remove(id){if(!confirm('Delete this record?'))return;
  const result=await Utils.send(()=>RestClient.delete(ENTITY_CONFIG[EntityPage.kind].endpoint+'/'+id));
  if(result!==null){Utils.notify('Deleted successfully.');await EntityPage.load();}
 },
 async cancel(id){if(!confirm('Cancel this reservation?'))return;
  const result=await Utils.send(()=>RestClient.put('reservations/'+id,{status:'cancelled'}));
  if(result!==null){Utils.notify('Reservation cancelled.');await EntityPage.load();}
 }
};
