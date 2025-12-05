<aside class="main-sidebar">
<section class="sidebar">

  <ul class="sidebar-menu">
    <?php $id_parent[] = $id_menu[] = '';?>
    <?php foreach($list_menu->result() as $row):?>
    <?php array_push($id_parent,$row->IDPARENT); //simpan id_parent?>
    <?php array_push($id_menu,$row->IDMENU); //simpan id_menu?>
    <?php endforeach;?>
    <?php array_push($id_parent,''); //simpan id_parent?>
    <?php array_push($id_menu,''); //simpan id_menu?>

    <?php $var_list_menu_t1 = array('Home'=>'fa fa-home',
									'Manual Book App'=>'fa fa-book',
									'Parameter'=>'fa fa-filter',
									'Administration'=>'fa fa-eyedropper',
									'Data'=>'fa fa-database');?>

	<?php $v_count_child_circle=NULL; ?>
	<?php $v_count_child_folder=NULL; ?>
	
	<?php $i=1; foreach($list_menu->result() as $row):?>
		<?php $v_menu = ''; ?>			
		<?php if($row->IDPARENT==0) :
			// jika class ada dlm var array maka gunakan, jika tdk ada gunakan fa fa-folder-o
			if(array_key_exists($row->TITLE, $var_list_menu_t1)==TRUE):$var_class=$var_list_menu_t1[$row->TITLE]; else:$var_class='fa fa-folder-o'; endif;
			$v_menu .= '<li class="treeview">';//set treeview untuk menu parent = 0
			$v_menu .= '<a href="'.base_url().'index.php/'.$row->URL.'"><i class="'.$var_class.'"></i> <span>'.$row->TITLE.'</span>'; //set url
			if($row->COUNT_CHILD!=NULL): $v_menu .=  '<i class="fa fa-angle-left pull-right"></i>'; endif; //set pull right
			$v_menu .= '</a>'; //tutup url
			$level=1;
			?>
		
		<?php elseif($row->COUNT_CHILD==NULL) :
			//get level
			if($id_menu[$i-1]==$id_parent[$i]){ $level=$level+1; }
			
			if($row->IDPARENT != $v_count_child_circle){$v_menu .= '<ul class="treeview-menu">';} //set treeview-menu jika parentnya beda
			$v_menu .= '<li><a href="'.base_url().'index.php/'.$row->URL.'"><i class="fa fa-circle-o text-yellow"></i> '.$row->TITLE.'</a></li>'; //set url dan title
			$v_count_child_circle = $row->IDPARENT; //simpan id_parent nya			
			?>
		
		<?php if($id_parent[$i+1] != $row->IDPARENT){ $v_menu .= '</ul></li>'; } // tutup treeview-menu ?>
		<?php if($id_parent[$i+1] == 0 && $level>2){ $v_menu .= '</ul></li>'; } // tutup treeview ?>
			
		<?php else :
			//get level
			if($id_menu[$i-1]==$id_parent[$i]){ $level=$level+1; }			

			if($row->IDPARENT != $v_count_child_folder){$v_menu .= '<ul class="treeview-menu">';} //set treeview-menu jika parentnya beda
			$v_menu .= '<li><a href="'.base_url().'index.php/'.$row->URL.'"><i class="fa fa-folder-o"></i> '.$row->TITLE; //set url/title
			if($row->COUNT_CHILD!=NULL): $v_menu .=  '<i class="fa fa-angle-left pull-right"></i>'; endif; //set pull right
			$v_menu .= '</a>'; //tutup url
			$v_count_child_folder = $row->IDPARENT; //simpan id_parent nya
			?>
			
		<?php endif;?>
		
		<?php echo $v_menu." "; ?>
	<?php $i++; endforeach;?>
	<li class="header">&nbsp;</li>
  </ul>
</section>
</aside>
