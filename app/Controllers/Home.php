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

        $person = config($people[$slug]);

        $data = [
            'title'  => $person->profile['displayName'] . ' | ' . ($person->text['portfolioTitle'] ?? 'BSIS Portfolio'),
            'p'      => $person,
            'slug'   => $slug,
            'switch' => $this->switchList($people),
        ];

        return view('portfolio', $data);
    }

    /**
     * http://localhost:8080/school  ->  Vision, Mission, Philosophy and Goals of City College of Calapan
     */
    public function school(): string
    {
        $people = config('Portfolio')->people;
        $slug   = array_key_first($people);

        $data = [
            'title'   => 'Our School | ' . config('School')->name,
            'p'       => config($people[$slug]),
            'slug'    => $slug,
            'switch'  => $this->switchList($people),
            'school'  => config('School'),
            'navBase' => base_url('portfolio/' . $slug),
            'page'    => 'school',
        ];

        return view('school', $data);
    }

    /**
     * List of people for the name switch in the header.
     */
    private function switchList(array $people): array
    {
        $switch = [];

        foreach ($people as $key => $className) {
            $switch[] = ['slug' => $key, 'name' => config($className)->profile['displayName']];
        }

        return $switch;
    }
}
