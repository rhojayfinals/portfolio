<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * RHOJAY'S PORTFOLIO CONTENT. Only Rhojay edits this file.
 * Change text, links, awards, skills, and projects in this one file.
 * Image paths are relative to the public/ folder (missing images show a placeholder).
 */
class Rhojay extends BaseConfig
{
    public array $profile = [
        'displayName' => 'Rhojay Shane F. Hife',
        'fullName'    => 'Rhojay Shane Francisco Hife',
        'email'       => 'rhojayyyyy@gmail.com',
        'mobile'      => '09308233508',
        'location'    => 'Calapan City, Oriental Mindoro, Philippines',
        'photo'       => 'assets/img/rhojay/profile.jpg',
        'socials'     => [
            ['name' => 'Facebook', 'short' => 'f',  'url' => 'https://www.facebook.com/share/1E2rfdHx5p/'],
            ['name' => 'TikTok',   'short' => 'Tt', 'url' => 'https://www.tiktok.com/@ojyayyayay_hif3?_r=1&_t=ZS-9CBSylJzU5U'],
            ['name' => 'GitHub',   'short' => 'GH', 'url' => 'https://github.com/rhojayfinals'],
        ],
    ];

    public array $text = [
        'headline'      => 'Exploring Technology. Building Solutions. Creating Possibilities.',
        'tagline'       => 'Portfolio of Rhojay Shane F. Hife',
        'sub'           => 'Third-Year BSIS Student, City College of Calapan',
        'badge'         => "3x Dean's Lister",
        'intro'         => "Hello! I'm Rhojay Shane F. Hife, a third-year Bachelor of Science in Information Systems student at City College of Calapan. I am passionate about learning how technology and information systems can solve real-world problems. Through academic projects, leadership experiences, and continuous learning, I strive to improve my skills and prepare myself for future opportunities in the IT industry.",
        'interests'     => 'Interested in information systems, technology, and digital innovation.',
        'skillsNote'    => 'Skills I am still building, one project at a time.',
        'achNote'       => 'Awards, leadership, research, and projects, shown with their real status.',
        'contactNote'   => 'Say hello!',
        'contactInvite' => "Have a project in mind or want to connect? Feel free to reach out. I'm always open to learning, collaborating, and exploring new opportunities.",
        'favNote'       => 'Things that keep me curious.',
        'aboutNote'     => "Who I am and where I'm going.",
        'identity'      => 'An aspiring Information Systems professional who is continuously developing technical knowledge, problem-solving abilities, leadership skills, and creativity through academic activities and practical projects.',
        'about'         => [
            'I am Rhojay Shane F. Hife, a third-year BSIS student at City College of Calapan. My journey in Information Systems has allowed me to explore programming, database management, web development, system analysis, and other areas of technology.',
            'Beyond academics, I have also experienced student leadership and organizational activities that helped me develop my communication, teamwork, and decision-making skills.',
            'I believe that learning does not stop inside the classroom. Every project, challenge, and experience provides an opportunity to improve and discover something new.',
        ],
    ];

    public array $skills = [
        ['icon' => '</>', 'title' => 'Programming and Development', 'label' => 'Practiced', 'items' => ['C, C#, Java, and Visual Basic fundamentals', 'HTML and CSS', 'PHP (PDO, CRUD, form validation, and sessions)', 'Basic web development', 'Java programming (completed TESDA Programming (Java) NC III training)']],
        ['icon' => 'DB',  'title' => 'Database and Information Systems', 'label' => 'Practiced', 'items' => ['SQL and MySQL fundamentals', 'Database design and management', 'Information systems analysis', 'System planning and documentation', 'Basic system design']],
        ['icon' => 'Tl',  'title' => 'Tools and Technical Skills', 'label' => 'Learning', 'items' => ['Visual Studio Code, Visual Studio, NetBeans, Eclipse', 'XAMPP (local PHP/MySQL development)', 'GitHub', 'Microsoft Office', 'Technical writing (project proposals and system documentation)', 'Website creation', 'Basic cybersecurity concepts', 'Canva graphic design (two-day DICT training)', 'Digital content and video production tools']],
        ['icon' => 'PS',  'title' => 'Personal and Professional Skills', 'label' => 'Developing', 'items' => ['Leadership, Teamwork, Communication', 'Problem-Solving, Time Management', 'Adaptability, Continuous Learning']],
    ];

    public array $awards = [
        ['title' => "Dean's Lister - First Year, First Semester",   'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/rhojay/certificates/deans-1y-1s.jpg'],
        ['title' => "Dean's Lister - Second Year, Second Semester", 'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/rhojay/certificates/deans-2y-2s.jpg'],
        ['title' => "Dean's Lister - Third Year, First Semester",   'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/rhojay/certificates/deans-3y-1s.jpg'],
    ];


    /** Real certificates only. Add new ones here and put the image in public/assets/img/rhojay/certificates/. */
    public array $certificates = [
        ['title' => 'Programming (Java) NC III', 'type' => 'Certificate of Training', 'issuer' => 'TESDA and The Jobsmith Academy Corp. (TWSP scholar)', 'date' => 'Training: April 22 - May 26, 2026',
            'text' => 'Completed a full qualification in Programming (Java) NC III under the Training for Work Scholarship Program (280 hours). Competencies include object-oriented analysis and design in Java and creating Java applications using object-oriented programming concepts.',
            'img' => 'assets/img/rhojay/certificates/java-nc3.jpg'],
        ['title' => 'Graphic Design Using Canva', 'type' => 'Certificate of Participation', 'issuer' => 'Provincial Government of Oriental Mindoro, Department of Information and Communications Technology', 'date' => 'December 3 to 4, 2025',
            'text' => 'Took part in a two-day training on graphic design using Canva at the Language Skills Institute of Oriental Mindoro.',
            'img' => 'assets/img/rhojay/certificates/canva-participation.jpg'],
        ['title' => 'Graphic Design using Canva (Digital Literacy)', 'type' => 'Certificate of Completion', 'issuer' => 'DICT Oriental Mindoro (ILCDB and Digital Transformation Centers)', 'date' => 'December 3-4, 2025',
            'text' => 'Completed the two-day Digital Literacy training at the Language Skills Institute - DTC, Provincial Capitol Complex, Camilmil, Calapan City.',
            'img' => 'assets/img/rhojay/certificates/canva-completion.jpg'],
        ['title' => 'Rainbow Rumble: CCC Edition', 'type' => 'Certificate of Appreciation', 'issuer' => 'BSIS Department, City College of Calapan', 'date' => 'March 14, 2025',
            'text' => 'Recognized for outstanding participation in an interactive quiz bee held as part of the 17th Founding Anniversary of City College of Calapan.',
            'img' => 'assets/img/rhojay/certificates/rainbow-rumble.jpg'],
    ];

    public array $leadership = [
        ['title' => 'Former Vice President, BSIS Course', 'text' => 'City College of Calapan. Participated in student leadership and organizational activities.', 'img' => 'assets/img/rhojay/leadership/vp-bsis.svg'],
    ];

    public array $research = [
        ['title' => 'Implementation of Alternative Learning System Program and Academic Performance of SHS ALS Students in City College of Calapan', 'text' => 'Academic research covering instructional materials, teacher-student interaction, and learning facilities.', 'img' => 'assets/img/rhojay/research/als-research.svg'],
    ];

    /** Put a GitHub repository link in 'repo' to show "View on GitHub" for that project. */
    public array $projects = [
        ['title' => 'EduEnroll - Enrollment Management System', 'status' => 'Academic project, in development', 'img' => 'assets/img/rhojay/projects/eduenroll.svg', 'repo' => '',
            'text' => 'A PHP and MySQL web system built on XAMPP with a database of users, academic terms, courses, subjects, sections, students, applications, enrollments, notifications, announcements, and activity logs. The admin side handles enrolling freshmen and transferees, entering grades, and managing semester loads. The student portal lets students enroll in their assigned subjects.'],
        ['title' => 'LoanGuard - Loan Management System', 'status' => 'Academic prototype', 'img' => 'assets/img/rhojay/projects/loanguard.svg', 'repo' => '',
            'text' => 'A system planning and documentation project for MinSUEMPCo (Calapan City), built with CodeIgniter 3, PHP, and MySQL. It has an admin side and a Member Portal showing loans availed and due-date notifications.'],
        ['title' => 'School Clearance and Fines Management Portal', 'status' => 'Academic project', 'img' => 'assets/img/rhojay/projects/clearance-portal.svg', 'repo' => '',
            'text' => 'An academic project. [Add a short description of what it does.]'],
        ['title' => 'PHP Laboratory Projects', 'status' => 'Laboratory activities', 'img' => 'assets/img/rhojay/projects/php-labs.svg', 'repo' => '',
            'text' => 'PDO-based Student Management System (full CRUD), Student Consultation Request and Appointment Form (validation and reference number), and Campus Printing and Document Service Billing System.'],
        ['title' => 'Project B.A.S.U.R.A.', 'status' => 'Proposal stage only, not implemented', 'img' => 'assets/img/rhojay/projects/basura.svg', 'repo' => '',
            'text' => 'Biological Approach to Suppress Unwanted flies in Refuse Areas. A group proposal for GE 7 (Science, Technology, and Society), INNOVISION 2026, using Black Soldier Fly larvae to reduce flies at a dumpsite in Calapan City.'],
        ['title' => 'Institutional Project Proposals (English 2)', 'status' => 'Course proposals', 'img' => 'assets/img/rhojay/projects/english2.svg', 'repo' => '',
            'text' => 'CONNECT, a basic computer skills tutorial, and DIGITAL, a system development bootcamp.'],
    ];

    public array $orgs = ['BSIS Boot Camp - Project C.O.D.E.', 'BSIS Week activities', 'JPCS-CCC / iLCS-related student initiatives'];

    public array $favorites = [
        ['title' => 'Technology and Innovation', 'text' => 'Following new tools, systems, and ideas.', 'img' => 'assets/img/rhojay/favorites/technology.svg'],
        ['title' => 'Artificial Intelligence', 'text' => 'Learning how AI tools can help people work and create.', 'img' => 'assets/img/rhojay/favorites/ai.svg'],
        ['title' => 'Digital Content Creation', 'text' => 'ALL ABOUT EARTH is my faceless YouTube Shorts channel about geography and interesting facts about the planet. One Planet. Endless Discoveries.', 'img' => 'assets/img/rhojay/favorites/all-about-earth.svg'],
        ['title' => 'Geography and Educational Content', 'text' => 'Map-based geography facts and storytelling-style videos.', 'img' => 'assets/img/rhojay/favorites/geography.svg'],
        ['title' => 'Movies and Entertainment', 'text' => '[Add your favorites here.]', 'img' => 'assets/img/rhojay/favorites/movies.svg'],
        ['title' => 'Music', 'text' => '[Add your favorites here.]', 'img' => 'assets/img/rhojay/favorites/music.svg'],
        ['title' => 'Fashion', 'text' => '[Add your favorites here.]', 'img' => 'assets/img/rhojay/favorites/fashion.svg'],
        ['title' => 'Exploring New Digital Tools', 'text' => 'Video editing and voiceover tools, and AI tools.', 'img' => 'assets/img/rhojay/favorites/digital-tools.svg'],
    ];

    public array $education = [
        ['level' => 'Tertiary Education', 'title' => 'Bachelor of Science in Information Systems (BSIS), Third Year', 'school' => 'City College of Calapan, Guinobatan, Calapan City', 'years' => 'S.Y. 2024 - Present', 'note' => "Academic recognition: Dean's Lister (1st Year 1st Sem, 2nd Year 2nd Sem, 3rd Year 1st Sem)"],
        ['level' => 'Secondary Education', 'title' => '', 'school' => 'Managpi National High School, Managpi, Calapan City', 'years' => 'S.Y. 2018 - 2024', 'note' => ''],
        ['level' => 'Primary Education', 'title' => '', 'school' => 'Caguisikan Elementary School, Batino, Calapan City', 'years' => 'S.Y. 2012 - 2018', 'note' => ''],
    ];

    public array $leadList = ['Former BSIS Course Vice President.'];

    public array $goals = [
        'Improve programming and development skills.',
        'Build useful and practical information systems.',
        'Gain experience in real-world IT projects.',
        'Continue learning about emerging technologies.',
        'Become a competent Information Systems professional.',
    ];
}
