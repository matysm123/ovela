
<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>School Dashboard - Ovela</title>

    <meta name="description" content="School dashboard" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/dashboard.css" />
    <link rel="stylesheet" href="../assets/css/admin.css" >

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.php" class="app-brand-link">
              <img src="../assets/img/ovela-logo.png" alt="Ovela" class="d-inline-block align-middle" style="height:41px;max-height:55px;" />
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Modules</span></li>
            <li class="menu-item" data-view="dashboard">
              <a href="javascript:void(0)" class="menu-link" data-view="dashboard">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate">Dashboard</div>
              </a>
            </li>
            <li class="menu-item" data-view="ecoles">
              <a href="javascript:void(0)" class="menu-link" data-view="ecoles">
                <i class="menu-icon tf-icons bx bx-building-house"></i>
                <div class="text-truncate">Gérer les écoles</div>
              </a>
            </li>
            <li class="menu-item" data-view="enseignants">
              <a href="javascript:void(0)" class="menu-link" data-view="enseignants">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div class="text-truncate">Gérer les enseignants</div>
              </a>
            </li>
            <li class="menu-item" data-view="classes">
              <a href="javascript:void(0)" class="menu-link" data-view="classes">
                <i class="menu-icon tf-icons bx bx-book"></i>
                <div class="text-truncate">Gérer les classes</div>
              </a>
            </li>
            <li class="menu-item" data-view="enfants">
              <a href="javascript:void(0)" class="menu-link" data-view="enfants">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div class="text-truncate">Gérer les enfants</div>
              </a>
            </li>
            <li class="menu-item" data-view="absences">
              <a href="javascript:void(0)" class="menu-link" data-view="absences">
                <i class="menu-icon tf-icons bx bx-calendar-minus"></i>
                <div class="text-truncate">Gérer les absences</div>
              </a>
            </li>
            <!-- existing menu items remain below -->

            <!-- Quick Links to pages -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Quick Links</span></li>
            <li class="menu-item">
              <a href="pages-account-settings-account.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div class="text-truncate">Account Settings</div>
              </a>
            </li>
            <li class="menu-item auth-only">
              <a href="auth-login-basic.php" class="menu-link auth-link">
                <i class="menu-icon tf-icons bx bx-log-in"></i>
                <div class="text-truncate">Login</div>
              </a>
            </li>
            <li class="menu-item auth-only">
              <a href="auth-register-basic.php" class="menu-link auth-link">
                <i class="menu-icon tf-icons bx bx-user-plus"></i>
                <div class="text-truncate">Register</div>
              </a>
            </li>
            <li class="menu-item auth-only">
              <a href="auth-forgot-password-basic.php" class="menu-link auth-link">
                <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                <div class="text-truncate">Forgot Password</div>
              </a>
            </li>

            <!-- Removed: Layouts, Apps & Pages, and Components per user request -->
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center me-auto">
                <div class="nav-item d-flex align-items-center">
                  <span class="w-px-22 h-px-22"><i class="icon-base bx bx-search icon-md"></i></span>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none ps-1 ps-sm-2 d-md-block d-none"
                    placeholder="Search..."
                    aria-label="Search..." />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a
                    class="nav-link dropdown-toggle hide-arrow p-0"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="mb-0">John Doe</h6>
                            <small class="text-body-secondary">Admin</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-user icon-md me-3"></i><span>My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-cog icon-md me-3"></i><span>Settings</span>
                      </a>
                    
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a id="logoutBtn" class="dropdown-item" href="javascript:void(0);">
                        <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">

              <!-- Sectioned views -->
              <div class="container-section">
                <section id="view-dashboard" class="view">
                  <!-- School Dashboard (simplified) -->
                  <div class="row g-3">
                <!-- Summary cards -->
                <div class="col-12">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Students</h6>
                            <h3 class="mb-2"><span id="statKids">2,468</span></h3>
                            <small class="text-muted">Enrolled this year</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Teachers</h6>
                            <h3 class="mb-2"><span id="statEns">245</span></h3>
                            <small class="text-muted">Active instructors</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Classes</h6>
                            <h3 class="mb-2"><span id="statClasses">508</span></h3>
                            <small class="text-muted">Total classes</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Schools</h6>
                            <h3 class="mb-2"><span id="statEcoles">0</span></h3>
                            <small class="text-muted">Registered schools</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Main content: Students chart + Teacher list -->
                <div class="col-12 col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h5 class="card-title">Students</h5>
                      <div style="height:280px;">
                        <canvas id="doughnutChart" style="width:100%;height:260px"></canvas>
                      </div>
                      <div class="d-flex justify-content-between mt-3">
                        <small class="text-muted">Boys: </small>
                        <small class="text-muted">Girls: </small>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h5 class="card-title">Teacher List</h5>
                          <div class="table-responsive">
                            <ul id="dashboardTeacherList" class="notif-list" style="margin:0;padding:0;">
                              <!-- teachers rendered here -->
                            </ul>
                          </div>
                    </div>
                  </div>
                </div>

                <!-- Attendance & Earnings -->
                <div class="col-12 col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h5 class="card-title">Attendance</h5>
                      <div id="attendanceChart" style="height:260px;"><!-- chart placeholder --></div>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-lg-6">
                  <div class="card h-100">
                    <div class="card-body">
                      <h5 class="card-title">Earnings</h5>
                      <div id="earningsChart" style="height:260px;"><!-- chart placeholder --></div>
                      <div class="mt-3 text-muted">Received payments / Pending payments</div>
                    </div>
                  </div>
                </div>
                </div>
              </section>

              <section id="view-ecoles" class="view hidden">
                <div class="row">
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h5>Écoles</h5>
                          <button id="btnAddEcole" class="btn btn-success">Ajouter</button>

                        </div>
                        <ul id="schoolList" class="list-unstyled mt-3"></ul>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-8">
                    <div class="card">
                      <div class="card-body" id="schoolDetail">Select a school on the left</div>
                    </div>
                  </div>
                </div>
              </section>

              <section id="view-enseignants" class="view hidden">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <h5>Enseignants</h5>
                             <button id="btnAddEns" class="btn btn-success">Ajouter</button>

                    </div>
                    <ul id="teacherList" class="list-unstyled mt-3"></ul>
                  </div>
                </div>
              </section>

              <section id="view-classes" class="view hidden">
  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between">
        <h5>Classes</h5>
        <button id="btnAddClass" class="btn btn-success">Ajouter</button>
      </div>
      <ul id="classList" class="list-unstyled mt-3"></ul>
      <!-- Add this section to show class students -->
      <div id="classStudentsSection" class="mt-4" style="display:none;">
        <h6>Students in this class:</h6>
        <ul id="childList" class="list-unstyled mt-2"></ul>
      </div>
    </div>
  </div>
</section>

              <section id="view-enfants" class="view hidden">
                <div class="row">
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h5>Enfants</h5>
                                                           <button id="btnAddChild" class="btn btn-success">Ajouter</button>

                        </div>
                        <ul id="allChildList" class="list-unstyled mt-3"></ul>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card">
                      <div class="card-body" id="childProfilePanel">Select a child to view profile</div>
                    </div>
                  </div>
                </div>
              </section>

              <section id="view-absences" class="view hidden">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <h5>Absences</h5>
                            <button id="btnManageAbsence" class="btn btn-success">Manage</button>

                    </div>
                    <ul id="absenceManagementList" class="list-unstyled mt-3"></ul>
                  </div>
                </div>
              </section>

              <section id="view-ecoles" class="view">
                <div class="card">
                  <div class="card-body">
                    <h5>Gérer les écoles</h5>
                    <!-- module content moved here -->
                  </div>
                </div>
              </section>

              <section id="view-enseignants" class="view">
                <div class="card">
                  <div class="card-body">
                    <h5>Gérer les enseignants</h5>
                  </div>
                </div>
              </section>

              <section id="view-classes" class="view">
                <div class="card">
                  <div class="card-body">
                    <h5>Gérer les classes</h5>
                  </div>
                </div>
              </section>

              <section id="view-enfants" class="view">
                <div class="card">
                  <div class="card-body">
                    <h5>Gérer les enfants</h5>
                  </div>
                </div>
              </section>

              <section id="view-absences" class="view">
                <div class="card">
                  <div class="card-body">
                    <h5>Gérer les absences</h5>
                  </div>
                </div>
              </section>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">@ 2025 Ovela</div>
            </footer>
            <!-- / Content -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>

    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>

    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->

    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboard.js"></script>
    <script src="../assets/js/admin.js"></script>
  
    <script>
      // minimal placeholder chart wiring using ApexCharts if available
      document.addEventListener('DOMContentLoaded', function () {
        if (window.Apex) {
          var donutOptions = {
            chart: { type: 'donut', height: 260 },
            series: [205, 170, 93],
            labels: ['Boys', 'Girls']
          };
          var d = document.querySelector('#studentsDonut');
          if (d) new ApexCharts(d, donutOptions).render();

          var areaOptions = {
            chart: { type: 'area', height: 240 },
            colors: ['#187a24ff', '#24b63aff'],
            series: [{ name: 'Attendance', data: [90, 92, 88, 95, 94, 93, 96] }],
            xaxis: { categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] }
          };
          var a = document.querySelector('#attendanceChart');
          if (a) new ApexCharts(a, areaOptions).render();

          var barOptions = {
            chart: { type: 'bar', height: 240 },
            colors: [ '#24b63aff'],
            series: [{ name: 'Earnings', data: [1200, 1500, 900, 1700, 1400, 1800, 2100] }],
            xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul'] }
          };
          var e = document.querySelector('#earningsChart');
          if (e) new ApexCharts(e, barOptions).render();
        }
      });
    </script>

    <script>
      (function(){
        function updateAuthLinks(){
          const showAuth = localStorage.getItem('ovela_logged_out') === '1';
          document.querySelectorAll('.menu-item.auth-only').forEach(function(li){
            li.style.display = showAuth ? '' : 'none';
          });
        }

        const logoutBtn = document.getElementById('logoutBtn');
        if(logoutBtn){
          logoutBtn.addEventListener('click', function(){
            localStorage.setItem('ovela_logged_out','1');
            window.location.href = 'auth-login-basic.php';
          });
        }

        document.querySelectorAll('a.auth-link').forEach(function(a){
          a.addEventListener('click', function(){
            localStorage.removeItem('ovela_logged_out');
          });
        });

        document.addEventListener('DOMContentLoaded', function(){
          try{
            if (window.Menu && document.querySelectorAll('#layout-menu').length) {
              document.querySelectorAll('#layout-menu').forEach(function (el) {
                if (!el.menuInstance) {
                  el.menuInstance = new Menu(el, { orientation: 'vertical', closeChildren: false });
                }
              });
            }
          }catch(e){}
          updateAuthLinks();
        });
      })();
    </script>

    <div id="modals">
      <div id="modalAddEcole" class="modal hidden">
        <div class="modal-card">
        <h3>Ajouter École</h3>
        <div class="form-row">
          <label>Nom</label>
          <input id="inputEcoleNom">
        </div>
        <div class="form-row">
          <label>Adresse</label>
          <input id="inputEcoleAdresse">
        </div>
        <div class="form-row">
          <label>Type</label>
          <select id="inputEcoleType">
            <option>Maternelle</option>
            <option selected>Primaire</option>
            <option>Collège</option>
          </select>
        </div>
        <div class="modal-actions">
          <button class="action-btn" id="saveEcole">Ajouter</button>
          <button class="action-btn ghost" id="cancelEcole">Annuler</button>
        </div>
      </div>
    </div>

      <div id="modalAddEns" class="modal hidden">
        <div class="modal-card">
        <h3>Ajouter Enseignant</h3>
        <div class="form-row">
          <label>Nom</label>
          <input id="inputEnsNom"></div>
        <div class="form-row">
          <label>Prénom</label>
          <input id="inputEnsPrenom">
        </div>
        <div class="form-row">
          <label>Email</label>
          <input id="inputEnsEmail">
        </div>
        <div class="modal-actions">
          <button class="action-btn" id="saveEns">Ajouter</button>
          <button class="action-btn ghost" id="cancelEns">Annuler</button>
        </div>
      </div></div>

      <div id="modalAddClass" class="modal hidden">
        <div class="modal-card">
          <h3>Ajouter Classe</h3>
          <div class="form-row">
            <label>Nom de la classe</label>
            <input id="inputClassNom">
          </div>
          <div class="form-row">
            <label>Niveau</label>
            <input id="inputClassNiveau">
          </div>
          <div class="modal-actions">
            <button class="action-btn" id="saveClass">Ajouter</button>
            <button class="action-btn ghost" id="cancelClass">Annuler</button>
          </div>
        </div>
      </div>

      <div id="modalAddChild" class="modal hidden">
        <div class="modal-card">
        <h3>Ajouter Enfant</h3>
        <div class="form-row">
          <label>École</label>
          <select id="selectChildSchool"></select></div>
        <div class="form-row">
          <label>Classe</label>
          <select id="selectChildClass"></select></div>
        <div class="form-row">
          <label>Nom</label>
          <input id="inputChildNom"></div>
        <div class="form-row">
          <label>Prénom</label>
          <input id="inputChildPrenom">
        </div>
        <div class="form-row">
          <label>Genre</label>
          <select id="inputChildGender">
            <option value="unknown" selected>Non defini</option>
            <option value="male">Garcon</option>
            <option value="female">Fille</option>
            <option value="other">Autre</option>
          </select>
        </div>
        <div class="form-row">
          <label>Date de naissance</label>
          <input id="inputChildDate" type="date">
        </div>
        <div class="form-row">
          <label>Niveau scolaire</label>
          <input id="inputChildNiveau">
        </div>
        <div class="form-row">
          <label>Email</label>
          <input id="inputChildEmail" type="email">
        </div>
        <div class="form-row">
          <label>Mot de passe</label>
          <input id="inputChildPass" type="password">
        </div>
        <div class="modal-actions">
          <button class="action-btn" id="saveChild">Ajouter</button>
          <button class="action-btn ghost" id="cancelChild">Annuler</button>
        </div>
      </div></div>

      <div id="modalManageAbsence" class="modal hidden">
        <div class="modal-card">
          <h3>Gérer les Absences</h3>
          <p class="small muted">Sélectionnez une classe pour enregistrer les absences des enfants.</p>
          <hr>
          <div class="modal-actions">
            <button class="action-btn ghost" id="cancelManageAbsence">Fermer</button>
          </div>
        </div>
      </div>

      <div id="absenceDetailsModal" class="modal hidden">
        <div class="modal-card">
          <h3>Historique des Absences - <span id="absenceDetailsTitle" style="color:#d49b2a"></span></h3>
          <div id="absenceDetailsBody" style="margin:16px 0;padding:12px;background:rgba(0,0,0,0.02);border-radius:4px"></div>
          <hr>
          <div class="modal-actions">
            <button class="action-btn ghost" id="closeAbsenceDetails">Fermer</button>
          </div>
        </div>
      </div>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
