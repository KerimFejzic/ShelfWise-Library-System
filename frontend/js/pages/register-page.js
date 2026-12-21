const RegisterPage={init(){document.querySelector('#register-form').onsubmit=async event=>{
 event.preventDefault();const values=Utils.formData(event.currentTarget);
 if(values.password!==values.confirm_password){Utils.notify('Passwords do not match.',true);return;}
 delete values.confirm_password;
 const response=await Utils.send(()=>RestClient.post('auth/register',values));
 if(response!==null){Utils.notify('Registration successful. Please log in.');location.hash='#login';}
};}};
