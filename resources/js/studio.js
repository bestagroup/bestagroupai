const header=document.querySelector('.float'), toggle=document.getElementById('burger')
document.documentElement.classList.add('js')
const menu=(on)=>{ header.classList.toggle('open',on);toggle.setAttribute('aria-expanded',String(on)) }
toggle.addEventListener('click',()=>menu(!header.classList.contains('open')))
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&header.classList.contains('open')){menu(false);toggle.focus()}})
document.addEventListener('click',e=>{if(!header.contains(e.target))menu(false)})
header.addEventListener('focusout',e=>{if(!header.contains(e.relatedTarget))menu(false)})

const form=document.querySelector('#request')
if(form){
    const submit=form.querySelector('.submit')
    const tracker=document.querySelector('.tracker')
    if(tracker){
        const fields=[...form.querySelectorAll('fieldset')], next=form.querySelector('.next'), back=form.querySelector('.back')
        let stage=0
        tracker.hidden=false
        const update=()=>{
            const group=form.querySelector('input[name=service]:checked')?.dataset.group
            for(const label of form.querySelectorAll('[data-include]')){
                const field=label.querySelector('textarea')
                field.disabled=label.hidden=!label.dataset.include.split(' ').includes(group)
                field.required=!field.disabled && field.name===(group==='design'?'visual':'features')
                label.querySelector('span').textContent=field.required?'*':''
            }
        }
        const preview=()=>{
            const review=document.getElementById('review')
            review.replaceChildren()
            for(const field of form.querySelectorAll('input,textarea')){
                if(field.disabled || field.type==='hidden'|| field.type==='checkbox'||field.name==='trap'||
                    (field.type==='radio'&&!field.checked)|| !field.value) continue
                const title=document.createElement('dt'), value=document.createElement('dd')
                title.textContent=field.type==='radio'?'خدمت':field.closest('label').firstChild.textContent.replace('*','').trim()
                value.textContent=field.type==='file'?[...field.files].map(f=>f.name).join('، '):
                    field.type==='radio'?field.nextElementSibling.textContent:field.value
                review.append(title,value)
            }
        }
        const show=(index,focus=true)=>{
            stage=index
            fields.forEach((f,i)=>{f.hidden=i!==index})
            Array.from(tracker.children).forEach((el,i)=>{if(i===index)el.setAttribute('aria-current','step');else el.removeAttribute('aria-current')})
            back.hidden=index===0
            next.hidden=index===fields.length-1
            submit.hidden=!next.hidden
            if(submit.hidden===false)preview()
            if(focus){
                fields[index].querySelector('legend')?.focus({preventScroll:true})
                form.scrollIntoView({block:'start'})
            }
        }
        const forward=()=>{
            for(const field of fields[stage].elements){
                if(!field.disabled && !field.reportValidity())return
            }
            show(Math.min(stage+1,fields.length-1))
        }
        next.addEventListener('click',forward)
        back.addEventListener('click',()=>show(Math.max(stage-1,0)))
        form.addEventListener('change',update)
        form.addEventListener('keydown',e=>{
            if(e.key==='Enter'&&e.target.matches('input:not([type=file])')&&stage<4){e.preventDefault();forward()}
        })
        form.addEventListener('invalid',e=>{
            const index=fields.indexOf(e.target.closest('fieldset'))
            if(index>=0&&stage!==index)show(index)
        },true)
        update()
        const bad=form.querySelector('[data-invalid]')?.dataset.invalid.split(',').map(s=>s.split('.')[0])||[]
        show(Math.max(0,fields.findIndex(f=>[...f.elements].some(e=>bad.includes(e.name.replace('[]',''))))),false)
        form.addEventListener('submit',e=>{if(stage!==4){e.preventDefault();forward()}})
    }
    form.addEventListener('submit',e=>{if(!e.defaultPrevented)submit.disabled=true})
    window.addEventListener('pageshow',()=>submit.disabled=false)
}

const inspect=document.querySelector('#inspect')
if(inspect&&!matchMedia('(prefers-reduced-motion: reduce)').matches&&!navigator.connection?.saveData&&
   (navigator.deviceMemory??8)>2&&window.WebGL2RenderingContext){
    inspect.hidden=false
    let model
    inspect.addEventListener('click',async()=>{
        inspect.disabled=true
        try{
            if(!model) model=(await import('./sculpture.js')).create(inspect.parentElement)
            const visible=inspect.getAttribute('aria-pressed')!=='true'
            model.set(visible)
            inspect.setAttribute('aria-pressed',String(visible))
            inspect.querySelector('span').textContent=visible?'نمای ثابت':'نمای سه‌بعدی'
        }catch{
            inspect.hidden=true
            inspect.parentElement.classList.remove('interactive')
        }finally{inspect.disabled=false}
    })
}
