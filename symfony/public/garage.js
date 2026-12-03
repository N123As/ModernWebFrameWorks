const meta={
  "clients": {
    "label": "Клієнти",
    "fields": {
      "name": {
        "type": "text",
        "required": true,
        "min": 2,
        "max": 100,
        "label": "ПІБ"
      },
      "phone": {
        "type": "phone",
        "required": true,
        "unique": true,
        "max": 16,
        "label": "Телефон"
      },
      "email": {
        "type": "email",
        "nullable": true,
        "default": null,
        "max": 120,
        "label": "Email"
      }
    },
    "cols": [
      "name",
      "phone",
      "email"
    ]
  },
  "cars": {
    "label": "Автомобілі",
    "fields": {
      "client_id": {
        "type": "ref",
        "required": true,
        "ref": "clients",
        "label": "Клієнт"
      },
      "brand": {
        "type": "text",
        "required": true,
        "min": 2,
        "max": 40,
        "label": "Марка"
      },
      "model": {
        "type": "text",
        "required": true,
        "min": 1,
        "max": 60,
        "label": "Модель"
      },
      "plate": {
        "type": "plate",
        "required": true,
        "unique": true,
        "max": 15,
        "label": "Номер авто"
      },
      "year": {
        "type": "int",
        "required": true,
        "min": 1950,
        "max": 2027,
        "label": "Рік випуску"
      },
      "vin": {
        "type": "vin",
        "nullable": true,
        "default": null,
        "unique": true,
        "max": 17,
        "label": "VIN"
      }
    },
    "cols": [
      "plate",
      "brand",
      "model",
      "year",
      "client_name"
    ]
  },
  "services": {
    "label": "Послуги",
    "fields": {
      "name": {
        "type": "text",
        "required": true,
        "min": 3,
        "max": 100,
        "label": "Назва"
      },
      "description": {
        "type": "text",
        "default": "",
        "max": 1000,
        "label": "Опис"
      },
      "price": {
        "type": "money",
        "required": true,
        "label": "Ціна, грн"
      },
      "duration": {
        "type": "int",
        "required": true,
        "min": 1,
        "max": 1440,
        "label": "Тривалість, хв"
      }
    },
    "cols": [
      "name",
      "price",
      "duration"
    ]
  },
  "repairs": {
    "label": "Ремонти",
    "fields": {
      "car_id": {
        "type": "ref",
        "required": true,
        "ref": "cars",
        "label": "Автомобіль"
      },
      "service_id": {
        "type": "ref",
        "required": true,
        "ref": "services",
        "label": "Послуга"
      },
      "repair_date": {
        "type": "date",
        "required": true,
        "label": "Дата ремонту"
      },
      "status": {
        "type": "enum",
        "default": "new",
        "choices": [
          "new",
          "working",
          "done",
          "cancelled"
        ],
        "max": 20,
        "label": "Статус"
      },
      "price": {
        "type": "money",
        "required": true,
        "label": "Ціна, грн"
      },
      "notes": {
        "type": "text",
        "default": "",
        "max": 1000,
        "label": "Примітки"
      }
    },
    "cols": [
      "repair_date",
      "car_plate",
      "service_name",
      "status",
      "price"
    ]
  },
  "parts": {
    "label": "Запчастини",
    "fields": {
      "name": {
        "type": "text",
        "required": true,
        "min": 3,
        "max": 100,
        "label": "Назва"
      },
      "code": {
        "type": "code",
        "required": true,
        "unique": true,
        "max": 40,
        "label": "Артикул"
      },
      "price": {
        "type": "money",
        "required": true,
        "label": "Ціна, грн"
      },
      "stock": {
        "type": "int",
        "default": 0,
        "min": 0,
        "max": 1000000,
        "label": "Залишок"
      }
    },
    "cols": [
      "name",
      "code",
      "price",
      "stock"
    ]
  },
  "repair_parts": {
    "label": "Запчастини в ремонті",
    "fields": {
      "repair_id": {
        "type": "ref",
        "required": true,
        "ref": "repairs",
        "label": "Ремонт"
      },
      "part_id": {
        "type": "ref",
        "required": true,
        "ref": "parts",
        "label": "Запчастина"
      },
      "quantity": {
        "type": "int",
        "required": true,
        "min": 1,
        "max": 10000,
        "label": "Кількість"
      },
      "price": {
        "type": "money",
        "required": true,
        "label": "Ціна, грн"
      }
    },
    "cols": [
      "repair_id",
      "part_name",
      "quantity",
      "price",
      "total"
    ]
  }
};
const labels={"name": "Назва", "phone": "Телефон", "email": "Email", "client_id": "Клієнт", "brand": "Марка", "model": "Модель", "plate": "Номер авто", "year": "Рік випуску", "vin": "VIN", "description": "Опис", "price": "Ціна, грн", "duration": "Тривалість, хв", "car_id": "Автомобіль", "service_id": "Послуга", "repair_date": "Дата ремонту", "status": "Статус", "notes": "Примітки", "code": "Артикул", "stock": "Залишок", "repair_id": "Ремонт", "part_id": "Запчастина", "quantity": "Кількість", "client_name": "Клієнт", "car_plate": "Автомобіль", "service_name": "Послуга", "part_name": "Запчастина", "total": "Сума, грн"};
meta.cars.fields.year.max=new Date().getFullYear()+1;
const states={new:'Новий',working:'У роботі',done:'Завершено',cancelled:'Скасовано'};
const form=document.querySelector('#form');
const rows=document.querySelector('#rows');
const notice=document.querySelector('#notice');
let table='clients';
let editid=null;
let items={};
let busy=false;
let token='';
let refreshToken='';
let renewing=null;
const authbase=document.body.dataset.auth||'/api/auth';
let user=null;
let page=1;
let pagesize=10;
let filters={};
let pageinfo={page:1,itemsPerPage:10,total:0,lastPage:1};
const filterform=document.querySelector('#filters');

function path(kind=table) { return '/api/'+kind.replace('_','-'); }
function today() { const now=new Date();return now.getFullYear()+'-'+String(now.getMonth()+1).padStart(2,'0')+'-'+String(now.getDate()).padStart(2,'0'); }
function label(kind,row) {
    if(kind==='clients') return row.name+' ('+row.phone+')';
    if(kind==='cars') return row.plate+' / '+row.brand+' '+row.model;
    if(kind==='parts') return row.code+' / '+row.name;
    if(kind==='repairs') return '#'+row.id+' / '+row.car_plate+' / '+row.repair_date;
    return row.name||'#'+row.id;
}
async function req(method,url,data,show=true) {
    const options={method,headers:{Accept:'application/json',Authorization:'Bearer '+token}};
    if(data!==undefined) { options.headers['Content-Type']='application/json';options.body=JSON.stringify(data); }
    let res=await fetch(url,options);
    if(res.status===401 && refreshToken && await renew()) {
        options.headers.Authorization='Bearer '+token;res=await fetch(url,options);
    }
    const text=await res.text();
    let body={};
    try { body=text?JSON.parse(text):{}; } catch { throw new Error('Некоректна відповідь сервера'); }
    if(show) {
        document.querySelector('#request').textContent=method+' '+url+' | HTTP '+res.status;
        document.querySelector('#result').textContent=text?JSON.stringify(body,null,2):'(порожня відповідь)';
    }
    if(res.status===401) signout('Термін входу завершено');
    if(!res.ok) {
        if(body.errors) throw new Error(Object.entries(body.errors).map(([key,msg])=>(meta[table].fields[key]?.label||key)+': '+msg.join(', ')).join('\n'));
        throw new Error(body.error||body.message||'Помилка запиту');
    }
    return body;
}
function makeform(row=null) {
    editid=row?.id??null;
    document.querySelector('#formtitle').textContent=row?'Змінити запис #'+row.id:'Новий запис';
    form.replaceChildren();
    for(const [key,rule] of Object.entries(meta[table].fields)) {
        const wrap=document.createElement('div');
        const text=document.createElement('label');text.htmlFor='field-'+key;text.textContent=rule.label;
        let input;
        if(rule.type==='ref'||rule.type==='enum') {
            input=document.createElement('select');
            if(rule.type==='ref') {
                const empty=document.createElement('option');empty.value='';empty.textContent='Оберіть запис';input.append(empty);
                for(const item of items[rule.ref]||[]) { const option=document.createElement('option');option.value=item.id;option.textContent=label(rule.ref,item);input.append(option); }
            } else {
                for(const value of rule.choices) { const option=document.createElement('option');option.value=value;option.textContent=states[value]||value;input.append(option); }
            }
        } else if(rule.type==='text'&&rule.max>255) { input=document.createElement('textarea');input.rows=3; }
        else {
            input=document.createElement('input');
            input.type=['int','money'].includes(rule.type)?'number':rule.type==='date'?'date':rule.type==='email'?'email':rule.type==='phone'?'tel':'text';
            if(rule.type==='int') { input.step='1';input.min=rule.min??0;if(rule.max) input.max=rule.max; }
            if(rule.type==='money') { input.step='0.01';input.min='0.01';input.max='99999999.99'; }
            if(rule.type==='phone') input.placeholder='+380000000001';
            if(rule.type==='vin') input.placeholder='17 символів, без I, O та Q';
        }
        input.id='field-'+key;input.name=key;input.required=!!rule.required;
        if(rule.type==='text'&&rule.min) input.minLength=rule.min;
        if(['text','vin','plate','code','email'].includes(rule.type)&&rule.max) input.maxLength=rule.max;
        input.value=row?.[key]??rule.default??(rule.type==='date'?today():'');
        wrap.append(text,input);form.append(wrap);
    }
    const buttons=document.createElement('div');buttons.className='buttons';
    const save=document.createElement('button');save.type='submit';save.className='primary';save.textContent=editid===null?'Додати запис':'Зберегти зміни';
    const cancel=document.createElement('button');cancel.type='button';cancel.textContent='Очистити';cancel.addEventListener('click',()=>{makeform();notice.textContent='';});
    buttons.append(save,cancel);form.append(buttons);
}
function button(text,fn,kind='') {
    const btn=document.createElement('button');btn.type='button';btn.textContent=text;btn.className=kind;btn.addEventListener('click',()=>run(fn));return btn;
}
function render() {
    document.querySelector('#title').textContent=meta[table].label;
    document.querySelector('#count').textContent='Знайдено: '+pageinfo.total;
    const head=document.querySelector('#head');head.replaceChildren();
    for(const key of ['id',...meta[table].cols,'actions']) { const th=document.createElement('th');th.textContent=key==='id'?'ID':key==='actions'?'Дії':meta[table].fields[key]?.label||labels[key]||key;head.append(th); }
    rows.replaceChildren();
    for(const row of items[table]||[]) {
        const tr=document.createElement('tr');
        for(const key of ['id',...meta[table].cols]) {
            const td=document.createElement('td');let value=row[key]??'';
            if(key==='status') value=states[value]||value;
            if(['price','total'].includes(key)) value=Number(value).toFixed(2);
            td.textContent=value;tr.append(td);
        }
        const actions=document.createElement('td');actions.className='actions';
        actions.append(button('Деталі',async()=>{await req('GET',path()+'/'+row.id);document.querySelector('#details').open=true;}));
        if(user?.role!=='Client') actions.append(button('Змінити',async()=>{const body=await req('GET',path()+'/'+row.id);makeform(body.data);}));
        if(user?.role==='Admin') actions.append(button('Видалити',async()=>{
            if(!window.confirm('Видалити запис #'+row.id+'?')) return;
            await req('DELETE',path()+'/'+row.id);notice.textContent='Запис видалено';await refresh();makeform();
        },'danger'));
        tr.append(actions);rows.append(tr);
    }
    if(!rows.children.length) { const tr=rows.insertRow();const td=tr.insertCell();td.colSpan=meta[table].cols.length+2;td.textContent='Записів ще немає'; }
    syncpager();
    document.querySelectorAll('nav button').forEach(btn=>btn.classList.toggle('active',btn.dataset.table===table));
}
function syncpager() {
    document.querySelector('#editcard').hidden=!user||user.role==='Client';
    document.querySelector('.grid').classList.toggle('readonly',user?.role==='Client');
    document.querySelector('#logout').disabled=busy;
    document.querySelector('#page').value=page;
    document.querySelector('#page').max=pageinfo.lastPage;
    document.querySelector('#perpage').value=pagesize;
    document.querySelector('#pageinfo').textContent='Сторінка '+page+' із '+pageinfo.lastPage;
    document.querySelector('#prev').disabled=busy||page<=1;
    document.querySelector('#next').disabled=busy||page>=pageinfo.lastPage;
}
function filterinput(name,type,value='') {
    const input=document.createElement('input');input.name=name;input.id='filter-'+name;input.type=type;
    input.value=filters[name]??'';input.placeholder=value;
    if(type==='number') { input.min='0';input.step=name.startsWith('price')?'0.01':'1'; }
    if(type==='date') { input.min='1000-01-01';input.max='9999-12-31'; }
    return input;
}
function makefilters() {
    filterform.replaceChildren();
    const fields={id:{type:'id',label:'ID'},...meta[table].fields};
    for(const [key,rule] of Object.entries(fields)) {
        const wrap=document.createElement('div');
        const title=document.createElement('label');title.textContent=rule.label;title.htmlFor='filter-'+key;
        wrap.append(title);
        if(['int','money','date'].includes(rule.type)) {
            title.htmlFor='filter-'+key+'_min';
            const range=document.createElement('div');range.className='range';
            for(const [suffix,hint] of [['min','Від'],['max','До']]) {
                const input=filterinput(key+'_'+suffix,rule.type==='date'?'date':'number',hint);
                input.setAttribute('aria-label',rule.label+' '+hint.toLowerCase());range.append(input);
            }
            wrap.append(range);
        } else if(rule.type==='ref'||rule.type==='enum') {
            const select=document.createElement('select');select.id='filter-'+key;select.name=key;
            const any=document.createElement('option');any.value='';any.textContent='Усі';select.append(any);
            const values=rule.type==='ref'?(items[rule.ref]||[]).map(row=>[row.id,label(rule.ref,row)]):rule.choices.map(value=>[value,states[value]||value]);
            for(const [value,text] of values) { const option=document.createElement('option');option.value=value;option.textContent=text;select.append(option); }
            select.value=filters[key]??'';wrap.append(select);
        } else {
            const input=filterinput(key,rule.type==='id'?'number':'text',rule.type==='id'?'ID':'Пошук');
            if(rule.type==='id') input.min='1';
            wrap.append(input);
            if(rule.nullable) {
                const select=document.createElement('select');select.name=key+'_null';select.setAttribute('aria-label',rule.label+': порожні значення');
                for(const [value,text] of [['','Усі значення'],['1','Порожні'],['0','Заповнені']]) { const option=document.createElement('option');option.value=value;option.textContent=text;select.append(option); }
                select.value=filters[select.name]??'';wrap.append(select);
            }
        }
        filterform.append(wrap);
    }
    const buttons=document.createElement('div');buttons.className='buttons filterbuttons';
    const apply=document.createElement('button');apply.type='submit';apply.textContent='Застосувати';apply.className='primary';
    const reset=button('Скинути',async()=>{filters={};page=1;makefilters();await loadpage();});
    buttons.append(apply,reset);filterform.append(buttons);
}
async function loadpage() {
    const params=new URLSearchParams({...filters,page,itemsPerPage:pagesize});
    const body=await req('GET',path()+'?'+params);
    pageinfo=body.meta;
    if(page>pageinfo.lastPage) { page=pageinfo.lastPage;return loadpage(); }
    items[table]=body.data;render();
}
async function goto(next,size=pagesize) {
    const oldpage=page;const oldsize=pagesize;
    page=next;pagesize=size;
    try { await loadpage(); }
    catch(error) { page=oldpage;pagesize=oldsize;throw error; }
}
async function loadrefs() {
    const refs=[...new Set(Object.values(meta[table].fields).filter(rule=>rule.type==='ref').map(rule=>rule.ref))];
    await Promise.all(refs.map(async key=>{
        const all=[];let current=1;let last=1;
        do {
            const body=await req('GET',path(key)+'?page='+current+'&itemsPerPage=100',undefined,false);
            all.push(...body.data);last=body.meta.lastPage;current++;
        } while(current<=last);
        items[key]=all;
    }));
}
async function refresh() {
    await loadrefs();await loadpage();makefilters();
}
async function run(fn) {
    if(busy) return;busy=true;notice.textContent='';notice.className='notice';
    document.querySelectorAll('main button,main input,main select,main textarea,nav button').forEach(x=>x.disabled=true);
    try { await fn(); }
    catch(error) { notice.textContent=error.message;notice.className='notice error'; }
    finally { busy=false;document.querySelectorAll('main button,main input,main select,main textarea,nav button').forEach(x=>x.disabled=false);syncpager(); }
}
for(const [key,info] of Object.entries(meta)) {
    const btn=button(info.label,async()=>{table=key;page=1;filters={};await refresh();makeform();});btn.dataset.table=key;document.querySelector('nav').append(btn);
}
form.addEventListener('submit',event=>{
    event.preventDefault();run(async()=>{
        const data={};
        for(const [key,rule] of Object.entries(meta[table].fields)) {
            let value=form.elements[key].value;
            if(rule.nullable&&value==='') value=null;
            else if(['int','ref'].includes(rule.type)&&value!=='') value=Number(value);
            data[key]=value;
        }
        const body=await req(editid===null?'POST':'PUT',path()+(editid===null?'':'/'+editid),data);
        notice.textContent=(editid===null?'Створено':'Оновлено')+' запис #'+body.data.id;
        await refresh();makeform();
    });
});
document.querySelector('#reload').addEventListener('click',()=>run(async()=>{await refresh();makeform();}));
filterform.addEventListener('submit',event=>{
    event.preventDefault();
    run(async()=>{
        const values={};
        for(const field of filterform.elements) if(field.name&&field.value.trim()!=='') values[field.name]=field.value.trim();
        const previous=filters;const oldpage=page;filters=values;page=1;
        try { await loadpage(); }
        catch(error) { filters=previous;page=oldpage;throw error; }
    });
});
document.querySelector('#prev').addEventListener('click',()=>run(async()=>{await goto(page-1);}));
document.querySelector('#next').addEventListener('click',()=>run(async()=>{await goto(page+1);}));
document.querySelector('#pager').addEventListener('submit',event=>{
    event.preventDefault();run(async()=>{
        const next=Number(document.querySelector('#page').value);
        const size=Number(document.querySelector('#perpage').value);
        if(!Number.isInteger(next)||next<1||!Number.isInteger(size)||size<1||size>100) throw new Error('Сторінка від 1, записів від 1 до 100');
        await goto(size===pagesize?next:1,size);
    });
});
async function renew() {
    if(!renewing) renewing=(async()=>{
        const response=await fetch(authbase+'/token/refresh',{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify({refresh_token:refreshToken})});
        if(!response.ok) return false;
        const body=await response.json();token=body.token;refreshToken=body.refresh_token;
        return true;
    })().finally(()=>{renewing=null;});
    return renewing;
}
function signout(message='') {
    token='';refreshToken='';user=null;items={};filters={};page=1;editid=null;
    document.querySelector('#workspace').hidden=true;
    document.querySelector('#session').hidden=true;
    document.querySelector('#loginbox').hidden=false;
    document.querySelector('#autherror').textContent=message;
    document.querySelector('#result').textContent='';
    document.querySelector('#request').textContent='';
    rows.replaceChildren();form.replaceChildren();
}
document.querySelector('#login').addEventListener('submit',async event=>{
    event.preventDefault();const login=document.querySelector('#login');
    const data={email:login.elements.email.value,password:login.elements.password.value};
    login.querySelector('button').disabled=true;document.querySelector('#autherror').textContent='';
    try {
        const response=await fetch(authbase+'/login',{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify(data)});
        const body=await response.json();
        if(!response.ok) throw new Error(body.error||'Перевірте email і пароль');
        token=body.token;refreshToken=body.refresh_token||'';user=body.user;login.elements.password.value='';
        document.querySelector('#loginbox').hidden=true;document.querySelector('#workspace').hidden=false;document.querySelector('#session').hidden=false;
        document.querySelector('#username').textContent=user.name+' | '+user.role;
        await run(async()=>{await refresh();makeform();});
    } catch(error) { signout(error.message); }
    finally { login.querySelector('button').disabled=false; }
});
document.querySelector('#logout').addEventListener('click',()=>run(async()=>{
    try { await req('POST',authbase+'/logout',refreshToken?{refresh_token:refreshToken}:{},false); }
    finally { signout(); }
}));


