      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="<?= base_url(); ?>" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="<?= base_url(); ?>assets/dist/assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Books Cloud</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
              >
              <li class="nav-item">
                <a href="<?= base_url('dashboard'); ?>" class="nav-link">
                    <i class="nav-icon bi bi-speedometer"></i>
                    <p>Dashboard</p>
                </a>
             </li>

              <li class="nav-item">
                 <a href="javascript:void(0)" class="nav-link">
                      <i class="nav-icon bi bi-folder"></i> 
                      <p>
                          Kelola Data
                          <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      
                      <li class="nav-item">
                          <a href="<?= base_url('data-buku'); ?>" class="nav-link">
                              <i class="nav-icon bi bi-book"></i> 
                              <p>Data Buku</p>
                          </a>
                      </li>
                      
                      <li class="nav-item">
                          <a href="<?= base_url('data-peminjam'); ?>" class="nav-link">
                              <i class="nav-icon bi bi-users"></i> 
                              <p>Data Peminjam</p>
                          </a>
                      </li>
                  </ul>
              </li>
            </li>
              
              <!--Menu Peminjaman dan Pengembalian-->
              <li class="nav-item menu-open">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi bi-layers-fill"></i>
                        <p>
                            Log Data
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo base_url()."limbah/managelimbah"?>" class="nav-link">
                                <i class="nav-icon bi bi-bar-chart-steps"></i>
                                <p>Peminjaman</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url()."limbah/disposallimbah"?>" class="nav-link">
                                <i class="nav-icon bi bi-eraser"></i>
                                <p>Pengembalian</p>
                            </a>
                        </li>
                    </ul>
              </li> <!--end Data Limbah-->
              <!--Menu Report-->
              <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi bi-clipboard2-data-fill"></i>
                        <p>
                            Rekap Limbah B3
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo base_url()."limbah/rekaplimbah"?>" class="nav-link">
                                <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                                <p>Rekap @ Kode</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url()."limbah/summarylimbah"?>" class="nav-link">
                                <i class="nav-icon bi bi-graph-up-arrow"></i>
                                <p>Pengelolaan Lanjut</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url()."limbah/summarylimbah"?>" class="nav-link">
                                <i class="nav-icon bi bi-pie-chart-fill"></i>
                                <p>Rekap Neraca Limbah</p>
                            </a>
                        </li>
                        <!-- bi-database-fill-gear  -->
                    </ul>
              </li> <!--end Data Limbah-->
              <!--Perusahaan Disposal-->
              <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-person-fill-gear"></i>
                        <p>
                            Pengelola Lanjut
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo base_url()."users/viewUsers"?>" class="nav-link">
                                <i class="nav-icon bi bi-person-plus"></i>
                                <p>Perusahaan Disposal</p>
                            </a>
                        </li>
                     
                    </ul>
              </li> <!--Perusahaan Disposal-->
              <!--Menu manage transportation-->
              <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-truck-front-fill"></i>
                        <p>
                            Transportation
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo base_url()."transport/viewVehicles"?>" class="nav-link">
                                <i class="nav-icon bi bi-send-check-fill"></i>
                                <p>License Transport</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url()."transport/viewDrivers"?>" class="nav-link">
                                <i class="nav-icon bi bi-person-vcard-fill"></i>
                                <p>Manage Driver</p>
                            </a>
                        </li>
                        
                    </ul>
              </li> <!--end transportation-->
              
              <!--Configuration user-->
              <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-person-fill-gear"></i>
                        <p>
                            Configuration Users
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo base_url()."users/viewUsers"?>" class="nav-link">
                                <i class="nav-icon bi bi-person-plus"></i>
                                <p>Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url()."users/viewGroups"?>" class="nav-link">
                                <i class="nav-icon bi bi-person-workspace"></i>
                                <p>Group</p>
                            </a>
                        </li>
                    </ul>
              </li> <!--conf user-->
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-question-circle-fill"></i>
                  <p>FAQ</p>
                </a>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      
