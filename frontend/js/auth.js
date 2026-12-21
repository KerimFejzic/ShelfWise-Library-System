const Auth = {
 getToken: () => localStorage.getItem(Constants.TOKEN_KEY),
 saveToken: token => localStorage.setItem(Constants.TOKEN_KEY,token),
 clear: () => localStorage.removeItem(Constants.TOKEN_KEY),
 getUser: function(){
  const token=Auth.getToken();if(!token)return null;
  try {const part=token.split('.')[1].replace(/-/g,'+').replace(/_/g,'/');
   const payload=JSON.parse(decodeURIComponent(Array.from(atob(part),c=>'%'+c.charCodeAt(0).toString(16).padStart(2,'0')).join('')));
   if(payload.exp*1000<=Date.now()){Auth.clear();return null;}
   return payload.user??null;
  }catch(e){Auth.clear();return null;}
 },
 isAdmin:()=>Auth.getUser()?.role===Constants.ADMIN_ROLE,
 logout:()=>{Auth.clear();location.hash='#login';},
};
