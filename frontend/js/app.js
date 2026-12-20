const PAGES={dashboard:DashboardPage,books:BooksPage,categories:CategoriesPage,members:MembersPage,
 loans:LoansPage,reservations:ReservationsPage,fines:FinesPage,profile:ProfilePage,login:LoginPage,register:RegisterPage};
const APP=document.querySelector('#app');
const ADMIN_VIEWS=['members','fines'];
function currentRoute(){const view=location.hash.slice(1).toLowerCase();return PAGES[view]?view:'dashboard';}
async function renderView(){
 let view=currentRoute();let user=Auth.getUser();
 if(!user&&!['login','register'].includes(view)){location.hash='#login';view='login';}
 if(user&&['login','register'].includes(view)){location.hash='#dashboard';view='dashboard';}
 if(user&&!Auth.isAdmin()&&ADMIN_VIEWS.includes(view)){location.hash='#dashboard';view='dashboard';}
 document.querySelectorAll('[data-view]').forEach(a=>{a.classList.toggle('active',a.dataset.view===view);a.hidden=!!user&&!Auth.isAdmin()&&ADMIN_VIEWS.includes(a.dataset.view);});
 document.querySelector('.sidebar').classList.remove('open');
 document.querySelector('#currentView').textContent=view.charAt(0).toUpperCase()+view.slice(1);
 document.querySelector('#login-link').hidden=!!user;
 document.querySelector('#logout-button').hidden=!user;
 document.querySelector('#session-label').textContent=user?(user.role+' · '+user.full_name):'Guest';
 APP.innerHTML='<p>Loading…</p>';
 try {const response=await fetch('views/'+view+'.html');if(!response.ok)throw new Error('View unavailable');
  APP.innerHTML='<div id="app-alert" role="alert" hidden></div>'+await response.text();
  await PAGES[view].init();
 }catch(error){APP.textContent='Could not load the page: '+error.message;}
}
document.querySelector('#menuButton').onclick=()=>document.querySelector('.sidebar').classList.toggle('open');
document.querySelector('#logout-button').onclick=Auth.logout;
window.addEventListener('hashchange',renderView);
renderView();
