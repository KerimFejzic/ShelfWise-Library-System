// All AJAX traffic goes through this module. No endpoint-specific Ajax in the HTML.
const RestClient={
 async request(method,path,data){
  let response;
  try{response=await fetch(Constants.API_BASE_URL+path,{
   method,headers:{'Content-Type':'application/json',...(Auth.getToken()?{'Authorization':'Bearer '+Auth.getToken()}:{})},
   ...(data!==undefined?{body:JSON.stringify(data)}:{})
  });}catch(e){throw new Error('Cannot reach the server. Start PHP and MySQL.');}
  const raw=await response.text();let body;
  try{body=raw?JSON.parse(raw):{};}catch(e){throw new Error('Server returned invalid JSON.');}
  if(!response.ok){
   if(response.status===401 && !path.startsWith('auth/login')){Auth.clear();location.hash='#login';}
   throw new Error(body.error||(response.status===403?'You do not have permission to do this.':'Request failed ('+response.status+').'));
  }
  return body;
 },
 get:path=>RestClient.request('GET',path),
 post:(path,body)=>RestClient.request('POST',path,body),
 put:(path,body)=>RestClient.request('PUT',path,body),
 delete:path=>RestClient.request('DELETE',path)
};
