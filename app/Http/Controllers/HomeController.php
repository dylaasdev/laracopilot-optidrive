<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'features' => [
                [
                    'title' => 'Smart Skill Assessment',
                    'description' => 'AI-powered skill evaluation to identify your current capabilities and knowledge gaps.',
                    'icon' => 'brain'
                ],
                [
                    'title' => 'Personalized Roadmaps',
                    'description' => 'Custom learning paths generated based on your skills and career aspirations.',
                    'icon' => 'route'
                ],
                [
                    'title' => 'Project Portfolio',
                    'description' => 'Showcase your work and track project completion to demonstrate skill progression.',
                    'icon' => 'folder'
                ],
                [
                    'title' => 'Progress Analytics',
                    'description' => 'Detailed insights into your learning journey with visual progress tracking.',
                    'icon' => 'chart'
                ],
                [
                    'title' => 'Career Matching',
                    'description' => 'Discover how close you are to your dream career with skill gap analysis.',
                    'icon' => 'target'
                ],
                [
                    'title' => 'Skill Verification',
                    'description' => 'Validate your expertise through peer reviews and project assessments.',
                    'icon' => 'shield'
                ]
            ],
            'testimonials' => [
                [
                    'name' => 'Sarah Chen',
                    'role' => 'Full Stack Developer',
                    'content' => 'SkillPath helped me transition from marketing to development in just 8 months. The personalized roadmap was exactly what I needed.',
                    'avatar' => 'SC'
                ],
                [
                    'name' => 'Marcus Rodriguez',
                    'role' => 'Data Scientist',
                    'content' => 'The analytics dashboard showed me exactly which skills I was missing for my dream job. Now I\'m working at Google!',
                    'avatar' => 'MR'
                ],
                [
                    'name' => 'Emma Thompson',
                    'role' => 'UX Designer',
                    'content' => 'The project portfolio feature helped me showcase my work professionally. I got 3 job offers within a month!',
                    'avatar' => 'ET'
                ]
            ],
            'stats' => [
                ['number' => '50K+', 'label' => 'Active Learners'],
                ['number' => '200+', 'label' => 'Career Paths'],
                ['number' => '95%', 'label' => 'Success Rate'],
                ['number' => '24/7', 'label' => 'AI Support']
            ]
        ];

        return view('welcome', compact('data'));
    }
}