(()=>{'use strict';const nav=document.getElementById('public-nav'),toggle=document.querySelector('.nav-toggle');toggle?.addEventListener('click',()=>{const open=toggle.getAttribute('aria-expanded')!=='true';toggle.setAttribute('aria-expanded',String(open));nav.classList.toggle('is-open',open)});document.addEventListener('keydown',e=>{if(e.key==='Escape'&&toggle?.getAttribute('aria-expanded')==='true'){toggle.setAttribute('aria-expanded','false');nav.classList.remove('is-open');toggle.focus()}});
document.querySelectorAll('[data-private-form]').forEach(form=>{let busy=false,step=0;const steps=[...form.querySelectorAll('[data-step]')],guided=form.hasAttribute('data-guided'),controls=form.querySelector('.guided-controls'),result=form.querySelector('.form-result');const progress=form.querySelector('[data-step-progress]');const paint=()=>{if(progress){progress.hidden=false;progress.max=steps.length;progress.value=step+1}steps.forEach((s,i)=>{s.hidden=guided&&i!==step});if(controls){controls.hidden=false;controls.querySelector('[data-step-back]').disabled=step===0;controls.querySelector('[data-step-next]').hidden=step===steps.length-1;controls.querySelector('[data-step-status]').textContent=`Step ${step+1} of ${steps.length}`}};const validateStep=()=>{for(const input of steps[step].querySelectorAll('input,select,textarea'))if(!input.checkValidity()){input.reportValidity();return false}return true};if(guided){paint();controls.querySelector('[data-step-next]').addEventListener('click',()=>{if(validateStep()){step++;paint();steps[step].querySelector('input,select,textarea')?.focus()}});controls.querySelector('[data-step-back]').addEventListener('click',()=>{step=Math.max(0,step-1);paint();steps[step].querySelector('input,select,textarea')?.focus()})}form.addEventListener('submit',async e=>{e.preventDefault();if(busy)return;form.querySelectorAll('[aria-invalid]').forEach(el=>el.removeAttribute('aria-invalid'));result.hidden=true;if(!form.checkValidity()){if(guided){step=steps.findIndex(s=>[...s.querySelectorAll('input,select,textarea')].some(el=>!el.checkValidity()));paint()}form.reportValidity();return}busy=true;form.setAttribute('aria-busy','true');const buttons=[...form.querySelectorAll('button')];buttons.forEach(b=>b.disabled=true);result.hidden=false;result.textContent='Sending securely…';try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'},credentials:'same-origin'});let data;try{data=await response.json()}catch{throw new Error('Please refresh this page and try again. Your request has not been confirmed.')}if(!response.ok){if(response.status===422){const entries=Object.entries(data.errors||{});result.textContent=entries.map(([,messages])=>messages.join(' ')).join(' ')||'Please check your entries.';for(const [name]of entries){const field=form.elements.namedItem(name);field?.setAttribute?.('aria-invalid','true')}if(guided){const errorStep=steps.findIndex(s=>s.querySelector('[aria-invalid]'));if(errorStep>=0){step=errorStep;paint()}}result.focus();return}throw new Error(response.status===429?'Too many attempts. Please wait a minute before trying again.':'Your request has not been confirmed. Refresh the page and try again.')}result.textContent=data.message;steps.forEach(s=>s.hidden=true);if(controls)controls.hidden=true;if(progress)progress.hidden=true;if(!steps.length)[...form.children].forEach(el=>{if(el!==result)el.hidden=true});form.querySelectorAll('input:not([type=hidden]),textarea').forEach(el=>{el.value='';if(el.type==='checkbox')el.checked=false});result.focus();buttons.forEach(b=>b.hidden=true)}catch(error){result.textContent=error.message||'We could not send your request. Please try again.';result.focus()}finally{busy=false;form.removeAttribute('aria-busy');buttons.forEach(b=>b.disabled=false)}})});
})();

(() => {
    const header = document.querySelector('.site-header');
    const menu = header?.querySelector('.service-menu');
    const syncHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 12);
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();

    document.addEventListener('click', event => {
        if (menu?.open && !menu.contains(event.target)) menu.open = false;
    });
    header?.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !menu?.open) return;
        menu.open = false;
        menu.querySelector('summary').focus();
        event.stopPropagation();
    });

    if (!window.IntersectionObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const reveal = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('is-revealed');
            reveal.unobserve(entry.target);
        }
    }, { threshold: .12 });
    document.querySelectorAll('.section-heading, .service-card, .article-card, .story-grid, .quote-card').forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight) return;
        el.dataset.reveal = '';
        reveal.observe(el);
    });
})();