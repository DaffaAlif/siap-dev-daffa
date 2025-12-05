    <header id="page-topbar">
        <div class="navbar-header">
            <div class="d-flex">

                <!-- LOGO -->
                <div class="navbar-brand-box">
                    <a href="#" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="<?= base_url() ?>assets/images/siap_kecil.png" alt="" height="28">
                        </span>
                        <span class="logo-lg">
                            <img src="<?= base_url() ?>assets/images/asiap.png" alt="" height="28">
                        </span>
                    </a>

                    <a href="index.html" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="<?= base_url() ?>assets/images/siap_kecil.png" alt="" height="28">
                        </span>
                        <span class="logo-lg">
                            <img src="<?= base_url() ?>assets/images/asiap.png" alt="" height="28">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                    <i class="mdi mdi-order-bool-descending"></i>
                </button>


            </div>


            <div class="d-flex">

                <!-- <div class="dropdown d-none d-md-block ms-1">
                    <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="mdi mdi-heart text-danger font-size-16"></i> Favorite Menu <span class="mdi mdi-chevron-down"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">

                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <span class="align-middle"> Menu 1 </span>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <span class="align-middle"> Menu 2 </span>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <span class="align-middle"> Menu 3 </span>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <span class="align-middle"> Menu 4 </span>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                            <span class="align-middle"> Menu 5 </span>
                        </a>
                    </div>
                </div> -->

                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <button type="button" class="btn header-item noti-icon waves-effect" title="Help">
                        <i class="mdi mdi-help-circle-outline"></i>
                    </button>
                </div>

                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen" title="Full Screen">
                        <i class="mdi mdi-fullscreen"></i>
                    </button>
                </div>


                <div class="dropdown d-inline-block">

                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <i class="mdi mdi-power font-size-24 align-middle me-1 text-danger" title="Sign Out"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- <div class="dropdown-divider"></div> -->
                        <a class="dropdown-item text-danger" href="<?= base_url() ?>Utama/Logout"><i class="mdi mdi-power font-size-24 me-1 text-danger"></i> Sign Out</a>
                    </div>
                </div>

                <!--             <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                            <i class="mdi mdi-cog-outline font-size-20"></i>
                        </button>
                    </div> -->

            </div>
        </div>
    </header>