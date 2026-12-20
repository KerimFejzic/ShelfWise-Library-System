const BooksPage={init(){EntityPage.init('books');
 document.querySelector('#isbn-form').onsubmit=async event=>{
  event.preventDefault();const isbn=event.currentTarget.elements.isbn.value;
  const book=await Utils.send(()=>RestClient.get('openlibrary/'+encodeURIComponent(isbn)));
  if(!book)return;
  document.querySelector('#isbn-result').innerHTML='<div class="api-book"><img alt="Book cover" width="90" src="'+Utils.escape(book.cover_url)+'"><div><h3>'+Utils.escape(book.title)+'</h3><p>Published: '+Utils.escape(book.publish_date)+'</p><p>Publisher: '+Utils.escape((book.publishers||[]).join(', '))+'</p></div></div>';
 };
}};
