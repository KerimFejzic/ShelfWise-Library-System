const ProfilePage={async init(){
 const user=Auth.getUser();if(!user)return;
 document.querySelector('#profile-details').innerHTML='<p><strong>'+Utils.escape(user.full_name)+'</strong></p><p>'+Utils.escape(user.email)+'</p><p>Role: '+Utils.escape(user.role)+'</p>';
 const loans=await Utils.send(()=>RestClient.get('loans'));
 if(loans)document.querySelector('#profile-loans').innerHTML=loans.filter(l=>Number(l.user_id)===Number(user.id)).map(l=>'<p>Book #'+Utils.escape(l.book_id)+' · Due '+Utils.escape(l.due_at)+' · '+Utils.escape(l.status)+'</p>').join('')||'<p>No loans yet.</p>';
}};
