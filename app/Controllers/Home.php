<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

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
     * http://localhost:8080/portfolio          ->  first portfolio in Config\Portfolio
     * http://localhost:8080/portfolio/ristel   ->  that person's portfolio
     */
    public function portfolio(?string $slug = null): string
    {
        $people = config('Portfolio')->people;

        $slug = $slug ?? array_key_first($people);

        if (! isset($people[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $switch = [];

        foreach ($people as $key => $className) {
            $switch[] = ['slug' => $key, 'name' => config($className)->profile['displayName']];
        }

        $person = config($people[$slug]);

        $data = [
            'title'  => $person->profile['displayName'] . ' | ' . ($person->text['portfolioTitle'] ?? 'BSIS Portfolio'),
            'p'      => $person,
            'slug'   => $slug,
            'switch' => $switch,
        ];

        return view('portfolio', $data);
    }
}
