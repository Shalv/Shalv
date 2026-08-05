<?php
class DashboardController { public function index(): void { require_login(); $m=new Dashboard(); $data=has_role(['super_admin','support_engineer'])?['stats'=>$m->admin(),'mode'=>'admin']:['stats'=>$m->customer((int)$_SESSION['user']['customer_id']),'mode'=>'customer']; render('dashboard',$data); } }
