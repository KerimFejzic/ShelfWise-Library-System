const DashboardPage={async init(){
 const user=Auth.getUser();document.querySelector('#welcome-name').textContent='Welcome, '+(user?.full_name||'reader')+'.';
 const result=await Utils.send(()=>Promise.all([RestClient.get('books'),Auth.isAdmin()?RestClient.get('users'):Promise.resolve([]),RestClient.get('loans'),RestClient.get('reservations')]));
 if(!result)return;const [books,users,loans,reservations]=result;
 const stats=[['Books',books.length],['Members',users.length||'Admin only'],['Active loans',loans.filter(l=>l.status!=='returned').length],['Reservations',reservations.length]];
 document.querySelector('#dashboard-stats').innerHTML=stats.map(([label,count])=>'<div class="card"><div class="card-label">'+Utils.escape(label)+'</div><div class="card-value">'+Utils.escape(count)+'</div><div class="card-foot">Live database</div></div>').join('');
 const titles=Object.fromEntries(books.map(b=>[b.id,b.title]));
 document.querySelector('#recent-loans').innerHTML=loans.slice(-7).reverse().map(l=>'<tr><td>'+Utils.escape(titles[l.book_id]||('Book #'+l.book_id))+'</td><td>'+Utils.escape(l.user_id)+'</td><td>'+Utils.escape(l.due_at)+'</td><td>'+Utils.escape(l.status)+'</td></tr>').join('')||'<tr><td colspan="4">No loan activity.</td></tr>';
}};
