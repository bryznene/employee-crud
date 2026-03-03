const API = 'api.php';
let editingId = null;

document.addEventListener('DOMContentLoaded', () => {
  loadDropdowns();
  loadEmployees();
  document.getElementById('f_hire_date').value = new Date().toISOString().slice(0,10);
});

async function loadEmployees() {
  const res  = await fetch(API);
  const json = await res.json();
  const tbody = document.getElementById('tbody');
  if (!json.data || !json.data.length) {
    tbody.innerHTML = '<tr><td colspan="8" class="empty">No employees found.</td></tr>';
    return;
  }
  tbody.innerHTML = json.data.map(e => `
    <tr>
      <td class="td-id">#${e.id}</td>
      <td class="td-name">${e.first_name} ${e.last_name}</td>
      <td class="td-email">${e.email}</td>
      <td><span class="chip chip-dept">${e.department_name}</span></td>
      <td><span class="chip chip-pos">${e.position_title}</span></td>
      <td><span class="chip chip-${e.project_status}">${e.project_name}</span></td>
      <td style="font-size:.78rem;color:var(--muted)">${e.hire_date}</td>
      <td class="actions">
        <button class="btn btn-edit"   onclick="editEmployee(${e.id})">Edit</button>
        <button class="btn btn-danger" onclick="deleteEmployee(${e.id})">Delete</button>
      </td>
    </tr>`).join('');
}

async function loadDropdowns() {
  const res  = await fetch(`${API}?dropdowns=1`);
  const json = await res.json();
  if (!json.data) return;
  populate('f_department_id', json.data.departments, 'name');
  populate('f_position_id',   json.data.positions,   'title');
  populate('f_project_id',    json.data.projects,    'name');
}

function populate(selectId, rows, labelField) {
  const el = document.getElementById(selectId);
  rows.forEach(r => {
    const opt = document.createElement('option');
    opt.value = r.id;
    opt.textContent = r[labelField];
    el.appendChild(opt);
  });
}

function openModal(data = null) {
  editingId = data ? data.id : null;
  document.getElementById('modal-title').textContent = data ? 'Edit Employee' : 'Add Employee';
  document.getElementById('f_first_name').value    = data?.first_name    || '';
  document.getElementById('f_last_name').value     = data?.last_name     || '';
  document.getElementById('f_email').value         = data?.email         || '';
  document.getElementById('f_phone').value         = data?.phone         || '';
  document.getElementById('f_hire_date').value     = data?.hire_date     || new Date().toISOString().slice(0,10);
  document.getElementById('f_department_id').value = data?.department_id || '';
  document.getElementById('f_position_id').value   = data?.position_id   || '';
  document.getElementById('f_project_id').value    = data?.project_id    || '';
  document.getElementById('overlay').classList.add('open');
}

function closeModal() {
  document.getElementById('overlay').classList.remove('open');
  editingId = null;
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('overlay').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
  });
});

async function saveEmployee() {
  const payload = {
    first_name:    document.getElementById('f_first_name').value.trim(),
    last_name:     document.getElementById('f_last_name').value.trim(),
    email:         document.getElementById('f_email').value.trim(),
    phone:         document.getElementById('f_phone').value.trim(),
    hire_date:     document.getElementById('f_hire_date').value,
    department_id: document.getElementById('f_department_id').value,
    position_id:   document.getElementById('f_position_id').value,
    project_id:    document.getElementById('f_project_id').value,
  };
  const url    = editingId ? `${API}?id=${editingId}` : API;
  const method = editingId ? 'PUT' : 'POST';
  try {
    const res  = await fetch(url, { method, headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload) });
    const json = await res.json();
    if (json.error) throw new Error(json.error);
    toast(editingId ? 'Employee updated ✓' : 'Employee created ✓', 'success');
    closeModal();
    loadEmployees();
  } catch (err) {
    toast(err.message, 'error');
  }
}

async function editEmployee(id) {
  const res  = await fetch(`${API}?id=${id}`);
  const json = await res.json();
  if (json.data) openModal(json.data);
}

async function deleteEmployee(id) {
  if (!confirm('Delete this employee?')) return;
  const res  = await fetch(`${API}?id=${id}`, { method: 'DELETE' });
  const json = await res.json();
  if (json.error) { toast(json.error, 'error'); return; }
  toast('Employee deleted', 'success');
  loadEmployees();
}

function toast(msg, type = 'success') {
  const el   = document.getElementById('toast');
  const icon = document.getElementById('toast-icon');
  document.getElementById('toast-msg').textContent = msg;
  icon.textContent = type === 'success' ? '✓' : '✗';
  el.className = `show ${type}`;
  setTimeout(() => el.classList.remove('show'), 3000);
}