import './bootstrap';
document.addEventListener('DOMContentLoaded', () => {
  const toggle=document.querySelector('[data-menu-toggle]'); const menu=document.querySelector('[data-menu]');
  toggle?.addEventListener('click',()=>menu?.classList.toggle('open'));
  document.querySelectorAll('[data-add-row]').forEach(button=>button.addEventListener('click',()=>{
    const type=button.dataset.addRow; const list=document.querySelector(`[data-list="${type}"]`); if(!list || list.children.length>= (type==='ingredients'?30:25)) return;
    const row=document.createElement('div'); row.className='dynamic-row';
    if(type==='ingredients'){const input=document.createElement('input');input.name='ingredients[]';input.required=true;input.maxLength=180;input.placeholder='Tambahkan bahan...';row.append(input);} else {const area=document.createElement('textarea');area.name='instructions[]';area.rows=2;area.required=true;area.maxLength=1000;area.placeholder='Tuliskan langkah berikutnya...';row.append(area);}
    const remove=document.createElement('button');remove.type='button';remove.className='remove-row';remove.setAttribute('aria-label','Hapus baris');remove.textContent='×';remove.addEventListener('click',()=>row.remove());row.append(remove);list.append(row);
  }));
  document.querySelectorAll('.remove-row').forEach(button=>button.addEventListener('click',()=>{const list=button.closest('[data-list]');if(list && list.children.length>1)button.closest('.dynamic-row')?.remove();}));
});
