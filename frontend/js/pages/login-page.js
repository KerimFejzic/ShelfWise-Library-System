const LoginPage={init(){
 document.querySelector('#login-form').onsubmit=async event=>{
  event.preventDefault();const form=event.currentTarget;
  const response=await Utils.send(()=>RestClient.post('auth/login',Utils.formData(form)));
  if(response?.token){Auth.saveToken(response.token);location.hash='#dashboard';}
 };
}};
