const form=document.querySelector('#serviceform');
const rows=document.querySelector('#rows');
const note=document.querySelector('#errors');
const title=document.querySelector('#formtitle');
let editid=null;
let busy=false;

async function api(method,path,data,show=true) {
    const options={method,headers:{Accept:'application/json'}};
    if(data!==undefined) {
        options.headers['Content-Type']='application/json';
        options.body=JSON.stringify(data);
    }
    const res=await fetch(path,options);
    const text=await res.text();
    let body={};
    try { body=text?JSON.parse(text):{}; } catch { throw new Error('Сервер повернув некоректну відповідь'); }
    if(show) {
        document.querySelector('#request').textContent=method+' '+path;
        const status=document.querySelector('#status');
        status.textContent='HTTP '+res.status;
        status.className='status'+(res.ok?'':' bad');
        document.querySelector('#result').textContent=text?JSON.stringify(body,null,2):'(порожня відповідь)';
    }
    if(!res.ok) {
        const messages=body.errors?Object.entries(body.errors).map(([key,list])=>key+': '+list.join(', ')).join('\n'):body.error||body.message||'Помилка запиту';
        throw new Error(messages);
    }
    return body;
}

function resetform() {
    editid=null;
    form.reset();
    title.textContent='Нова послуга';
    document.querySelector('#save').textContent='Додати послугу';
    note.textContent='';
}

function button(text,fn,kind='') {
    const btn=document.createElement('button');
    btn.type='button';btn.textContent=text;btn.className=kind;
    btn.addEventListener('click',()=>run(fn));
    return btn;
}

function render(items) {
    rows.replaceChildren();
    document.querySelector('#count').textContent='Записів: '+items.length;
    if(!items.length) {
        const row=rows.insertRow();const cell=row.insertCell();cell.colSpan=5;
        cell.textContent='Послуг ще немає. Додайте першу послугу.';
        return;
    }
    for(const item of items) {
        const row=rows.insertRow();
        row.insertCell().textContent=item.id;
        const name=row.insertCell();name.className='name';
        name.textContent=item.name;
        const desc=document.createElement('small');desc.textContent=item.description;name.append(desc);
        const price=row.insertCell();price.textContent=Number(item.price).toFixed(2)+' грн';price.className='price';
        row.insertCell().textContent=item.duration+' хв';
        const actions=document.createElement('div');actions.className='actions';
        actions.append(button('Деталі',()=>api('GET','/api/services/'+item.id)),button('Змінити',()=>edit(item.id)),button('Видалити',()=>removeitem(item.id),'danger'));
        row.insertCell().append(actions);
    }
}

async function load(show=true) {
    const body=await api('GET','/api/services',undefined,show);
    render(body.data);
}

async function edit(id) {
    const body=await api('GET','/api/services/'+id);
    editid=id;
    for(const key of ['name','description','price','duration']) form.elements[key].value=body.data[key];
    title.textContent='Змінити послугу #'+id;
    document.querySelector('#save').textContent='Зберегти зміни';
    note.textContent='';
    form.elements.name.focus();
}

async function removeitem(id) {
    await api('DELETE','/api/services/'+id);
    if(editid===id) resetform();
    await load(false);
}

async function run(fn) {
    if(busy) return;
    busy=true;note.textContent='';
    const buttons=document.querySelectorAll('main button');
    buttons.forEach(btn=>btn.disabled=true);
    try { await fn(); }
    catch(error) { note.textContent=error.message; }
    finally { busy=false;document.querySelectorAll('main button').forEach(btn=>btn.disabled=false); }
}

form.addEventListener('submit',event=>{
    event.preventDefault();
    run(async()=>{
        const data={name:form.elements.name.value,description:form.elements.description.value,
            price:form.elements.price.value,duration:Number(form.elements.duration.value)};
        await api(editid===null?'POST':'PUT','/api/services'+(editid===null?'':'/'+editid),data);
        resetform();
        await load(false);
    });
});
document.querySelector('#cancel').addEventListener('click',resetform);
document.querySelector('#reload').addEventListener('click',()=>run(()=>load()));
run(()=>load());
