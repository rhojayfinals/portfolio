<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $helpers = ['portfolio'];

    /**
     * http://localhost:8080/  ->  the default CodeIgniter welcome page
     */
    public function index(): string
    {
        return view('welcome_message');
    }

    /**
     * http://localhost:8080/portfolio  ->  the portfolio website
     */
    public function portfolio(): string
    {
        $data = [
            'title' => 'Rhojay S. F. Hife | BSIS Portfolio',
            'p'     => config('Portfolio'),
        ];

        return view('portfolio', $data);
    }
}
