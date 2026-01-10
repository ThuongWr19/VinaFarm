
function switchView(mode) {
    const cardView = document.getElementById('view-card');
    const tableView = document.getElementById('view-table');
    const btnCard = document.getElementById('btn-card');
    const btnTable = document.getElementById('btn-table');

    if (mode === 'card') {
        if(cardView) cardView.style.display = '';
        if(tableView) tableView.style.display = 'none';
        if(btnCard) btnCard.classList.add('active');
        if(btnTable) btnTable.classList.remove('active');
        localStorage.setItem('viewMode', 'card');
    } else {
        if(cardView) cardView.style.display = 'none';
        if(tableView) tableView.style.display = 'block';
        if(btnCard) btnCard.classList.remove('active');
        if(btnTable) btnTable.classList.add('active');
        localStorage.setItem('viewMode', 'table');
    }
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if(modal) modal.classList.add('show');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if(modal) modal.classList.remove('show');
}

window.onclick = function(event) {
    if (event.target.classList.contains('overlay-css')) {
        event.target.classList.remove('show');
    }
}

let formToSubmit = null;

function showGlobalConfirm(event, message) {
    event.preventDefault(); 
    formToSubmit = event.target; 
    const msgBox = document.getElementById('global-confirm-msg');
    if(msgBox) msgBox.innerText = message;
    openModal('modal-global-confirm');
}

function submitGlobalForm() {
    if (formToSubmit) {
        formToSubmit.submit();
    }
}

function closeGlobalConfirm() {
    closeModal('modal-global-confirm');
    formToSubmit = null;
}

function addTableRow(containerId, rowClass) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const parent = container.tagName === 'TABLE' ? (container.querySelector('tbody') || container) : container;
    
    const templateRow = parent.querySelector(`.${rowClass}`);
    if (!templateRow) return;
    
    const newRow = templateRow.cloneNode(true);
    
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
    newRow.querySelectorAll('.goiY').forEach(el => el.innerText = ''); 
    
    parent.appendChild(newRow);
}

function removeTableRow(btn, rowClass) {
    const row = btn.closest(`.${rowClass}`);
    const parent = row.parentElement;
    
    if (parent.querySelectorAll(`.${rowClass}`).length > 1) {
        row.remove();
    } else {
        alert("Phải có ít nhất 1 dòng dữ liệu!");
    }
}