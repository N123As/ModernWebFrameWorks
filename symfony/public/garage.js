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
    const options={method,headers:{Accept:'application/json'}};
    if(data!==undefined) { options.headers['Content-Type']='application/json';options.body=JSON.stringify(data); }
    const res=await fetch(url,options);
    const text=await res.text();
    let body={};
    try { body=text?JSON.parse(text):{}; } catch { throw new Error('Некоректна відповідь сервера'); }
    if(show) {
        document.querySelector('#request').textContent=method+' '+url+' | HTTP '+res.status;
        document.querySelector('#result').textContent=text?JSON.stringify(body,null,2):'(порожня відповідь)';
    }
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
    document.querySelector('#count').textContent='Записів: '+(items[table]||[]).length;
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
        actions.append(button('Деталі',async()=>{await req('GET',path()+'/'+row.id);document.querySelector('#details').open=true;}),button('Змінити',async()=>{const body=await req('GET',path()+'/'+row.id);makeform(body.data);}),button('Видалити',async()=>{
            if(!window.confirm('Видалити запис #'+row.id+'?')) return;
            await req('DELETE',path()+'/'+row.id);notice.textContent='Запис видалено';await refresh();makeform();
        },'danger'));
        tr.append(actions);rows.append(tr);
    }
    if(!rows.children.length) { const tr=rows.insertRow();const td=tr.insertCell();td.colSpan=meta[table].cols.length+2;td.textContent='Записів ще немає'; }
    document.querySelectorAll('nav button').forEach(btn=>btn.classList.toggle('active',btn.dataset.table===table));
}
async function refresh() {
    await Promise.all(Object.keys(meta).map(async key=>{ const body=await req('GET',path(key),undefined,false);items[key]=body.data; }));
    render();
}
async function run(fn) {
    if(busy) return;busy=true;notice.textContent='';notice.className='notice';
    document.querySelectorAll('main button,main input,main select,main textarea,nav button').forEach(x=>x.disabled=true);
    try { await fn(); }
    catch(error) { notice.textContent=error.message;notice.className='notice error'; }
    finally { busy=false;document.querySelectorAll('main button,main input,main select,main textarea,nav button').forEach(x=>x.disabled=false); }
}
for(const [key,info] of Object.entries(meta)) {
    const btn=button(info.label,async()=>{table=key;await refresh();makeform();await req('GET',path());});btn.dataset.table=key;document.querySelector('nav').append(btn);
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
run(async()=>{await refresh();makeform();await req('GET',path());});

