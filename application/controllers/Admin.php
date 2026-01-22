<?php
class Admin extends CI_Controller {
   public function index(){
        $this->load->database();
        // Lấy toàn bộ danh sách khách hàng
        $data['customers'] = $this->db->order_by('created_at', 'DESC')->get('customers')->result();
        $this->load->view('admin_view', $data);
    }

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        // Nếu chưa đăng nhập session, đá về trang login
        if(!$this->session->userdata('admin_logged_in')) {
            redirect('auth/login');
        }
    }
}