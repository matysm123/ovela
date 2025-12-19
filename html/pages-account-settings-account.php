<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <title>Account Settings - Ovela</title>

    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/dashboard.css" />
    <link rel="stylesheet" href="../assets/css/admin.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
  </head>
  <body>
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu (copied from index.html) -->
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

            <li class="menu-header small text-uppercase"><span class="menu-header-text">Quick Link</span></li>
            <li class="menu-item">
              <a href="pages-account-settings-account.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div class="text-truncate">Account Settings</div>
              </a>
        
          </ul>
        </aside>

        <div class="layout-page">
          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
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

              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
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
                      <a class="dropdown-item" href="pages-account-settings-account.php">
                        <i class="icon-base bx bx-cog icon-md me-3"></i><span>Settings</span>
                      </a>
                    </li>
                    <li>
                    
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a id="logoutBtn" class="dropdown-item" href="javascript:void(0);">
                        <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>

          <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4">Account Settings</h4>

              <div class="row">
                <div class="col-md-4">
                  <div class="card"><div class="card-body text-center"><img id="avatarPreview" src="../assets/img/avatars/1.png" class="rounded-circle mb-3" width="120"/><h5 id="displayName">Your Name</h5><input id="avatarInput" type="file" accept="image/*" class="form-control mt-2"/><button id="saveAvatarBtn" class="btn btn-sm btn-primary mt-2">Save Avatar</button></div></div>
                </div>
                <div class="col-md-8">
                    <div class="card mb-4"><div class="card-body"><form id="accountForm"><div class="mb-3"><label for="name">Full name</label><input id="name" class="form-control"/></div><div class="mb-3"><label for="email">Email</label><input id="email" class="form-control"/></div><div class="mb-3"><label for="phone">Phone</label><input id="phone" class="form-control"/></div><div class="d-flex gap-2"><button type="button" id="saveBtn" class="btn btn-primary">Save changes</button><button type="button" id="resetBtn" class="btn btn-outline-secondary">Reset</button></div></form></div></div>
                </div>
              </div>
            </div>
            <footer class="content-footer footer bg-footer-theme"><div class="container-xxl">@ 2025 Ovela</div></footer>
          </div>
        </div>
      </div>
    </div>

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/dashboard.js"></script>
    <script src="../assets/js/admin.js"></script>

    <script>
      (function(){
        const KEY='ovela_account';
        const avatarInput=document.getElementById('avatarInput');
        const avatarPreview=document.getElementById('avatarPreview');
        const nameEl=document.getElementById('name');
        const emailEl=document.getElementById('email');
        const phoneEl=document.getElementById('phone');
        const displayName=document.getElementById('displayName');
        const saveBtn=document.getElementById('saveBtn');
        const resetBtn=document.getElementById('resetBtn');

        function load(){
          const raw=localStorage.getItem(KEY); if(!raw) return; try{
            const d=JSON.parse(raw);
            nameEl.value=d.name||'';
            emailEl.value=d.email||'';
            phoneEl.value=d.phone||'';
            displayName.textContent=d.name||'Your Name';
            if(d.avatar) avatarPreview.src=d.avatar;
          }catch(e){console.error(e)}
        }

        avatarInput.addEventListener('change',function(){const f=this.files&&this.files[0]; if(!f) return; const r=new FileReader(); r.onload=function(ev){avatarPreview.src=ev.target.result}; r.readAsDataURL(f)});
        saveBtn.addEventListener('click',function(){
          const p={name:nameEl.value,email:emailEl.value,phone:phoneEl.value};
          localStorage.setItem(KEY,JSON.stringify(p));
          displayName.textContent=nameEl.value||'Your Name';
          alert('Saved locally (demo)');
        });
        if(resetBtn) resetBtn.addEventListener('click',function(){
          localStorage.removeItem(KEY);
          nameEl.value=''; emailEl.value=''; phoneEl.value='';
          avatarPreview.src='../assets/img/avatars/1.png'; displayName.textContent='Your Name';
        });

        // Toggle auth-only menu items based on logout flag
        function updateAuthLinks(){
          const showAuth = localStorage.getItem('ovela_logged_out') === '1';
          document.querySelectorAll('.menu-item.auth-only').forEach(function(li){
            li.style.display = showAuth ? '' : 'none';
          });
        }

        // Attach logout handler
        const logoutBtn = document.getElementById('logoutBtn');
        if(logoutBtn){
          logoutBtn.addEventListener('click',function(){
            localStorage.setItem('ovela_logged_out','1');
            // redirect to login
            window.location.href = 'auth-login-basic.php';
          });
        }

        // When visiting auth links, clear the logged_out flag so links hide again
        document.querySelectorAll('a.auth-link').forEach(function(a){
          a.addEventListener('click',function(){
            localStorage.removeItem('ovela_logged_out');
          });
        });

        // Initialize menu instances (in case not initialized elsewhere)
        document.addEventListener('DOMContentLoaded', function () {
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

        const y=document.getElementById('year'); if(y) y.textContent=new Date().getFullYear();
        load();
      })();
    </script>
  </body>
</html>
