  <div class="vertical-menu">

      <div data-simplebar class="h-100">


          <div class="user-sidebar text-center" style="background-color:#1ca49d;border-bottom: 5px solid #f9ad3c;">
              <div class="dropdown">
                  <div class="user-img">
                      <!-- <img src="<?= base_url() ?>assets/login/img/gedung.jpg" alt="" class="rounded-circle"> -->
                      <h1><i class="fas fa-address-card fa-2xl" style="color: aliceblue;"></i></h1>
                      <!-- <h1><i class="mdi mdi-card-account-details" style="color: aliceblue;"></i></h1> -->


                      <!-- <span class="avatar-online bg-success" </span> -->
                  </div>
                  <div class="user-info">

                          <?php
                            $user_type = $this->session->userdata("user_type");
                            $nama_kantor = "";
                            if (strtoupper($user_type) == 'KP') {
                                $nama_kantor = strtoupper($this->session->userdata("divisi"));
                            } else {
                                $nama_kantor = strtoupper($this->session->userdata("nama_kantor")) ;
                            }

                            ?>
                      <h5 class="mt-3 font-size-14 text-white"><?= strtoupper($this->session->userdata("name")) ?></h5>
                      <span class="text-white" style="font-size: 12px;" title="<?= $nama_kantor ?>">
                        <?= strtoupper($this->session->userdata("user_type"))  ."-". substr($nama_kantor,'0','20') ;
                        if(strlen($nama_kantor) > 20) {
                          echo "..." ;
                        }
                         ?>
                          </span>
                  </div>
              </div>
          </div>





          <!--                 <div class="user-sidebar text-center" style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;">
                 </div> -->


          <!--- Sidemenu -->
          <div id="sidebar-menu">
              <!-- Left Menu Start -->
              <ul class="metismenu list-unstyled" id="side-menu">
                  </br>
                  <li><a href="<?= base_url(); ?>Utama" class="waves-effect  <?php if($this->uri->segment(1)=="Utama"){echo 'active';}?>"><i class="ti-bar-chart"></i><span>Dashboard</span></a></li>

                  <li><a href="#" class="has-arrow waves-effect"><i class="ti-folder"></i><span>Rekening Koran</span></a>
                      <ul class="sub-menu" aria-expanded="false">
                          <li><a href="<?= base_url(); ?>rk/bsi"><i class="ti-file"></i>BSI / BSM</a></li>
                          <li><a href="<?= base_url(); ?>rk/bris"><i class="ti-file"></i>BRIS</a></li>
                          <li><a href="<?= base_url(); ?>rk/bnis"><i class="ti-file"></i>BNIS</a></li>
                      </ul>
                  </li>
                  <li><a href="#" class="has-arrow waves-effect"><i class="ti-folder"></i><span>DPK</span></a>
                      <ul class="sub-menu" aria-expanded="false">
                          <li>
                              <a href="<?= base_url(); ?>dpk/list"><i class="ti-file"></i>Profil DPK</a>
                          </li>
                      </ul>
                  </li>
                  <li><a href="#" class="has-arrow waves-effect"><i class="ti-folder"></i><span>Pembiayaan</span></a>
                      <ul class="sub-menu" aria-expanded="false">
                          <li><a href="<?= base_url(); ?>pembiayaan/list"><i class="ti-file"></i>Profil Loan</a></li>
                      </ul>
                  </li>
	<?php  if($this->session->userdata("user_type") == 'KP') { ?>
                  <li><a href="#" class="has-arrow waves-effect"><i class="ti-folder"></i><span>Ifois</span></a>
                      <ul class="sub-menu" aria-expanded="false">
                          <li><a href="<?= base_url();?>ifois/rincian"><i class="ti-file"></i>Download Rincian</a></li>
                          <li><a href="<?= base_url();?>ifois/loanmanual"><i class="ti-file"></i>Loan Manual</a></li>
                      </ul>
                  </li>
	<?php } ?>

              </ul>
          </div>
          <!-- Sidebar -->
      </div>
  </div>