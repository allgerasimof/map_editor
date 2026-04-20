<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Конструктор Карт 3.7</title>
    <style>
        body { font-family: sans-serif; margin: 0; display: flex; justify-content: center; }
        .admin-container { width: 612px; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 20px; box-sizing: border-box; }
        h2, h3 { color: #2c3e50; margin-top: 0; }
        
        .section { background: #f9f9f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #eee; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #555; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        
        .map-preview-wrapper { position: relative; width: 100%; overflow: hidden; line-height: 0; cursor: crosshair; margin-bottom: 20px; border-radius: 4px; }
        .map-img { width: 100%; height: auto; }
        .dot { position: absolute; width: 16px; height: 16px; border: 2px solid #fff; border-radius: 50%; transform: translate(-50%, -50%); pointer-events: none; box-shadow: 0 2px 4px rgba(0,0,0,0.3); }

        .type-item { display: flex; gap: 5px; margin-bottom: 5px; align-items: center; }
        .point-card { background: #fff; border: 1px solid #ddd; padding: 10px; margin-bottom: 8px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; }
        
        .btn { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: bold; transition: 0.2s; }
        .btn-primary { background: #3498db; color: white; }
        .btn-success { background: #27ae60; color: white; width: 100%; padding: 12px; margin-top: 10px; }
        .btn-del { background: #e74c3c; color: white; }
        .btn-code { background: #2c3e50; color: white; width: 100%; padding: 15px; font-size: 16px; margin-top: 30px; }
        .btn-io { background: #95a5a6; color: white; flex: 1; }

        #modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 1000; padding: 20px; box-sizing: border-box; }
        .modal-content { background: #fff; width: 100%; max-width: 800px; height: 90vh; margin: auto; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; }
        textarea#finalCode { flex: 1; margin: 10px 0; font-family: monospace; font-size: 12px; background: #272822; color: #f8f8f2; padding: 15px; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2>🗺️ Конструктор Карт 3.7</h2>

    <div class="section" style="display:flex; gap:10px;">
        <button class="btn btn-io" onclick="exportToXML()">💾 Сохранить в файл</button>
        <button class="btn btn-io" onclick="document.getElementById('importFile').click()">📂 Загрузить из файла</button>
        <input type="file" id="importFile" style="display:none" accept=".xml" onchange="importFromXML(event)">
    </div>

    <div class="section">
        <label>URL фоновой картинки карты:</label>
        <input type="text" id="mapUrlInput" value="https://tulapressa.ru/wp-content/themes/tulapressa2.0/assets/media/tp_tourism_map/map.png" oninput="updateMapBackground()">
    </div>

    <div class="section">
        <label>Категории и цвета:</label>
        <div id="typesConfig"></div>
        <button class="btn btn-primary" style="margin-top:5px; font-size:11px;" onclick="addType()">+ Добавить категорию</button>
    </div>

    <div class="map-preview-wrapper" id="mapWrapper" onclick="handleMapClick(event)">
        <img src="https://tulapressa.ru/wp-content/themes/tulapressa2.0/assets/media/tp_tourism_map/map.png" id="mainMapImg" class="map-img">
        <div id="dotsOverlay"></div>
    </div>

    <div id="pointEditor" class="section" style="display:none; border: 2px solid #3498db;">
        <h3 id="editorTitle">Новая точка</h3>
        <div class="form-group">
            <label>Координаты (кликните по карте):</label>
            <input type="text" id="pCoords" readonly>
        </div>
        <div class="form-group">
            <label>Название:</label>
            <input type="text" id="pName">
        </div>
        <div class="form-group">
            <label>Тип:</label>
            <select id="pType"></select>
        </div>
        <div class="form-group">
            <label>Описание:</label>
            <textarea id="pDesc" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Ссылка на фото:</label>
            <input type="text" id="pImg">
        </div>
        <div class="form-group" style="background:#eefaff; padding:10px; border-radius:5px;">
            <label>Сайт (например: https://site.ru):</label>
            <input type="text" id="pSite">
            <label style="margin-top:8px">Телефон:</label>
            <input type="text" id="pPhone">
            <label style="margin-top:8px">Прочие контакты (адрес, часы):</label>
            <textarea id="pContacts" rows="2"></textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button class="btn btn-success" onclick="savePoint()">Сохранить точку</button>
            <button class="btn" style="background:#ccc; margin-top:10px;" onclick="cancelEdit()">Отмена</button>
        </div>
    </div>

    <h3>Список точек:</h3>
    <div id="pointsList"></div>
    <button class="btn btn-code" onclick="generateCode()">🚀 СГЕНЕРИРОВАТЬ КОД ДЛЯ САЙТА</button>
</div>

<div id="modal">
    <div class="modal-content">
        <h3>Код для вставки на сайт:</h3>
        <textarea id="finalCode" readonly></textarea>
        <button class="btn btn-primary" onclick="document.getElementById('modal').style.display='none'">Закрыть</button>
    </div>
</div>

<script>
    let points = [];
    let types = [
        { id: 'eco', label: 'Экотропы', color: '#27ae60' },
        { id: 'camp', label: 'Кемпинги', color: '#e67e22' }
    ];
    let editingId = null; 
    let tempCoords = { left: '0%', top: '0%' };

    function updateMapBackground() { document.getElementById('mainMapImg').src = document.getElementById('mapUrlInput').value; }
    function addType() { types.push({ id: 'type_' + Date.now(), label: 'Новая категория', color: '#3498db' }); renderUI(); }
    
    function renderUI() {
        renderTypes(); renderDots(); renderList(); updateTypeSelect();
    }

    function renderTypes() {
        const container = document.getElementById('typesConfig');
        container.innerHTML = '';
        types.forEach((t, idx) => {
            const div = document.createElement('div');
            div.className = 'type-item';
            div.innerHTML = `
                <input type="text" style="width:70px" value="${t.id}" onchange="types[${idx}].id=this.value; renderUI();">
                <input type="text" value="${t.label}" onchange="types[${idx}].label=this.value; renderUI();">
                <input type="color" style="width:40px; padding:2px;" value="${t.color}" onchange="types[${idx}].color=this.value; renderUI();">
                <button class="btn btn-del" onclick="types.splice(${idx},1); renderUI();">×</button>
            `;
            container.appendChild(div);
        });
    }

    function updateTypeSelect() {
        const select = document.getElementById('pType');
        const val = select.value;
        select.innerHTML = types.map(t => `<option value="${t.id}">${t.label}</option>`).join('');
        if (val) select.value = val;
    }

    function handleMapClick(e) {
        const rect = document.getElementById('mainMapImg').getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width * 100).toFixed(1) + '%';
        const y = ((e.clientY - rect.top) / rect.height * 100).toFixed(1) + '%';
        tempCoords = { left: x, top: y };
        document.getElementById('pCoords').value = `${x} / ${y}`;
        if (editingId === null) {
            document.getElementById('pointEditor').style.display = 'block';
            document.getElementById('editorTitle').innerText = 'Новая точка';
        }
        renderDots();
    }

    function savePoint() {
        const pData = {
            id: editingId || Date.now(),
            name: document.getElementById('pName').value,
            type: document.getElementById('pType').value,
            desc: document.getElementById('pDesc').value,
            img: document.getElementById('pImg').value,
            site: document.getElementById('pSite').value,
            phone: document.getElementById('pPhone').value,
            contacts: document.getElementById('pContacts').value,
            left: tempCoords.left, top: tempCoords.top
        };
        if (editingId) {
            const index = points.findIndex(p => p.id === editingId);
            points[index] = pData;
        } else {
            points.push(pData);
        }
        cancelEdit(); renderUI();
    }

    function editPoint(id) {
        const p = points.find(p => p.id === id);
        editingId = p.id; tempCoords = { left: p.left, top: p.top };
        document.getElementById('pName').value = p.name;
        document.getElementById('pType').value = p.type;
        document.getElementById('pDesc').value = p.desc;
        document.getElementById('pImg').value = p.img;
        document.getElementById('pSite').value = p.site || '';
        document.getElementById('pPhone').value = p.phone || '';
        document.getElementById('pContacts').value = p.contacts;
        document.getElementById('pCoords').value = `${p.left} / ${p.top}`;
        document.getElementById('pointEditor').style.display = 'block';
        document.getElementById('editorTitle').innerText = 'Редактирование';
        renderDots();
    }

    function cancelEdit() {
        editingId = null; document.getElementById('pointEditor').style.display = 'none';
        ['pName', 'pDesc', 'pImg', 'pSite', 'pPhone', 'pContacts'].forEach(id => document.getElementById(id).value = '');
    }

    function renderDots() {
        const overlay = document.getElementById('dotsOverlay');
        overlay.innerHTML = '';
        points.forEach(p => {
            const typeData = types.find(t => t.id === p.type) || {color: '#000'};
            const d = document.createElement('div');
            d.className = 'dot'; d.style.left = p.left; d.style.top = p.top;
            d.style.background = typeData.color;
            if (editingId === p.id) d.style.boxShadow = '0 0 0 4px rgba(52, 152, 219, 0.5)';
            overlay.appendChild(d);
        });
        if (editingId === null && document.getElementById('pointEditor').style.display === 'block') {
            const d = document.createElement('div');
            d.className = 'dot'; d.style.left = tempCoords.left; d.style.top = tempCoords.top;
            d.style.background = '#000'; d.style.border = '2px dashed #fff';
            overlay.appendChild(d);
        }
    }

    function renderList() {
        const list = document.getElementById('pointsList'); list.innerHTML = '';
        points.forEach(p => {
            const card = document.createElement('div'); card.className = 'point-card';
            card.innerHTML = `<div><strong>${p.name || '...'}</strong></div>
                <div class="btn-group"><button class="btn btn-edit" onclick="editPoint(${p.id})">Изм.</button>
                <button class="btn btn-del" onclick="deletePoint(${p.id})">×</button></div>`;
            list.appendChild(card);
        });
    }
    
    function deletePoint(id) { points = points.filter(p => p.id !== id); renderUI(); }

    function exportToXML() {
        let xml = '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n<mapData>\n';
        xml += '  <config>\n    <mapUrl>' + document.getElementById('mapUrlInput').value + '</mapUrl>\n  </config>\n';
        xml += '  <types>\n' + types.map(t => `    <type id="${t.id}" label="${t.label}" color="${t.color}" />`).join('\n') + '\n  </types>\n';
        xml += '  <points>\n' + points.map(p => `    <point>
      <name>${p.name}</name>
      <type>${p.type}</type>
      <desc><![CDATA[${p.desc}]]></desc>
      <img>${p.img}</img>
      <site>${p.site || ''}</site>
      <phone>${p.phone || ''}</phone>
      <contacts><![CDATA[${p.contacts}]]></contacts>
      <left>${p.left}</left>
      <top>${p.top}</top>
    </point>`).join('\n') + '\n  </points>\n</mapData>';
        const blob = new Blob([xml], { type: 'text/xml' });
        const link = document.createElement('a'); link.href = URL.createObjectURL(blob);
        link.download = 'map_data.xml'; link.click();
    }

    function importFromXML(event) {
        const file = event.target.files[0]; if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const parser = new DOMParser();
            const xml = parser.parseFromString(e.target.result, "text/xml");
            
            const mapUrl = xml.querySelector('mapUrl')?.textContent;
            if (mapUrl) document.getElementById('mapUrlInput').value = mapUrl;

            // Исправленный поиск категорий (только внутри <types>)
            const typeNodes = xml.querySelectorAll('types type');
            if (typeNodes.length > 0) {
                types = Array.from(typeNodes).map(t => ({
                    id: t.getAttribute('id'),
                    label: t.getAttribute('label'),
                    color: t.getAttribute('color')
                }));
            }

            points = Array.from(xml.querySelectorAll('point')).map((p, idx) => ({
                id: Date.now() + idx,
                name: p.querySelector('name').textContent,
                type: p.querySelector('type').textContent,
                desc: p.querySelector('desc').textContent,
                img: p.querySelector('img').textContent,
                site: p.querySelector('site')?.textContent || '',
                phone: p.querySelector('phone')?.textContent || '',
                contacts: p.querySelector('contacts').textContent,
                left: p.querySelector('left').textContent, top: p.querySelector('top').textContent
            }));
            updateMapBackground(); renderUI();
        };
        reader.readAsText(file);
    }

    function generateCode() {
        const mapUrl = document.getElementById('mapUrlInput').value;
        const jsonData = JSON.stringify(points);
        let typesCSS = types.map(t => `
            .tp-dot-${t.id} { background: ${t.color}; }
            .tp-toggle-${t.id} input:checked + span { background: ${t.color}; border-color: ${t.color}; color: #fff; }
        `).join('\n');
        let filterHTML = types.map(t => `
            <label class="tp-toggle-item tp-toggle-${t.id}"><input type="checkbox" class="tp-filter" value="${t.id}" checked><span>${t.label}</span></label>
        `).join('');

        const template = `
<div class="tp-map-root" id="tp-map-instance">
    <style>
        .tp-map-root { font-family: sans-serif; max-width: 1000px; margin: 20px auto; color: #333; }
        .tp-map-filters { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; justify-content: center; }
        .tp-toggle-item { cursor: pointer; user-select: none; }
        .tp-toggle-item input { display: none; }
        .tp-toggle-item span { display: inline-block; padding: 8px 18px; border-radius: 25px; background: #eee; border: 2px solid #ddd; color: #777; font-size: 13px; font-weight: bold; transition: 0.3s; }
        .tp-map-container { position: relative; width: 100%; border-radius: 12px; overflow: hidden; line-height: 0; }
        .tp-map-img { width: 100%; height: auto; display: block; }
        .tp-map-dot { position: absolute; width: 18px; height: 18px; border: 2px solid #fff; border-radius: 50%; cursor: pointer; transform: translate(-50%, -50%); transition: 0.2s; z-index: 10; box-shadow: 0 2px 6px rgba(0,0,0,0.3); }
        .tp-map-dot:hover { transform: translate(-50%, -50%) scale(1.3); z-index: 15; }
        .tp-map-dot.active { border-color: #000; scale: 1.3; z-index: 15; box-shadow: 0 0 0 4px rgba(255,255,255,0.6); }
        ${typesCSS}
        .tp-info-panel { margin-top: 30px; padding: 25px; background: #fff; border-radius: 15px; border: 1px solid #eee; display: none; scroll-margin-top: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .tp-info-flex { display: flex; gap: 30px; flex-wrap: wrap; }
        .tp-info-img { flex: 1 1 280px; max-width: 100%; height: auto; border-radius: 10px; object-fit: cover; max-height: 350px; }
        .tp-res-img { max-width: 100%; height: auto; border-radius: 10px; }
        .tp-info-text { flex: 2 1 320px; }
        .tp-info-text h3 { margin: 0 0 15px 0; color: #2c3e50; font-size: 24px; letter-spacing: -0.5px; }
        .tp-info-desc { line-height: 1.7; white-space: pre-line; color: #444; font-size: 15px; }
        .tp-info-contacts { margin-top: 25px; padding-top: 20px; border-top: 1px solid #f0f0f0; }
        .tp-contact-link { display: block; text-decoration: none; color: inherit; font-size: 14px; margin-bottom: 8px; transition: opacity 0.2s; }
        .tp-contact-link:hover { opacity: 0.7; }
        .tp-contacts-extra { font-size: 14px; color: #777; white-space: pre-line; margin-top: 8px; line-height: 1.5; }
    </style>

    <div class="tp-map-filters">${filterHTML}</div>
    <div class="tp-map-container"><img src="${mapUrl}" class="tp-map-img"><div class="tp-dots-layer"></div></div>

    <div class="tp-info-panel">
        <div class="tp-info-flex">
            <img class="tp-res-img" src="" style="display:none">
            <div class="tp-info-text">
                <h3 class="tp-res-title"></h3>
                <div class="tp-info-desc tp-res-desc"></div>
                <div class="tp-info-contacts"><div id="tp-links-box"></div><div class="tp-contacts-extra tp-res-contacts"></div></div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        const root = document.getElementById('tp-map-instance'); const points = ${jsonData};
        const layer = root.querySelector('.tp-dots-layer'); const panel = root.querySelector('.tp-info-panel'); const filters = root.querySelectorAll('.tp-filter');
        function render() {
            layer.innerHTML = ''; const activeTypes = Array.from(filters).filter(f => f.checked).map(f => f.value);
            points.forEach(p => {
                if (!activeTypes.includes(p.type)) return;
                const d = document.createElement('div'); d.className = 'tp-map-dot tp-dot-' + p.type;
                d.style.left = p.left; d.style.top = p.top; d.title = p.name;
                d.onclick = () => {
                    root.querySelectorAll('.tp-map-dot').forEach(el => el.classList.remove('active')); d.classList.add('active');
                    root.querySelector('.tp-res-title').innerText = p.name;
                    root.querySelector('.tp-res-desc').innerText = p.desc;
                    root.querySelector('.tp-res-contacts').innerText = p.contacts || '';
                    const linksBox = root.querySelector('#tp-links-box'); linksBox.innerHTML = '';
                    if(p.site) {
                        const siteLabel = p.site.replace(/^https?:\\/\\//, '').replace(/\\/$/, '');
                        linksBox.innerHTML += '<a href="'+p.site+'" target="_blank" class="tp-contact-link">🌐 '+siteLabel+'</a>';
                    }
                    if(p.phone) {
                        const phoneNum = p.phone.replace(/[^\\d+]/g, '');
                        linksBox.innerHTML += '<a href="tel:'+phoneNum+'" class="tp-contact-link">📞 '+p.phone+'</a>';
                    }
                    const img = root.querySelector('.tp-res-img');
                    if(p.img) { img.src = p.img; img.style.display = 'block'; } else { img.style.display = 'none'; }
                    panel.style.display = 'block'; panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                };
                layer.appendChild(d);
            });
        }
        filters.forEach(f => f.onchange = render); render();
    })();
    <\/script>
</div>`;
        document.getElementById('finalCode').value = template.trim(); document.getElementById('modal').style.display = 'flex';
    }
    renderUI();
</script>
</body>
</html>
