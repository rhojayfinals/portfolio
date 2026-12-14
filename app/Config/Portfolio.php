<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * List of portfolios on this site (used by the name switch in the header).
 *
 * 'url-name' => 'Config class that holds that person's content'
 *   /portfolio          -> first person in the list
 *   /portfolio/rhojay   -> Config\Rhojay   (app/Config/Rhojay.php)
 *   /portfolio/ristel   -> Config\Ristel   (app/Config/Ristel.php)
 */
class Portfolio extends BaseConfig
{
    public array $people = [
        'rhojay' => 'Rhojay',
        'ristel' => 'Ristel',
    ];
}
