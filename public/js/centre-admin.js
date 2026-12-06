(()=>{'use strict';document.querySelectorAll('[data-rich-source]').forEach(source=>{if(!window.Quill)return;const box=document.createElement('div');box.className='centre-editor';source.after(box);const q=new Quill(box,{theme:'snow',modules:{toolbar:[[{header:[2,3,4,false]}],['bold','italic','underline'],[{list:'ordered'},{list:'bullet'}],['blockquote','link'],['clean']]}});q.clipboard.dangerouslyPasteHTML(source.value);source.hidden=true;q.on('text-change',()=>{source.value=q.getSemanticHTML();source.dispatchEvent(new Event('input',{bubbles:true}))});source.form?.addEventListener('submit',()=>{source.value=q.getSemanticHTML()});const label=document.querySelector(`label[for="${source.id}"]`);q.root.setAttribute('role','textbox');q.root.setAttribute('aria-multiline','true');q.root.setAttribute('aria-label',label?.textContent||'Rich text content');const reveal=document.createElement('button');reveal.type='button';reveal.className='button small';reveal.textContent='HTML source';source.after(reveal);reveal.addEventListener('click',()=>{source.hidden=!source.hidden;if(source.hidden)q.clipboard.dangerouslyPasteHTML(source.value)});});const picker=document.querySelector('[data-page-picker]');if(picker){const search=document.querySelector('[data-page-search]'),chips=document.querySelector('[data-assignment-chips]');const refresh=()=>{chips.replaceChildren();picker.querySelectorAll('input[type=checkbox]:checked').forEach(el=>{const b=document.createElement('button');b.type='button';b.textContent=el.dataset.title+' ×';b.addEventListener('click',()=>{el.checked=false;refresh()});chips.append(b)});const query=search.value.toLowerCase();picker.querySelectorAll('.page-option').forEach(row=>row.hidden=!row.textContent.toLowerCase().includes(query));picker.querySelectorAll('[data-page-group]').forEach(group=>group.hidden=![...group.querySelectorAll('.page-option')].some(row=>!row.hidden))};search.addEventListener('input',refresh);picker.addEventListener('change',refresh);refresh()}const sections=document.querySelector('[data-sections]');if(sections){let next=Number(sections.dataset.next);const template=document.getElementById('section-template');document.querySelector('[data-add-section]').addEventListener('click',()=>{const div=document.createElement('div');div.innerHTML=template.innerHTML.replaceAll('__INDEX__',String(next++));sections.append(div.firstElementChild)});sections.addEventListener('click',e=>{if(e.target.matches('.remove-section'))e.target.closest('.section-row').remove()})}document.querySelectorAll('[data-media-upload]').forEach(box => {
    const button = box.querySelector('button');
    const file = box.querySelector('input[type=file]');
    const alt = box.querySelector('[data-media-alt]');
    const status = box.querySelector('[role=status]');
    const select = box.closest('form').elements.namedItem(box.dataset.target);
    const preview = select.name === 'hero_media_id' ? box.parentElement.querySelector('[data-media-preview]') : null;
    const images = preview ? JSON.parse(preview.dataset.mediaPreview) : {};
    if (preview) {
        select.addEventListener('change', () => {
            const image = preview.querySelector('img');
            const selected = images[select.value];
            preview.hidden = !selected;
            if (selected) {
                image.src = selected.url;
                image.alt = selected.alt;
            } else {
                image.removeAttribute('src');
                image.alt = '';
            }
        });
    }
    button.addEventListener('click', async () => {
        if (!file.files[0] || !alt.value.trim()) {
            status.textContent = 'Choose an image and add meaningful alternative text.';
            return;
        }
        const data = new FormData();
        data.append('image', file.files[0]);
        data.append('alt', alt.value);
        if (select.name === 'hero_media_id') data.append('purpose', 'hero');
        status.textContent = 'Uploading…';
        button.disabled = true;
        try {
            const response = await fetch('/admin/media', {
                method: 'POST', body: data,
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
            const result = await response.json();
            if (!response.ok) throw new Error(Object.values(result.errors || {}).flat().join(' ') || 'Upload failed.');
            select.add(new Option(result.alt + ' (#' + result.id + ')', result.id, true, true));
            images[result.id] = result;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            status.textContent = 'Image uploaded and selected. Save this form to use it.';
        } catch (error) {
            status.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
});
})();
