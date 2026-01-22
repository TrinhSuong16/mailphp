<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Phpmailer_lib {
    public function __construct() {
        // Nạp các file core của PHPMailer
        require_once APPPATH . 'third_party/phpmailer/Exception.php';
        require_once APPPATH . 'third_party/phpmailer/PHPMailer.php';
        require_once APPPATH . 'third_party/phpmailer/SMTP.php';
    }

    public function load() {
        // Trả về đối tượng PHPMailer để sử dụng
        return new PHPMailer(true);
    }
}