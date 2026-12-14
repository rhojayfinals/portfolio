<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * "Our School" page content: City College of Calapan (shown at /school).
 */
class School extends BaseConfig
{
    public string $name = 'City College of Calapan';

    public string $note = 'Brgy. Guinobatan, Calapan City, Oriental Mindoro';

    public string $vision = 'A center of quality and equitable education in the 21st century for environmentally responsible, culture advocate, morally upright, and empowered citizens.';

    public string $missionIntro = 'In the pursuit of the vision of City College of Calapan as an educational institution subscribing to the total development of the youth, the following are the mission statements of City College of Calapan:';

    public array $missions = [
        'To provide opportunities and a learning environment that nurtures critical thinking and innovation, interdisciplinary studies, and global perspectives into industry-aligned curricula.',
        'To conduct and disseminate research on diverse issues for the progress of Calapan City and in response to the UN Sustainable Development Goals.',
        'To deliver responsive and sustainable extension services to address the diverse needs of communities through collaboration with partners and stakeholders.',
    ];

    public string $philosophy = 'A diverse and empowered community of transformed self-determined lifelong learners.';

    public string $goals = 'Catalyst of Community Change through Discipline, Leadership, and Character';
}
