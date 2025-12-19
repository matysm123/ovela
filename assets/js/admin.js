document.addEventListener('DOMContentLoaded', () => {
  // Helper to get elements by ID
  const getEl = (id) => document.getElementById(id);

  // Admin data (static for now, could be fetched from session)
  const adminUser = {
    id: 1,
    lastName: "Ellatifi",
    firstName: "Abderrahman",
    email: "admin@ovela.com"
  };

  if (getEl('adminName')) {
    getEl('adminName').textContent = `${adminUser.firstName} ${adminUser.lastName}`;
  }

  // --- API HELPER ---
  const API_BASE = 'http://localhost/ovelaphp/api/crud'; // Adjust if needed

  async function fetchAPI(endpoint, method = 'GET', data = null) {
    const options = {
      method,
      headers: {
        'Content-Type': 'application/json'
      }
    };
    if (data) options.body = JSON.stringify(data);

    try {
      const res = await fetch(`${API_BASE}/${endpoint}`, options);
      if (!res.ok) {
        const errData = await res.json().catch(() => ({}));
        throw new Error(errData.error || `Request failed: ${res.status}`);
      }
      return await res.json();
    } catch (err) {
      console.error(err);
      // Optional: show toast or alert
      alert(`Error: ${err.message}`);
      throw err;
    }
  }

  // --- STATE ---
  // We will fetch fresh data often, but keep some state for UI selection
  let currentSchool = null;
  let currentClass = null;

  // Chart management
  const chartInstances = { doughnut: null, smallDonut: null };

  // --- NAVIGATION ---

  const menuItems = document.querySelectorAll('.menu-item[data-view]');
  const views = document.querySelectorAll('.view');

  menuItems.forEach(item => {
    item.addEventListener('click', (e) => {
      e.preventDefault();
      const targetView = item.getAttribute('data-view');
      changeView(targetView);
    });
  });

  function changeView(viewId) {
    // Hide all views
    views.forEach(v => {
      v.classList.add('hidden');
      v.style.display = 'none';
    });

    // Show target
    const target = getEl(`view-${viewId}`);
    if (target) {
      target.classList.remove('hidden');
      target.style.display = 'block';
    }

    // Update active menu
    menuItems.forEach(item => {
      if (item.getAttribute('data-view') === viewId) item.classList.add('active');
      else item.classList.remove('active');
    });

    // Refresh charts if dashboard
    if (viewId === 'dashboard') {
      updateCharts();
      loadAllStudentsForDashboard();
    }
  }

  // Expose to window if needed by other scripts? 
  // For now local is fine, but we used it in selectClass.
  window.changeView = changeView;

  // --- INITIALIZATION ---
  init();

  async function init() {
    setupChart();
    await loadStats(); // New stats fetch
    await loadSchools();
    await loadAllStudentsForDashboard();
    setupModalHandlers();
  }

  // --- STATS ---
  async function loadStats() {
    try {
      const stats = await fetchAPI('stats.php');
      if (getEl('statEcoles')) getEl('statEcoles').textContent = stats.schools;
      if (getEl('statEns')) getEl('statEns').textContent = stats.teachers;
      if (getEl('statClasses')) getEl('statClasses').textContent = stats.classes;
      if (getEl('statKids')) getEl('statKids').textContent = stats.students;
    } catch (e) {
      console.error("Failed to load stats", e);
    }
  }

  // --- CHARTS ---
  // (Simplified from original, re-fetching data logic needed)
  function setupChart() {
    const chartCanvas = getEl('doughnutChart');
    if (!chartCanvas || typeof Chart === 'undefined') return;

    if (!chartInstances.doughnut) {
      chartInstances.doughnut = new Chart(chartCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: ['Garçons', 'Filles'],
          datasets: [{
            data: [0, 0],
            backgroundColor: ['#187a24ff', '#24b63aff']
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '60%',
          plugins: { legend: { position: 'bottom' } }
        }
      });
    }
    // Small donut if exists
    const smallCanvas = getEl('smallDonut');
    if (smallCanvas && !chartInstances.smallDonut) {
      chartInstances.smallDonut = new Chart(smallCanvas.getContext('2d'), {
        type: 'doughnut',
        data: { labels: ['A', 'B'], datasets: [{ data: [1, 1], backgroundColor: ['#187a24ff', '#24b63aff'] }] },
        options: { cutout: '70%', plugins: { legend: { display: false } } }
      });
    }
  }

  async function updateCharts() {
    if (!chartInstances.doughnut) return;

    try {
      // We need all children to calculate gender stats.
      // For efficiency, maybe create a dedicated stats endpoint later.
      // For now, fetch all students (could be heavy) or just rely on what we have.
      // Let's fetch all students across all schools/classes.
      // Or simpler: fetch all students endpoint if we made one.
      // We made `students.php?class_id=...` or all.
      const allStudents = await fetchAPI('students.php');
      const boyCount = allStudents.filter(k => k.gender === 'male').length;
      const girlCount = allStudents.filter(k => k.gender === 'female').length;

      chartInstances.doughnut.data.datasets[0].data = [boyCount, girlCount];
      chartInstances.doughnut.update();
    } catch (e) {
      console.error("Chart update failed", e);
    }
  }

  // --- SCHOOLS ---

  async function loadSchools() {
    try {
      const schools = await fetchAPI('schools.php');
      displaySchoolList(schools);
    } catch (e) { console.error(e); }
  }

  function displaySchoolList(schools) {
    const listEl = getEl('schoolList');
    if (!listEl) return;
    listEl.innerHTML = '';

    if (schools.length === 0) {
      listEl.innerHTML = '<div class="small muted">No schools yet. Add one!</div>';
      return;
    }

    schools.forEach((school) => {
      const item = document.createElement('li');
      item.className = 'notif-item';
      item.innerHTML = `
        <div class="notif-dot"></div>
        <div class="notif-text">
          <strong>${school.name}</strong>
          <div class="small muted">Type: ${school.type}</div>
          <div class="small muted">Address: ${school.address}</div>
        </div>
        <div style="margin-left:auto;display:flex;gap:8px">
          <button class="action-btn open-btn">Open</button>
          <button class="action-btn ghost del-btn">Delete</button>
        </div>
      `;

      item.querySelector('.open-btn').addEventListener('click', () => selectSchool(school));
      item.querySelector('.del-btn').addEventListener('click', async (e) => {
        e.stopPropagation();
        if (confirm('Delete this school?')) {
          await deleteSchool(school.id);
        }
      });
      item.addEventListener('click', () => selectSchool(school));
      listEl.appendChild(item);
    });
  }

  async function selectSchool(school) {
    currentSchool = school;
    currentClass = null; // reset class selection
    displaySchoolDetails(school);
    await loadTeachers(school.id);
    await loadClasses(school.id);

    // Clear student/absence lists as class is not selected
    const studentListEl = getEl('childList');
    if (studentListEl) studentListEl.innerHTML = '<div class="small muted">Select a class</div>';

    const absenceListEl = getEl('absenceManagementList');
    if (absenceListEl) absenceListEl.innerHTML = '<div class="small muted">Select a class</div>';
  }

  function displaySchoolDetails(school) {
    const detailsEl = getEl('schoolDetail');
    if (!detailsEl) return;

    detailsEl.innerHTML = `
      <h4>${school.name}</h4>
      <p class="small muted">
        Address: ${school.address || '-'}<br>
        Type: ${school.type || '-'}<br>
        ID: ${school.id}
      </p>
      <hr>
      <div id="schoolStats" class="small">Loading stats...</div>
    `;

    // Async load stats if needed, or just leave basic info
    // For now, we can update stats after fetching teachers/classes
  }

  async function deleteSchool(id) {
    await fetchAPI(`schools.php?id=${id}`, 'DELETE');
    if (currentSchool && currentSchool.id === id) {
      currentSchool = null;
      currentClass = null;
      getEl('schoolDetail').innerHTML = 'Select a school';
    }
    await loadSchools();
    await loadAllStudentsForDashboard();
    updateCharts();
  }

  async function createSchool(name, addr, type) {
    await fetchAPI('schools.php', 'POST', { name, addr, type });
    await loadSchools();
  }

  // --- TEACHERS ---

  async function loadTeachers(schoolId) {
    const listEl = getEl('teacherList');
    if (!listEl) return;
    listEl.innerHTML = '<div class="small muted">Loading...</div>';

    try {
      const teachers = await fetchAPI(`teachers.php?school_id=${schoolId}`);
      listEl.innerHTML = '';
      if (teachers.length === 0) {
        listEl.innerHTML = '<div class="small muted">No teachers</div>';
        return;
      }

      teachers.forEach((teacher) => {
        const item = document.createElement('li');
        item.className = 'notif-item';
        item.innerHTML = `
                <div class="notif-dot"></div>
                <div class="notif-text">
                ${teacher.first_name} ${teacher.last_name}
                <div class="small muted">${teacher.email || '-'} • ${teacher.id}</div>
                </div>
                <div style="margin-left:auto">
                <button class="action-btn ghost del-btn">Delete</button>
                </div>
            `;
        item.querySelector('.del-btn').addEventListener('click', async (e) => {
          e.stopPropagation();
          if (confirm('Delete teacher?')) {
            await fetchAPI(`teachers.php?id=${teacher.id}`, 'DELETE');
            loadTeachers(schoolId);
          }
        });
        listEl.appendChild(item);
      });
    } catch (e) {
      listEl.innerHTML = '<div class="small muted error">Failed to load</div>';
    }
  }

  async function createTeacher(firstName, lastName, email) {
    if (!currentSchool) return;
    await fetchAPI('teachers.php', 'POST', {
      school_id: currentSchool.id,
      first_name: firstName,
      last_name: lastName,
      email: email
    });
    await loadTeachers(currentSchool.id);
  }

  // --- CLASSES ---

  async function loadClasses(schoolId) {
    const listEl = getEl('classList');
    if (!listEl) return;
    listEl.innerHTML = '<div class="small muted">Loading...</div>';

    try {
      const classes = await fetchAPI(`classes.php?school_id=${schoolId}`);
      listEl.innerHTML = '';
      if (classes.length === 0) {
        listEl.innerHTML = '<div class="small muted">No classes</div>';
        return;
      }

      classes.forEach((cls) => {
        const item = document.createElement('li');
        item.className = 'notif-item';
        item.innerHTML = `
                <div class="notif-dot"></div>
                <div class="notif-text">
                    <strong>${cls.name}</strong>
                    <div class="small muted">Level: ${cls.level || '-'} • ${cls.id}</div>
                </div>
                <div style="margin-left:auto;display:flex;gap:8px">
                    <button class="action-btn view-btn">View</button>
                    <button class="action-btn ghost del-btn">Delete</button>
                </div>
              `;

        item.querySelector('.view-btn').addEventListener('click', (e) => {
          e.stopPropagation();
          selectClass(cls);
        });
        item.querySelector('.del-btn').addEventListener('click', async (e) => {
          e.stopPropagation();
          if (confirm('Delete class?')) {
            await fetchAPI(`classes.php?id=${cls.id}`, 'DELETE');
            loadClasses(schoolId);
            if (currentClass && currentClass.id === cls.id) {
              currentClass = null;
              getEl('classStudentsSection').style.display = 'none';
            }
            await loadAllStudentsForDashboard(); // updates dashboard count
            updateCharts();
          }
        });

        listEl.appendChild(item);
      });
    } catch (e) {
      listEl.innerHTML = '<div class="small muted error">Failed to load classes</div>';
    }
  }

  async function createClass(name, level) {
    if (!currentSchool) return;
    await fetchAPI('classes.php', 'POST', {
      school_id: currentSchool.id,
      name: name,
      level: level
    });
    await loadClasses(currentSchool.id);
  }

  async function selectClass(cls) {
    currentClass = cls;
    // UI switch to class view if needed
    // If there's a function to switch tabs/views (changeView from original code), call it
    if (typeof changeView === 'function') changeView('classes');

    // Load Students for this class
    await loadClassStudents(cls.id);
  }

  // --- STUDENTS ---

  async function loadClassStudents(classId) {
    const listEl = getEl('childList');
    const sectionEl = getEl('classStudentsSection');
    if (sectionEl) sectionEl.style.display = 'block';
    if (!listEl) return;

    listEl.innerHTML = '<div class="small muted">Loading students...</div>';

    try {
      const students = await fetchAPI(`students.php?class_id=${classId}`);
      listEl.innerHTML = '';

      if (students.length === 0) {
        listEl.innerHTML = '<div class="small muted">No students in this class</div>';
        return;
      }

      students.forEach((student) => {
        const item = document.createElement('li');
        item.className = 'notif-item';
        item.innerHTML = `
                <div class="notif-dot"></div>
                <div class="notif-text">
                    <strong>${student.first_name} ${student.last_name}</strong>
                    <div class="small muted">${student.gender} • ${student.email || '-'}</div>
                </div>
                <div style="margin-left:auto;display:flex;gap:6px;align-items:center">
                    <button class="action-btn pres-btn" title="Mark Present">P</button>
                    <button class="action-btn late-btn" title="Mark Late">R</button>
                    <button class="action-btn ghost abs-btn" title="Mark Absent">A</button>
                    <button class="action-btn ghost del-btn" title="Delete Student">Delete</button>
                </div>
              `;

        // Attendance Handlers
        item.querySelector('.pres-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Present'); });
        item.querySelector('.late-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Late'); });
        item.querySelector('.abs-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Absent'); });

        item.querySelector('.del-btn').addEventListener('click', async (e) => {
          e.stopPropagation();
          if (confirm('Delete student?')) {
            await fetchAPI(`students.php?id=${student.id}`, 'DELETE');
            loadClassStudents(classId);
            loadAllStudentsForDashboard();
            updateCharts();
          }
        });

        listEl.appendChild(item);
      });

      // Also load absence list for this class
      loadAbsenceList(students);

    } catch (e) {
      listEl.innerHTML = '<div class="small muted error">Failed to load students</div>';
    }
  }

  async function createStudent(firstName, lastName, gender, email, birthDate, schoolLevel) {
    if (!currentClass) return;
    await fetchAPI('students.php', 'POST', {
      class_id: currentClass.id,
      first_name: firstName,
      last_name: lastName,
      gender: gender,
      email: email,
      birth_date: birthDate,
      school_level: schoolLevel
    });
    await loadClassStudents(currentClass.id);
    await loadAllStudentsForDashboard();
    updateCharts();
  }

  // --- ATTENDANCE ---

  async function markAttendance(studentId, status) {
    const today = new Date().toISOString().split('T')[0];
    const timeStr = new Date().toTimeString().slice(0, 5);

    await fetchAPI('attendance.php', 'POST', {
      student_id: studentId,
      date: today,
      status: status,
      arrival_time: (status === 'Present' || status === 'Late') ? timeStr : null
    });

    alert(`Marked ${status}`);
    // Refresh dashboard to show new stats
    loadAllStudentsForDashboard();
  }

  function loadAbsenceList(students) {
    const listEl = getEl('absenceManagementList');
    if (!listEl) return;
    listEl.innerHTML = '';

    if (!students || students.length === 0) {
      listEl.innerHTML = '<div class="small muted">No students</div>';
      return;
    }

    // We should probably fetch attendance counts for these students. 
    // For simplicity/performance now, we will just list them.
    // Ideally, we'd fetch attendance stats per student.

    students.forEach(student => {
      const item = document.createElement('li');
      item.className = 'notif-item';
      item.innerHTML = `
            <div class="notif-dot"></div>
            <div class="notif-text">
                <strong>${student.first_name} ${student.last_name}</strong>
                <div class="small muted">Mark usage here</div>
            </div>
            <div class="item-actions">
              <button class="action-btn pres-btn">P</button>
              <button class="action-btn late-btn">R</button>
              <button class="action-btn abs-btn">A</button>
            </div>
          `;

      item.querySelector('.pres-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Present'); });
      item.querySelector('.late-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Late'); });
      item.querySelector('.abs-btn').addEventListener('click', (e) => { e.stopPropagation(); markAttendance(student.id, 'Absent'); });

      listEl.appendChild(item);
    });
  }

  // --- DASHBOARD & ALL STUDENTS ---

  async function loadAllStudentsForDashboard() {
    // "All" students could be huge. Use cautiously.
    const listEl = getEl('tableauBody'); // Main dashboard table
    const allListEl = getEl('allChildList'); // "All Students" side list

    try {
      const students = await fetchAPI('students.php');

      // Update Charts
      updateCharts();

      // Update Dashboard Table
      if (listEl) {
        listEl.innerHTML = '';
        if (students.length === 0) {
          listEl.innerHTML = `<tr><td colspan="4" class="small muted" style="padding:12px">No students registered.</td></tr>`;
        } else {
          students.forEach(student => {
            // Fetch specific stats? Getting heavier. 
            // For now, show placeholders or simple data.
            const row = document.createElement('tr');
            row.innerHTML = `
                        <td style="padding:10px;border-bottom:1px solid rgba(0,0,0,0.04)">
                            ${student.first_name} ${student.last_name} 
                            <div class="small muted">${student.id}</div>
                        </td>
                        <td style="padding:10px">-</td>
                        <td style="padding:10px">-</td>
                        <td style="padding:10px">-</td>`;
            listEl.appendChild(row);
          });
        }
      }

      // Update All Students List
      if (allListEl) {
        allListEl.innerHTML = '';
        students.forEach(student => {
          const item = document.createElement('li');
          item.className = 'notif-item';
          item.innerHTML = `
                    <div class="notif-dot"></div>
                    <div class="notif-text">
                        <strong>${student.first_name} ${student.last_name}</strong>
                        <div class="small muted">${student.school_level || '-'}</div>
                    </div>
                  `;
          // On click show profile?
          allListEl.appendChild(item);
        });
      }

    } catch (e) {
      console.error("Dashboard load error", e);
    }
  }

  // --- MODALS ---

  function showModal(id) {
    const el = getEl(id);
    if (el) {
      el.classList.remove('hidden');
      el.style.display = 'grid';
    }
  }

  function closeModal(id) {
    const el = getEl(id);
    if (el) {
      el.classList.add('hidden');
      el.style.display = 'none';
    }
  }

  function setupModalHandlers() {
    // Add School
    getEl('btnAddEcole')?.addEventListener('click', () => showModal('modalAddEcole'));
    getEl('cancelEcole')?.addEventListener('click', () => closeModal('modalAddEcole'));
    getEl('saveEcole')?.addEventListener('click', () => {
      const name = getEl('inputEcoleNom').value.trim();
      const addr = getEl('inputEcoleAdresse').value.trim();
      const type = getEl('inputEcoleType').value;
      if (name && addr) {
        createSchool(name, addr, type);
        closeModal('modalAddEcole');
        getEl('inputEcoleNom').value = '';
        getEl('inputEcoleAdresse').value = '';
      }
    });

    // Add Teacher
    getEl('btnAddEns')?.addEventListener('click', () => {
      if (!currentSchool) return alert('Select a school first');
      showModal('modalAddEns');
    });
    getEl('cancelEns')?.addEventListener('click', () => closeModal('modalAddEns'));
    getEl('saveEns')?.addEventListener('click', () => {
      const name = getEl('inputEnsNom').value.trim();
      const fname = getEl('inputEnsPrenom').value.trim();
      const email = getEl('inputEnsEmail').value.trim();
      if (name && fname && email) {
        createTeacher(fname, name, email);
        closeModal('modalAddEns');
        getEl('inputEnsNom').value = '';
        getEl('inputEnsPrenom').value = '';
        getEl('inputEnsEmail').value = '';
      }
    });

    // Add Class
    getEl('btnAddClass')?.addEventListener('click', () => {
      if (!currentSchool) return alert('Select a school first');
      showModal('modalAddClass');
    });
    getEl('cancelClass')?.addEventListener('click', () => closeModal('modalAddClass'));
    getEl('saveClass')?.addEventListener('click', () => {
      const name = getEl('inputClassNom').value.trim();
      const level = getEl('inputClassNiveau').value.trim();
      if (name) {
        createClass(name, level);
        closeModal('modalAddClass');
        getEl('inputClassNom').value = '';
        getEl('inputClassNiveau').value = '';
      }
    });

    // Add Student
    getEl('btnAddChild')?.addEventListener('click', async () => {
      const schoolSelect = getEl('selectChildSchool');
      const classSelect = getEl('selectChildClass');
      showModal('modalAddChild');

      // Populate schools
      schoolSelect.innerHTML = '<option value="">Select School</option>';
      try {
        const schools = await fetchAPI('schools.php');
        schools.forEach(s => {
          const opt = document.createElement('option');
          opt.value = s.id;
          opt.textContent = s.name;
          schoolSelect.appendChild(opt);
        });
      } catch (e) { }

      // Handle school change to populate classes
      schoolSelect.onchange = async () => {
        classSelect.innerHTML = '<option value="">Loading...</option>';
        if (!schoolSelect.value) {
          classSelect.innerHTML = '';
          return;
        }
        try {
          const classes = await fetchAPI(`classes.php?school_id=${schoolSelect.value}`);
          classSelect.innerHTML = '';
          classes.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = c.name;
            classSelect.appendChild(opt);
          });
        } catch (e) { }
      };

      // If currentSchool/Class is selected, pre-select them
      if (currentSchool) {
        schoolSelect.value = currentSchool.id;
        schoolSelect.dispatchEvent(new Event('change'));
        // wait a bit for classes to load? or manual load
        // slightly hacky but works for now. Better to await above logic.
        setTimeout(() => {
          if (currentClass) classSelect.value = currentClass.id;
        }, 500);
      }
    });

    getEl('cancelChild')?.addEventListener('click', () => closeModal('modalAddChild'));
    getEl('saveChild')?.addEventListener('click', async () => {
      // We reused createStudent but that required `currentClass` to be set.
      // Here we might be adding a student from a global context.
      // We should adjust createStudent or just call API directly here.

      const schoolId = getEl('selectChildSchool').value;
      const classId = getEl('selectChildClass').value;
      const name = getEl('inputChildNom').value.trim();
      const fname = getEl('inputChildPrenom').value.trim();
      const gender = getEl('inputChildGender').value;
      const dob = getEl('inputChildDate').value;
      const level = getEl('inputChildNiveau').value;
      const email = getEl('inputChildEmail').value;

      if (classId && name && fname) {
        await fetchAPI('students.php', 'POST', {
          class_id: classId,
          first_name: fname,
          last_name: name,
          gender: gender,
          email: email,
          birth_date: dob,
          school_level: level
        });
        closeModal('modalAddChild');
        // Refresh if we are viewing that class
        if (currentClass && currentClass.id === classId) {
          loadClassStudents(classId);
        }
        loadAllStudentsForDashboard();
        updateCharts();

        // Clear inputs
        getEl('inputChildNom').value = '';
        getEl('inputChildPrenom').value = '';
      }
    });

    // Manage Absence (Info Modal)
    getEl('btnManageAbsence')?.addEventListener('click', () => {
      showModal('modalManageAbsence');
    });
    getEl('cancelManageAbsence')?.addEventListener('click', () => closeModal('modalManageAbsence'));

  }

});
