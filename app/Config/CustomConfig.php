<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class CustomConfig extends BaseConfig
{
    public string $imagesPath = ROOTPATH . 'public/images/';

    public string $imagesURL = 'http://localhost:8000/images/';

    public array $checkRoleAction = ['enable_global' => true, 'field' => 'id_user_input'];

    public string $idWilayahKelurahan = '35604';

    public array $csrf = [
        // Load csrf_helper.php
        'enable' => false,

        // Automatic insert token into cookie
        'auto_settoken' => true,

        // Auto compare cookie token and $_POST token and exit program when an error occured
        'auto_check' => false,

        // Form field, misal: <input type="hidden" name="csrf_app_token" value="..."/>
        'name' => 'csrf_app_token',

        // Cookie lifetime in seconds
        'expire' => 7200
    ];
}
