<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * RISTEL'S PORTFOLIO CONTENT: "BEYOND THE SCREEN".
 * Only Ristel edits this file (commit it from her own GitHub account).
 *
 * - Anything in [BRACKETS] is still missing: replace it with the real information.
 * - Add pictures in public/assets/img/ristel/ using the file names shown in the 'img' values.
 *   Missing pictures show a placeholder box.
 * - Keep the same structure (the array keys) so the pages keep working.
 */
class Ristel extends BaseConfig
{
    public array $profile = [
        'displayName' => 'Ristel Angela Q. Dela Cruz',
        'fullName'    => 'Ristel Angela Q. Dela Cruz',
        'email'       => 'risteldelacruz31@gmail.com',
        'location'    => 'Putol B, Sapul, Calapan City, Oriental Mindoro, Philippines',
        'photo'       => 'assets/img/ristel/profile.jpg',
        // '#' means the link is not supplied yet. Replace it with the real link.
        'socials'     => [
            ['name' => 'Facebook',  'short' => 'f',  'url' => 'https://www.facebook.com/risteldelacruz?mibextid=ZbWKwL'],
            ['name' => 'TikTok',    'short' => 'Tt', 'url' => 'https://www.tiktok.com/@delacruzristel?_r=1&_t=ZS-9CBSVJ0YNUO'],
            ['name' => 'GitHub',    'short' => 'GH', 'url' => 'https://github.com/risteldelacruz31'],
        ],
    ];

    public array $text = [
        'portfolioTitle' => 'BEYOND THE SCREEN',
        'headline'       => 'Welcome to My World!',
        'tagline'        => 'BEYOND THE SCREEN',
        'sub'            => 'Discovering the person, passion, and potential behind the screen.',
        'badge'          => 'BSIS 3B, Third Year',
        'intro'          => 'Hello! I am Ristel Angela Q. Dela Cruz, a third-year Bachelor of Science in Information Systems student from BSIS 3B at City College of Calapan. I am passionate about technology, creativity, leadership, and continuous learning. I enjoy exploring new ideas, developing my skills, working with others, and creating meaningful projects. This portfolio showcases who I am, what I can do, what I have accomplished, and the things that inspire me.',
        'interests'      => 'Passionate about technology, creativity, leadership, and continuous learning.',
        'skillsNote'     => 'Currently learning: improving my programming skills and knowledge of information systems.',
        'achNote'        => 'My accomplishments and experiences.',
        'contactNote'    => 'Say hello!',
        'contactInvite'  => 'I am always open to learning, sharing ideas, and connecting with people who have similar interests in technology and personal growth. Whether you have a question, an idea, or an opportunity to collaborate, feel free to reach out.',
        'favNote'        => 'My personal interests.',
        'aboutNote'      => 'Get to know me.',
        'identity'       => 'An Information Systems student who enjoys learning about technology, developing new skills, and exploring different opportunities.',
        'about'          => [
            'I am an Information Systems student who enjoys learning about technology, developing new skills, and exploring different opportunities.',
            'I value leadership, teamwork, responsibility, and continuous improvement. Through my academic projects and organizational experiences, I continue to develop my knowledge, abilities, and confidence.',
            'I believe that every experience helps me grow academically, personally, and professionally.',
        ],
    ];

    /** No skill levels were provided, so the 'label' is left empty (no tag is shown). */
    public array $skills = [
        ['icon' => '</>', 'title' => 'Technical and Programming', 'label' => '', 'items' => ['HTML', 'CSS', 'PHP', 'Java', 'C#', 'Visual Basic', 'MySQL', 'Basic web development', 'Database management', 'Basic computer troubleshooting', 'ESP32', 'Basic electronics']],
        ['icon' => 'Of',  'title' => 'Microsoft Office', 'label' => '', 'items' => ['Word', 'Excel', 'PowerPoint']],
        ['icon' => 'LD',  'title' => 'Leadership', 'label' => '', 'items' => ['Team coordination', 'Task delegation', 'Decision-making', 'Event planning', 'Responsibility', 'Accountability']],
        ['icon' => 'Cm',  'title' => 'Communication', 'label' => '', 'items' => ['Written communication', 'Presentation', 'Public speaking', 'Active listening', 'Interpersonal communication']],
        ['icon' => 'PS',  'title' => 'Personal', 'label' => '', 'items' => ['Teamwork', 'Time management', 'Adaptability', 'Critical thinking', 'Problem-solving', 'Organization', 'Willingness to learn']],
        ['icon' => 'Cr',  'title' => 'Creative', 'label' => '', 'items' => ['Basic website design', 'Layout design', 'Presentation design', 'Canva', 'Creative thinking']],
        ['icon' => 'Ln',  'title' => 'Currently Learning', 'label' => 'Learning', 'items' => ['Improving my programming skills', 'Improving my knowledge of information systems']],
    ];

    public array $awards = [
        ['title' => "Dean's Lister - Second Year", 'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/ristel/certificates/deans-2y.jpg'],
        ['title' => "Dean's Lister - Third Year",  'sy' => '[S.Y. - to be added]', 'img' => 'assets/img/ristel/certificates/deans-3y.jpg'],
    ];

    /** Her real certificates. Add new ones here and upload the picture to public/assets/img/ristel/certificates/. */
    public array $certificates = [
        ['title' => 'Computer System Servicing NC II (Refresher Course)', 'type' => 'Certificate of Participation', 'issuer' => 'TESDA', 'date' => 'September 2025',
            'text' => 'Completed the refresher course for Computer System Servicing NC II, given in Calapan City, Oriental Mindoro.',
            'img' => 'assets/img/ristel/certificates/css-nc2.jpg'],
        ['title' => 'Programming (Java) NC III', 'type' => 'Certificate of Training', 'issuer' => 'TESDA and The Jobsmith Academy Corp. (TWSP scholar)', 'date' => 'Training: April 22 - May 26, 2026',
            'text' => 'Completed a full qualification in Programming (Java) NC III under the Training for Work Scholarship Program (280 hours). Competencies include object-oriented analysis and design in Java and creating Java applications using object-oriented programming concepts.',
            'img' => 'assets/img/ristel/certificates/java-training.jpg'],
        ['title' => 'Graphic Design Using Canva', 'type' => 'Certificate of Participation', 'issuer' => 'Provincial Government of Oriental Mindoro, Department of Information and Communications Technology', 'date' => 'December 3 to 4, 2025',
            'text' => 'Took part in a two-day training on graphic design using Canva at the Language Skills Institute of Oriental Mindoro.',
            'img' => 'assets/img/ristel/certificates/canva-participation.jpg'],
        ['title' => 'Graphic Design using Canva (Digital Literacy)', 'type' => 'Certificate of Completion', 'issuer' => 'DICT Oriental Mindoro (ILCDB and Digital Transformation Centers)', 'date' => 'December 3-4, 2025',
            'text' => 'Completed the two-day Digital Literacy training at the Language Skills Institute - DTC, Provincial Capitol Complex, Camilmil, Calapan City.',
            'img' => 'assets/img/ristel/certificates/canva-completion.jpg'],
        ['title' => 'National Service Training Program (Literacy Training Services)', 'type' => 'Certificate of Completion', 'issuer' => 'City College of Calapan', 'date' => 'May 30, 2025',
            'text' => 'Completed the National Service Training Program with specialization in Literacy Training Services and is recognized as a member of the National Service Training Corps (R.A. 9163).',
            'img' => 'assets/img/ristel/certificates/nstp.jpg'],
        ['title' => 'JPCS-CCC Secretary', 'type' => 'Certificate of Recognition', 'issuer' => 'Junior Philippine Computer Society - City College of Calapan Chapter', 'date' => 'April 28, 2026',
            'text' => 'Recognized as Secretary for outstanding efforts and dedication that contributed to the success of the JPCS-CCC chapter.',
            'img' => 'assets/img/ristel/certificates/jpcs-secretary.jpg'],
    ];

    public array $leadership = [
        ['title' => 'JPCS-CCC Auditor, 3rd Year', 'text' => 'S.Y. 2026-2027 (current).', 'img' => 'assets/img/ristel/leadership/auditor.svg'],
        ['title' => 'JPCS-CCC Secretary, 2nd Year', 'text' => 'S.Y. 2025-2026.', 'img' => 'assets/img/ristel/certificates/jpcs-secretary.jpg'],
        ['title' => 'JPCS-CCC Assistant Secretary, 1st Year', 'text' => 'S.Y. 2024-2025.', 'img' => 'assets/img/ristel/leadership/assistant-secretary.svg'],
        ['title' => 'Department Officer, First-Year Representative', 'text' => '[Add a short description.]', 'img' => 'assets/img/ristel/leadership/department-officer.svg'],
        ['title' => 'NSTP 1 Coordinator', 'text' => '[Add a short description.]', 'img' => 'assets/img/ristel/leadership/nstp-coordinator.svg'],
        ['title' => 'LVS Organization Member', 'text' => '[Add a short description.]', 'img' => 'assets/img/ristel/leadership/lvs.svg'],
        ['title' => 'Organization Planning and Coordination', 'text' => 'Participation in organization planning, meetings, event preparation, and coordination.', 'img' => 'assets/img/ristel/leadership/planning.svg'],
    ];

    /** Research and coursework. */
    public array $research = [
        ['title' => 'FRAGRANCE', 'text' => 'Group STS project proposal on aromatic rice genetics in Calapan City. Status: Proposal.', 'img' => 'assets/img/ristel/research/fragrance.svg'],
        ['title' => 'Bioplastico / RootPlast', 'text' => 'Group feasibility study on biodegradable plastic bags made from taro starch. Status: [Status to be added].', 'img' => 'assets/img/ristel/research/bioplastico.svg'],
        ['title' => 'Infographics', 'text' => 'Infographics on the CIA Triad, and on Indigenous Science and Technology in the Philippines.', 'img' => 'assets/img/ristel/research/infographics.svg'],
    ];

    /** Put a GitHub repository link in 'repo' to show "View on GitHub" for that project. */
    public array $projects = [
        ['title' => 'Employee Information Management System (EIMS)', 'status' => 'Completed', 'img' => 'assets/img/ristel/projects/eims.svg', 'repo' => '',
            'text' => 'A Java console application with MySQL.'],
        ['title' => 'Smart Trash System', 'status' => '[Status]', 'img' => 'assets/img/ristel/projects/smart-trash.svg', 'repo' => '',
            'text' => 'An ESP32-based smart trash bin integrated with PHP.'],
        ['title' => 'School Clinic Scheduling Management System', 'status' => '[Status]', 'img' => 'assets/img/ristel/projects/clinic-scheduling.svg', 'repo' => '',
            'text' => 'A group project for student appointments and clinic records.'],
        ['title' => 'LoanGuard', 'status' => 'Proposal, with system work started', 'img' => 'assets/img/ristel/projects/loanguard.svg', 'repo' => '',
            'text' => 'A web-based loan management system.'],
        ['title' => 'MusiTrack', 'status' => 'Proposal', 'img' => 'assets/img/ristel/projects/musitrack.svg', 'repo' => '',
            'text' => 'A musical instrument trading management system.'],
        ['title' => 'LibConnect', 'status' => 'Concept', 'img' => 'assets/img/ristel/projects/libconnect.svg', 'repo' => '',
            'text' => 'A library management system.'],
        ['title' => 'CENRD Recording Management', 'status' => 'Prototype', 'img' => 'assets/img/ristel/projects/cenrd.svg', 'repo' => '',
            'text' => 'A records management system.'],
        ['title' => 'SiCaf', 'status' => '[Status]', 'img' => 'assets/img/ristel/projects/sicaf.svg', 'repo' => '',
            'text' => 'An information system project.'],
        ['title' => 'Personal Portfolio Website', 'status' => 'Ongoing', 'img' => 'assets/img/ristel/projects/portfolio.svg', 'repo' => '',
            'text' => 'Showcases my skills, achievements, and experiences.'],
    ];

    /** Student and community activities. */
    public array $orgs = [
        'CONNECT Tutorial Program: participated in planning a tutorial program for first-year BSIS students',
        'DIGITAL Bootcamp: participated in planning a technology bootcamp for second-year BSIS students',
        'Community outreach, including school supplies and book donations',
        'Free tutorials and basic computer skills assistance',
    ];

    public array $favorites = [
        ['title' => 'Music', 'text' => 'Tahanan (El Manu)', 'img' => 'assets/img/ristel/favorites/music.jpg'],
        ['title' => 'K-pop Groups', 'text' => 'BTS, BLACKPINK', 'img' => 'assets/img/ristel/favorites/kpop.jpg'],
        ['title' => 'Movies', 'text' => 'K-drama movies, zombie movies', 'img' => 'assets/img/ristel/favorites/movies.jpg'],
        ['title' => 'Actor', 'text' => 'Lee Dong-min (Cha Eun-woo)', 'img' => 'assets/img/ristel/favorites/actor.jpg'],
        ['title' => 'Actress', 'text' => 'Maja Salvador', 'img' => 'assets/img/ristel/favorites/actress.jpg'],
        ['title' => 'Food', 'text' => 'Tinola, sisig, fried chicken, spaghetti, shrimp, fish, ampalaya, eggplant, vegetables, sweet potatoes, fries, street food, banana, leche flan', 'img' => 'assets/img/ristel/favorites/food.jpg'],
        ['title' => 'Hobbies', 'text' => 'Watching movies, dancing, singing', 'img' => 'assets/img/ristel/favorites/hobbies.jpg'],
        ['title' => 'Color', 'text' => 'Yellow', 'img' => 'assets/img/ristel/favorites/color.jpg'],
        ['title' => 'Place', 'text' => 'Bahay (home)', 'img' => 'assets/img/ristel/favorites/place.jpg'],
        ['title' => 'Person', 'text' => 'Rhojay Shane F. Hife', 'img' => 'assets/img/ristel/favorites/person.jpg'],
        ['title' => 'Quote', 'text' => '“Do not do unto others what you do not want others to do unto you.”', 'img' => 'assets/img/ristel/favorites/quote.jpg'],
        ['title' => 'Activities', 'text' => 'Traveling, bonding, exploring', 'img' => 'assets/img/ristel/favorites/activities.jpg'],
        ['title' => 'Books and Authors', 'text' => 'El Filibusterismo (Jose Rizal)', 'img' => 'assets/img/ristel/favorites/books.jpg'],
        ['title' => 'Memories with Family and Friends', 'text' => '[Add a caption for this photo]', 'img' => 'assets/img/ristel/favorites/memories.jpg'],
    ];

    public array $education = [
        ['level' => 'Tertiary Education', 'title' => 'Bachelor of Science in Information Systems, BSIS 3B, Third Year', 'school' => 'City College of Calapan, Guinobatan, Calapan City', 'years' => 'S.Y. 2024 - Present', 'note' => ''],
        ['level' => 'Secondary Education', 'title' => '', 'school' => 'Community Vocational High School, Masipit, Calapan City', 'years' => 'S.Y. 2018 - 2024', 'note' => ''],
        ['level' => 'Primary Education', 'title' => '', 'school' => 'N. Aboboto Elementary School, Sapul, Calapan City', 'years' => 'S.Y. 2012 - 2018', 'note' => ''],
    ];

    /** Shown under "Leadership Background" in the About section. */
    public array $leadList = [
        'JPCS-CCC Auditor, 3rd Year (S.Y. 2026-2027, current)',
        'JPCS-CCC Secretary, 2nd Year (S.Y. 2025-2026)',
        'JPCS-CCC Assistant Secretary, 1st Year (S.Y. 2024-2025)',
    ];

    /** Shown under "Future Goals" in the About section. */
    public array $goals = [
        'Short-term: Improve my programming skills.',
        'Short-term: Gain more knowledge about information systems.',
        'Short-term: Complete meaningful academic projects.',
        'Short-term: Develop my communication and leadership abilities.',
        'Long-term: Become a successful IT professional.',
        'Long-term: Develop useful information systems.',
        'Long-term: Gain professional experience.',
        'Long-term: Use technology to help people and communities.',
        'Long-term: Continue learning about new technologies.',
    ];

    /** Optional extra About content (family, values, motto). Other portfolios may leave this out. */
    public array $extra = [
        'family' => [
            ['relation' => 'Mother',  'name' => 'Maristel Q. Dela Cruz'],
            ['relation' => 'Father',  'name' => 'Melvin R. Dela Cruz'],
            ['relation' => 'Brother', 'name' => 'Carl Angelo Q. Dela Cruz'],
        ],
        'values' => 'Responsibility, respect, honesty, discipline, teamwork, leadership, perseverance',
        'motto'  => 'Every experience is a step toward becoming a better version of myself.',
    ];
}
