(()=>{
const cards=[...document.querySelectorAll('.blog-card')],status=document.querySelector('.blog-filter-status');
document.querySelectorAll('[data-filter]').forEach(button=>button.addEventListener('click',()=>{
document.querySelectorAll('[data-filter]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
cards.forEach(card=>card.hidden=button.dataset.filter!=='Tutti'&&card.dataset.category!==button.dataset.filter);
if(status)status.textContent=`${cards.filter(c=>!c.hidden).length} articoli visualizzati`;
}));
})();
