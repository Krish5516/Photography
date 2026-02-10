<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Service Model - Compatibility Layer
 * 
 * This model extends Service_type_model to maintain compatibility with code
 * that references 'service_model' instead of 'service_type_model'
 */
class Service_model extends Service_type_model {
    
    public function __construct() {
        parent::__construct();
        log_message('info', 'Service_model loaded as compatibility layer for Service_type_model');
    }
} 