<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // Simple session check
    }

    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function dashboard()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'stats' => [
                ['title' => 'Total Users', 'value' => '12,847', 'change' => '+15.3%', 'color' => 'blue'],
                ['title' => 'Active Roadmaps', 'value' => '8,432', 'change' => '+8.7%', 'color' => 'green'],
                ['title' => 'Skills Mastered', 'value' => '45,891', 'change' => '+22.1%', 'color' => 'purple'],
                ['title' => 'Career Matches', 'value' => '3,247', 'change' => '+12.5%', 'color' => 'orange']
            ],
            'recentUsers' => [
                ['name' => 'Alice Johnson', 'email' => 'alice@email.com', 'career' => 'Data Scientist', 'progress' => 78],
                ['name' => 'Bob Smith', 'email' => 'bob@email.com', 'career' => 'Full Stack Developer', 'progress' => 65],
                ['name' => 'Carol Davis', 'email' => 'carol@email.com', 'career' => 'UX Designer', 'progress' => 89],
                ['name' => 'David Wilson', 'email' => 'david@email.com', 'career' => 'DevOps Engineer', 'progress' => 43]
            ],
            'topSkills' => [
                ['name' => 'JavaScript', 'users' => 3247, 'growth' => '+18%'],
                ['name' => 'Python', 'users' => 2891, 'growth' => '+24%'],
                ['name' => 'React', 'users' => 2456, 'growth' => '+15%'],
                ['name' => 'SQL', 'users' => 2234, 'growth' => '+12%'],
                ['name' => 'AWS', 'users' => 1987, 'growth' => '+31%']
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function users()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'users' => [
                [
                    'id' => 1,
                    'name' => 'Alice Johnson',
                    'email' => 'alice@email.com',
                    'career' => 'Data Scientist',
                    'skills_count' => 15,
                    'projects_count' => 8,
                    'progress' => 78,
                    'joined' => '2024-01-15',
                    'status' => 'active'
                ],
                [
                    'id' => 2,
                    'name' => 'Bob Smith',
                    'email' => 'bob@email.com',
                    'career' => 'Full Stack Developer',
                    'skills_count' => 22,
                    'projects_count' => 12,
                    'progress' => 65,
                    'joined' => '2024-02-03',
                    'status' => 'active'
                ],
                [
                    'id' => 3,
                    'name' => 'Carol Davis',
                    'email' => 'carol@email.com',
                    'career' => 'UX Designer',
                    'skills_count' => 18,
                    'projects_count' => 15,
                    'progress' => 89,
                    'joined' => '2024-01-28',
                    'status' => 'active'
                ],
                [
                    'id' => 4,
                    'name' => 'David Wilson',
                    'email' => 'david@email.com',
                    'career' => 'DevOps Engineer',
                    'skills_count' => 20,
                    'projects_count' => 6,
                    'progress' => 43,
                    'joined' => '2024-03-10',
                    'status' => 'inactive'
                ]
            ]
        ];

        return view('admin.users', compact('data'));
    }

    public function skills()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'skills' => [
                [
                    'id' => 1,
                    'name' => 'JavaScript',
                    'category' => 'Programming Languages',
                    'difficulty' => 'Intermediate',
                    'users_count' => 3247,
                    'avg_proficiency' => 72,
                    'growth' => '+18%',
                    'status' => 'active'
                ],
                [
                    'id' => 2,
                    'name' => 'Python',
                    'category' => 'Programming Languages',
                    'difficulty' => 'Beginner',
                    'users_count' => 2891,
                    'avg_proficiency' => 68,
                    'growth' => '+24%',
                    'status' => 'active'
                ],
                [
                    'id' => 3,
                    'name' => 'React',
                    'category' => 'Frontend Frameworks',
                    'difficulty' => 'Intermediate',
                    'users_count' => 2456,
                    'avg_proficiency' => 75,
                    'growth' => '+15%',
                    'status' => 'active'
                ],
                [
                    'id' => 4,
                    'name' => 'Machine Learning',
                    'category' => 'Data Science',
                    'difficulty' => 'Advanced',
                    'users_count' => 1543,
                    'avg_proficiency' => 58,
                    'growth' => '+35%',
                    'status' => 'active'
                ]
            ],
            'categories' => [
                'Programming Languages',
                'Frontend Frameworks',
                'Backend Frameworks',
                'Data Science',
                'Cloud Computing',
                'DevOps',
                'Design',
                'Project Management'
            ]
        ];

        return view('admin.skills', compact('data'));
    }

    public function careers()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'careers' => [
                [
                    'id' => 1,
                    'title' => 'Full Stack Developer',
                    'category' => 'Software Development',
                    'users_pursuing' => 1247,
                    'avg_completion_time' => '8 months',
                    'required_skills' => 15,
                    'avg_salary' => '$85,000',
                    'demand' => 'High',
                    'status' => 'active'
                ],
                [
                    'id' => 2,
                    'title' => 'Data Scientist',
                    'category' => 'Data Science',
                    'users_pursuing' => 891,
                    'avg_completion_time' => '12 months',
                    'required_skills' => 18,
                    'avg_salary' => '$95,000',
                    'demand' => 'Very High',
                    'status' => 'active'
                ],
                [
                    'id' => 3,
                    'title' => 'UX Designer',
                    'category' => 'Design',
                    'users_pursuing' => 634,
                    'avg_completion_time' => '6 months',
                    'required_skills' => 12,
                    'avg_salary' => '$75,000',
                    'demand' => 'High',
                    'status' => 'active'
                ],
                [
                    'id' => 4,
                    'title' => 'DevOps Engineer',
                    'category' => 'Infrastructure',
                    'users_pursuing' => 456,
                    'avg_completion_time' => '10 months',
                    'required_skills' => 20,
                    'avg_salary' => '$92,000',
                    'demand' => 'Very High',
                    'status' => 'active'
                ]
            ]
        ];

        return view('admin.careers', compact('data'));
    }

    public function roadmaps()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'roadmaps' => [
                [
                    'id' => 1,
                    'user' => 'Alice Johnson',
                    'career' => 'Data Scientist',
                    'total_skills' => 18,
                    'completed_skills' => 14,
                    'progress' => 78,
                    'estimated_completion' => '2024-06-15',
                    'created_at' => '2024-01-15',
                    'status' => 'in_progress'
                ],
                [
                    'id' => 2,
                    'user' => 'Bob Smith',
                    'career' => 'Full Stack Developer',
                    'total_skills' => 15,
                    'completed_skills' => 10,
                    'progress' => 67,
                    'estimated_completion' => '2024-07-20',
                    'created_at' => '2024-02-03',
                    'status' => 'in_progress'
                ],
                [
                    'id' => 3,
                    'user' => 'Carol Davis',
                    'career' => 'UX Designer',
                    'total_skills' => 12,
                    'completed_skills' => 11,
                    'progress' => 92,
                    'estimated_completion' => '2024-05-10',
                    'created_at' => '2024-01-28',
                    'status' => 'near_completion'
                ],
                [
                    'id' => 4,
                    'user' => 'David Wilson',
                    'career' => 'DevOps Engineer',
                    'total_skills' => 20,
                    'completed_skills' => 8,
                    'progress' => 40,
                    'estimated_completion' => '2024-12-15',
                    'created_at' => '2024-03-10',
                    'status' => 'in_progress'
                ]
            ]
        ];

        return view('admin.roadmaps', compact('data'));
    }

    public function projects()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'projects' => [
                [
                    'id' => 1,
                    'title' => 'E-commerce Analytics Dashboard',
                    'user' => 'Alice Johnson',
                    'skills' => ['Python', 'Pandas', 'Matplotlib', 'SQL'],
                    'description' => 'Built a comprehensive analytics dashboard for e-commerce data visualization and insights.',
                    'url' => 'https://github.com/alice/ecommerce-dashboard',
                    'has_url' => true,
                    'status' => 'completed',
                    'created_at' => '2024-02-15'
                ],
                [
                    'id' => 2,
                    'title' => 'React Task Management App',
                    'user' => 'Bob Smith',
                    'skills' => ['React', 'Node.js', 'MongoDB', 'Express'],
                    'description' => 'Full-stack task management application with real-time updates and user authentication.',
                    'url' => 'https://taskmanager.bobsmith.dev',
                    'has_url' => true,
                    'status' => 'completed',
                    'created_at' => '2024-03-01'
                ],
                [
                    'id' => 3,
                    'title' => 'Mobile App UI/UX Redesign',
                    'user' => 'Carol Davis',
                    'skills' => ['Figma', 'User Research', 'Prototyping', 'Usability Testing'],
                    'description' => 'Complete redesign of a mobile banking app focusing on accessibility and user experience.',
                    'url' => '',
                    'has_url' => false,
                    'status' => 'in_progress',
                    'created_at' => '2024-03-20'
                ],
                [
                    'id' => 4,
                    'title' => 'Kubernetes Deployment Pipeline',
                    'user' => 'David Wilson',
                    'skills' => ['Kubernetes', 'Docker', 'Jenkins', 'AWS'],
                    'description' => 'Automated CI/CD pipeline for microservices deployment using Kubernetes and Jenkins.',
                    'url' => 'https://github.com/davidw/k8s-pipeline',
                    'has_url' => true,
                    'status' => 'completed',
                    'created_at' => '2024-01-10'
                ]
            ]
        ];

        return view('admin.projects', compact('data'));
    }

    public function analytics()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'userGrowth' => [
                ['month' => 'Jan', 'users' => 8500],
                ['month' => 'Feb', 'users' => 9200],
                ['month' => 'Mar', 'users' => 10100],
                ['month' => 'Apr', 'users' => 11300],
                ['month' => 'May', 'users' => 12847]
            ],
            'skillPopularity' => [
                ['skill' => 'JavaScript', 'percentage' => 25.4],
                ['skill' => 'Python', 'percentage' => 22.6],
                ['skill' => 'React', 'percentage' => 19.2],
                ['skill' => 'SQL', 'percentage' => 17.4],
                ['skill' => 'AWS', 'percentage' => 15.4]
            ],
            'careerDistribution' => [
                ['career' => 'Full Stack Developer', 'count' => 3247],
                ['career' => 'Data Scientist', 'count' => 2891],
                ['career' => 'UX Designer', 'count' => 2156],
                ['career' => 'DevOps Engineer', 'count' => 1834],
                ['career' => 'Mobile Developer', 'count' => 1456]
            ]
        ];

        return view('admin.analytics', compact('data'));
    }

    public function content()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'content' => [
                [
                    'id' => 1,
                    'title' => 'Getting Started with Data Science',
                    'type' => 'Tutorial',
                    'category' => 'Data Science',
                    'status' => 'published',
                    'views' => 1247,
                    'author' => 'Content Team',
                    'created_at' => '2024-03-15'
                ],
                [
                    'id' => 2,
                    'title' => 'React Best Practices Guide',
                    'type' => 'Guide',
                    'category' => 'Frontend Development',
                    'status' => 'published',
                    'views' => 2156,
                    'author' => 'Tech Writers',
                    'created_at' => '2024-03-10'
                ],
                [
                    'id' => 3,
                    'title' => 'UX Design Principles',
                    'type' => 'Course',
                    'category' => 'Design',
                    'status' => 'draft',
                    'views' => 0,
                    'author' => 'Design Team',
                    'created_at' => '2024-03-25'
                ]
            ]
        ];

        return view('admin.content', compact('data'));
    }

    public function settings()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $data = [
            'settings' => [
                'site_name' => 'SkillPath',
                'site_description' => 'AI-powered skill enhancement platform',
                'admin_email' => 'admin@skillpath.com',
                'maintenance_mode' => false,
                'registration_enabled' => true,
                'email_notifications' => true,
                'analytics_tracking' => true
            ]
        ];

        return view('admin.settings', compact('data'));
    }
}