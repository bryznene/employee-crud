<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employee CRUD System</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>

<header>
  <h1>Employee <span>CRUD</span></h1>
  <div class="db-badge">company_db · MySQL + PDO</div>
</header>

<main>
  <div class="schema-row">
    <div class="fk-badge"><span class="tbl main">employees</span><span class="arrow">→ FK →</span><span class="tbl ref">departments</span></div>
    <div class="fk-badge"><span class="tbl main">employees</span><span class="arrow">→ FK →</span><span class="tbl ref">positions</span></div>
    <div class="fk-badge"><span class="tbl main">employees</span><span class="arrow">→ FK →</span><span class="tbl ref">projects</span></div>
  </div>

  <div class="toolbar">
    <h2>All Employees</h2>
    <button class="btn btn-primary" onclick="openModal()">＋ Add Employee</button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th>
          <th>Department (FK1)</th><th>Position (FK2)</th>
          <th>Project (FK3)</th><th>Hired</th><th>Actions</th>
        </tr>
      </thead>
      <tbody id="tbody">
        <tr><td colspan="8" class="empty">Loading…</td></tr>
      </tbody>
    </table>
  </div>
</main>

<!-- Modal -->
<div class="overlay" id="overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 id="modal-title">Add Employee</h3>
      <button class="modal-close" onclick="closeModal()">×</button>
    </div>
    <div class="form-grid">
      <div><label>First Name *</label><input id="f_first_name" type="text" placeholder="Alice"/></div>
      <div><label>Last Name *</label><input id="f_last_name" type="text" placeholder="Johnson"/></div>
      <div class="form-full"><label>Email *</label><input id="f_email" type="email" placeholder="alice@company.com"/></div>
      <div><label>Phone</label><input id="f_phone" type="text" placeholder="555-0101"/></div>
      <div><label>Hire Date</label><input id="f_hire_date" type="date"/></div>
      <div><label>Department (FK 1) *</label><select id="f_department_id"><option value="">— select —</option></select></div>
      <div><label>Position (FK 2) *</label><select id="f_position_id"><option value="">— select —</option></select></div>
      <div><label>Project (FK 3) *</label><select id="f_project_id"><option value="">— select —</option></select></div>
    </div>
    <div class="form-actions">
      <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
      <button class="btn btn-primary" onclick="saveEmployee()">Save Employee</button>
    </div>
  </div>
</div>

<div id="toast"><span class="icon" id="toast-icon"></span><span id="toast-msg"></span></div>

<script src="js/app.js"></script>
</body>
</html>