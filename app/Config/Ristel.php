<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * RISTEL'S PORTFOLIO CONTENT. Only Ristel edits this file.
 * Replace every [BRACKETED PLACEHOLDER] with her real information.
 * Add images in public/assets/img/ristel/ (missing images show a placeholder box).
 * Keep the same structure (array keys) so the portfolio pages keep working.
 */
class Ristel extends BaseConfig
{
    public array $profile = [
        'displayName' => 'Ristel Angela Q. Dela Cruz',
        'fullName'    => 'Ristel Angela Q. Dela Cruz',
        'email'       => '[HER EMAIL]',
        'mobile'      => '[HER MOBILE NUMBER]',
        'location'    => '[HER CITY, PROVINCE, COUNTRY]',
        'photo'       => 'assets/img/ristel/profile.jpg',
        'socials'     => [
            ['name' => 'Facebook', 'short' => 'f',  'url' => '#'],
            ['name' => 'GitHub',   'short' => 'GH', 'url' => '#'],
        ],
    ];

    public array $text = [
        'headline'      => '[HER HEADLINE]',
        'tagline'       => 'Portfolio of Ristel Angela Q. Dela Cruz',
        'sub'           => '[HER COURSE, YEAR LEVEL, SCHOOL]',
        'badge'         => '[HER HIGHLIGHT BADGE]',
        'intro'         => '[HER INTRODUCTION: 3 to 4 sentences about who she is and what she wants to do.]',
        'interests'     => '[A SHORT LINE ABOUT HER INTERESTS]',
        'skillsNote'    => '[SHORT NOTE ABOUT HER SKILLS]',
        'achNote'       => '[SHORT NOTE ABOUT HER ACHIEVEMENTS]',
        'contactNote'   => 'Say hello!',
        'contactInvite' => '[HER INVITATION TO CONNECT]',
        'favNote'       => '[SHORT NOTE ABOUT HER FAVORITES]',
        'aboutNote'     => '[SHORT NOTE FOR HER ABOUT SECTION]',
        'identity'      => '[HER PROFESSIONAL IDENTITY STATEMENT]',
        'about'         => [
            '[ABOUT PARAGRAPH 1]',
            '[ABOUT PARAGRAPH 2]',
            '[ABOUT PARAGRAPH 3]',
        ],
    ];

    public array $skills = [
        ['icon' => '</>', 'title' => '[SKILL CATEGORY 1]', 'label' => 'Learning', 'items' => ['[SKILL]', '[SKILL]']],
        ['icon' => 'DB',  'title' => '[SKILL CATEGORY 2]', 'label' => 'Learning', 'items' => ['[SKILL]', '[SKILL]']],
        ['icon' => 'Tl',  'title' => '[SKILL CATEGORY 3]', 'label' => 'Learning', 'items' => ['[SKILL]', '[SKILL]']],
        ['icon' => 'PS',  'title' => '[SKILL CATEGORY 4]', 'label' => 'Developing', 'items' => ['[SKILL]', '[SKILL]']],
    ];

    public array $awards = [
        ['title' => '[AWARD TITLE]', 'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/ristel/certificates/award-1.jpg'],
    ];

    /** Her certificates go here later (real certificates only). */
    public array $certificates = [
        ['title' => '[CERTIFICATE TITLE]', 'type' => '[Certificate type]', 'issuer' => '[Issuer]', 'date' => '[Date]', 'text' => '[What the certificate is for.]', 'img' => 'assets/img/ristel/certificates/certificate-1.jpg'],
    ];

    public array $leadership = [
        ['title' => '[LEADERSHIP ROLE]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/leadership/role-1.jpg'],
    ];

    public array $research = [
        ['title' => '[RESEARCH TITLE]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/research/research-1.jpg'],
    ];

    /** Put a GitHub repository link in 'repo' to show "View on GitHub" for that project. */
    public array $projects = [
        ['title' => '[PROJECT NAME]', 'status' => '[Project status]', 'img' => 'assets/img/ristel/projects/project-1.jpg', 'repo' => '', 'text' => '[What the project is and what she did.]'],
    ];

    public array $orgs = ['[ORGANIZATIONAL ACTIVITY]'];

    public array $favorites = [
        ['title' => '[FAVORITE TOPIC 1]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/favorites/favorite-1.jpg'],
        ['title' => '[FAVORITE TOPIC 2]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/favorites/favorite-2.jpg'],
        ['title' => '[FAVORITE TOPIC 3]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/favorites/favorite-3.jpg'],
        ['title' => '[FAVORITE TOPIC 4]', 'text' => '[Short description.]', 'img' => 'assets/img/ristel/favorites/favorite-4.jpg'],
    ];

    public array $education = [
        ['level' => 'Tertiary Education', 'title' => '[HER COURSE AND YEAR LEVEL]', 'school' => '[HER SCHOOL]', 'years' => '[S.Y. - Present]', 'note' => ''],
        ['level' => 'Secondary Education', 'title' => '', 'school' => '[HER HIGH SCHOOL]', 'years' => '[S.Y. - S.Y.]', 'note' => ''],
        ['level' => 'Primary Education', 'title' => '', 'school' => '[HER ELEMENTARY SCHOOL]', 'years' => '[S.Y. - S.Y.]', 'note' => ''],
    ];

    public array $leadList = ['[LEADERSHIP BACKGROUND]'];

    public array $goals = ['[GOAL 1]', '[GOAL 2]', '[GOAL 3]'];
}
