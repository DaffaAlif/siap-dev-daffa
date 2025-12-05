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
                              if(strtoupper($this->session->userdata("nama_kantor")) == ''){
                                $nama_kantor = strtoupper($this->session->userdata("akses_cd")) ;
                              }else{
                                $nama_kantor = strtoupper($this->session->userdata("nama_kantor")) ;
                              }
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
          <?php $id_parent[] = $id_menu[] = '';?>
          <?php 
          if(count($list_menu->result()) == 0){
            $this->session->sess_destroy();
             redirect('Login');
          }
          foreach($list_menu->result() as $row):?>

          <?php array_push($id_parent,$row->IDPARENT); //simpan id_parent?>
          <?php array_push($id_menu,$row->IDMENU); //simpan id_menu?>
          <?php endforeach;?>
          <?php array_push($id_parent,''); //simpan id_parent?>
          <?php array_push($id_menu,''); //simpan id_menu?>

          <?php $var_list_menu_t1 = array('Home'=>'ti-bar-chart');?>
          <?php $var_list_menu_t2 = array('Home'=>'');?>

          <?php $v_count_child_circle=NULL; ?>
          <?php $v_count_child_folder=NULL; 
            $user = $this->session->userdata("email");
          ?>

          <div id="sidebar-menu">
           <ul class="metismenu list-unstyled mm-show" id="side-menu">
            <br>
            <?php $i=1; foreach($list_menu->result() as $row):?>
            <?php $v_menu = ''; ?>    
       
          <?php if($row->IDPARENT==0) :
            if(array_key_exists($row->TITLE, $var_list_menu_t1)==TRUE):
              $var_class=$var_list_menu_t1[$row->TITLE]; 
              $var_class1=$var_list_menu_t2[$row->TITLE]; 
            else:
                $var_class='ti-folder'; 
                $var_class1='has-arrow'; 
            endif;
            $v_menu .= '<li>';//set treeview untuk menu parent = 0
            if($row->URL == '#'){
              $url = "#";
            }else{
              $url = base_url().$row->URL;
            }
    
      $v_menu .= '<a href="'.$url.'" class="'.$var_class1.' waves-effect"><i class="'.$var_class.'"></i><span>'.$row->TITLE.'</span></a>';
      $level=1;
      ?>
    
    <?php 
    elseif($row->COUNT_CHILD==NULL) :
      //get level
      if($id_menu[$i-1]==$id_parent[$i]){ $level=$level+1; }
      
      if($row->IDPARENT != $v_count_child_circle){
        $v_menu .= ' <ul class="sub-menu mm-collapse" aria-expanded="false">';
      } //set treeview-menu jika parentnya beda
      // if($row->TITLE == )
      $uri = $this->uri->segment(1).'/'.$this->uri->segment(2);
      if($uri == $row->URL){
        $clasnya = "mm-active";
      }else{
        $clasnya = "";
      }
      if(strlen($row->TITLE) > 28){
        $kata = substr($row->TITLE, 0,26).'...';
      }else{
        $kata = $row->TITLE;
      }
      $v_menu .= '<li title="'.strtoupper($row->HOVER).'" class="'.$clasnya.'" style="margin-left: 2%;margin-bottom: -3%;" ><a href="#" onclick="menu(\''.$row->IDMENU.'\')"><i class="ti-file" style="margin-right: -5%;"></i> '.$kata.'</a></li>'; //set url dan title
      $v_count_child_circle = $row->IDPARENT; //simpan id_parent nya      
      ?>
    
    <?php if($id_parent[$i+1] != $row->IDPARENT){ $v_menu .= '</ul></li>'; } // tutup treeview-menu ?>
    <?php if($id_parent[$i+1] == 0 && $level>2){ $v_menu .= '</ul></li>'; } // tutup treeview ?>
    <?php endif;?>
    <?php echo $v_menu." "; ?>
    <?php $i++; endforeach;?>
                        </ul>
                      </div>
                    </div>
                  </div>
