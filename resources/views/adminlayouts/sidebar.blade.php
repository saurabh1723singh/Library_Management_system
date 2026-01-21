  <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
      <div class="sb-sidenav-menu">
          <div class="nav">

              <a class="nav-link" href="{{ route('admin.dashboard') }}">
                  <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                  Dashboard
              </a>


              <a class="nav-link" href="{{ route('admin.addbook') }}">
                  <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                  Add Book
              </a>


              <a class="nav-link" href="{{ route('admin.indexbook') }}">
                  <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                  View all Books
              </a>


              <a class="nav-link" href="{{ route('admin.exportdata') }}">
                  <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div>
                  Export Data
              </a>

              <a class="nav-link" href="{{ route('admin.alluser') }}">
                  <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-user"></i></div>
                  All Users
              </a>

          </div>
      </div>
      <div class="sb-sidenav-footer">
          <div class="small">Logged in as:</div>
          {{ Auth::user()->name }}
      </div>
  </nav>
