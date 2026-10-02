<?php

namespace App\Helpers;

class MenuHelper
{
    public static function getMainNavItems()
    {
        static $mainNavCache = null;
        if ($mainNavCache !== null) {
            return $mainNavCache;
        }

        $coursesSubItems = [];

        if (auth()->check()) {
            $teachingIds = auth()->user()->getAllTeachingCourseIds();
            $courses = !empty($teachingIds)
                ? \App\Models\Course::whereIn('id', $teachingIds)->with('meetings')->orderBy('name')->get()
                : collect();

            foreach ($courses as $course) {
                $meetingsSubItems = [];
                foreach ($course->meetings->sortBy('meeting_number') as $m) {
                    $meetingsSubItems[] = [
                        'name' => 'Pertemuan ' . $m->meeting_number . ': ' . $m->title,
                        'path' => '/dosen/courses/' . $course->id . '#meeting-' . $m->id,
                        'meeting_id' => $m->id,
                    ];
                }

                $coursesSubItems[] = [
                    'name' => $course->name . ' (' . $course->code . ')',
                    'path' => '/dosen/courses/' . $course->id,
                    'course_id' => $course->id,
                    'subItems' => $meetingsSubItems,
                ];
            }
        }

        $mainNavCache = [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/dosen/dashboard',
            ],
            [
                'icon' => 'forms',
                'name' => 'Mata Kuliah',
                'path' => '/dosen/courses',
                'subItems' => $coursesSubItems,
            ],
            [
                'icon' => 'ai-assistant',
                'name' => 'AR Asset Library',
                'path' => '/dosen/ar-assets',
            ],
            [
                'icon' => 'forms',
                'name' => 'Bank Soal',
                'path' => '/dosen/question-banks',
            ],
        ];

        return $mainNavCache;
    }

    public static function getStudentNavItems()
    {
        static $studentNavCache = null;
        if ($studentNavCache !== null) {
            return $studentNavCache;
        }

        $studentCoursesSubItems = [];

        if (auth()->check()) {
            $studentCourses = auth()->user()->enrolledCourses()->with('meetings')->orderBy('name')->get();
            foreach ($studentCourses as $course) {
                $meetingsSubItems = [];
                foreach ($course->meetings->sortBy('meeting_number') as $m) {
                    $meetingsSubItems[] = [
                        'name' => 'Pertemuan ' . $m->meeting_number . ': ' . $m->title,
                        'path' => '/student/meetings/' . $m->id,
                        'meeting_id' => $m->id,
                    ];
                }

                $studentCoursesSubItems[] = [
                    'name' => $course->name . ' (' . $course->code . ')',
                    'path' => '/student/courses/' . $course->id,
                    'course_id' => $course->id,
                    'subItems' => $meetingsSubItems,
                ];
            }
        }

        $studentNavCache = [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => '/student/dashboard',
            ],
            [
                'icon' => 'forms',
                'name' => 'Course Saya',
                'path' => '/student/courses',
                'subItems' => $studentCoursesSubItems,
            ],
            [
                'icon' => 'forms',
                'name' => 'Tugas',
                'path' => '/student/assignments',
            ],
            [
                'icon' => 'ai-assistant',
                'name' => 'Progress',
                'path' => '/student/progress',
            ],
        ];

        return $studentNavCache;
    }

    public static function getAdminNavItems()
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard Admin',
                'path' => '/admin/dashboard',
            ],
            [
                'icon' => 'users',
                'name' => 'Kelola Pengguna',
                'path' => '/admin/users',
            ],
            [
                'icon' => 'forms',
                'name' => 'Kelola Mata Kuliah',
                'path' => '/admin/courses',
            ],
            [
                'icon' => 'ai-assistant',
                'name' => 'AR Asset Global',
                'path' => '/admin/ar-assets',
            ],
            [
                'icon' => 'reports',
                'name' => 'Laporan & Log',
                'path' => '/admin/reports',
            ],
        ];
    }

    public static function getOthersItems()
    {
        $profilePath = '/profile';
        if (auth()->check()) {
            if (auth()->user()->isMahasiswa()) {
                $profilePath = '/student/profile';
            }
        }

        return [
            [
                'icon' => 'user-profile',
                'name' => 'User Profile',
                'path' => $profilePath,
            ],
        ];
    }

    public static function getMenuGroups()
    {
        if (auth()->check()) {
            if (auth()->user()->isAdmin()) {
                return [
                    [
                        'title' => 'Admin Panel',
                        'items' => self::getAdminNavItems()
                    ],
                    [
                        'title' => 'Menu Lainnya',
                        'items' => self::getOthersItems()
                    ]
                ];
            }

            if (auth()->user()->isMahasiswa()) {
                return [
                    [
                        'title' => 'LMS Mahasiswa',
                        'items' => self::getStudentNavItems()
                    ],
                    [
                        'title' => 'Menu Lainnya',
                        'items' => self::getOthersItems()
                    ]
                ];
            }
        }

        return [
            [
                'title' => 'LMS Dosen',
                'items' => self::getMainNavItems()
            ],
            [
                'title' => 'Menu Lainnya',
                'items' => self::getOthersItems()
            ]
        ];
    }

    public static function isActive($path)
    {
        return request()->is(ltrim($path, '/'));
    }

    public static function getIconSvg($iconName)
    {
        $icons = [
            'dashboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5ZM5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5ZM4.75 15C4.75 14.5858 5.08579 14.25 5.5 14.25H9C9.41421 14.25 9.75 14.5858 9.75 15V18.5C9.75 18.9142 9.41421 19.25 9 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V15ZM12.75 5.5C12.75 4.25736 13.7574 3.25 15 3.25H18.5C19.7426 3.25 20.75 4.25736 20.75 5.5V8.99998C20.75 10.2426 19.7426 11.25 18.5 11.25H15C13.7574 11.25 12.75 10.2426 12.75 8.99998V5.5ZM15 4.75C14.5858 4.75 14.25 5.08579 15 4.75H18.5C18.9142 9.74998 19.25 9.41419 19.25 8.99998V5.5C19.25 5.08579 18.9142 4.75 18.5 4.75H15ZM15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15ZM14.25 15C14.25 14.5858 14.5858 14.25 15 14.25H18.5C18.9142 14.25 19.25 14.5858 19.25 15V18.5C19.25 18.9142 18.9142 19.25 18.5 19.25H15C14.5858 19.25 14.25 18.9142 14.25 18.5V15Z" fill="currentColor"></path></svg>',
            'ai-assistant' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18.75 2.42969V7.70424M9.42261 13.673C10.0259 14.4307 10.9562 14.9164 12 14.9164C13.0438 14.9164 13.9742 14.4307 14.5775 13.673M20 12V18.5C20 19.3284 19.3284 20 18.5 20H5.5C4.67157 20 4 19.3284 4 18.5V12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M18.75 2.42969V2.43969M9.50391 9.875L9.50391 9.885M14.4961 9.875V9.885" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
            'forms' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H18.5001C19.7427 20.75 20.7501 19.7426 20.7501 18.5V5.5C20.7501 4.25736 19.7427 3.25 18.5001 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H18.5001C18.9143 4.75 19.2501 5.08579 19.2501 5.5V18.5C19.2501 18.9142 18.9143 19.25 18.5001 19.25H5.5C5.08579 19.25 4.75 18.9142 4.75 18.5V5.5ZM6.25005 9.7143C6.25005 9.30008 6.58583 8.9643 7.00005 8.9643L17 8.96429C17.4143 8.96429 17.75 9.30008 17.75 9.71429C17.75 10.1285 17.4143 10.4643 17 10.4643L7.00005 10.4643C6.58583 10.4643 6.25005 10.1285 6.25005 9.7143ZM6.25005 14.2857C6.25005 13.8715 6.58583 13.5357 7.00005 13.5357H17C17.4143 13.5357 17.75 13.8715 17.75 14.2857C17.75 14.6999 17.4143 15.0357 17 15.0357H7.00005C6.58583 15.0357 6.25005 14.6999 6.25005 14.2857Z" fill="currentColor"></path></svg>',
            'users' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            'reports' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
            'calendar' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M8 2C8.41421 2 8.75 2.33579 8.75 2.75V3.75H15.25V2.75C15.25 2.33579 15.5858 2 16 2C16.4142 2 16.75 2.33579 16.75 2.75V3.75H18.5C19.7426 3.75 20.75 4.75736 20.75 6V9V19C20.75 20.2426 19.7426 21.25 18.5 21.25H5.5C4.25736 21.25 3.25 20.2426 3.25 19V9V6C3.25 4.75736 4.25736 3.75 5.5 3.75H7.25V2.75C7.25 2.33579 7.58579 2 8 2ZM8 5.25H5.5C5.08579 5.25 4.75 5.58579 4.75 6V8.25H19.25V6C19.25 5.58579 18.9142 5.25 18.5 5.25H16H8ZM19.25 9.75H4.75V19C4.75 19.4142 5.08579 19.75 5.5 19.75H18.5C18.9142 19.75 19.25 19.4142 19.25 19V9.75Z" fill="currentColor"></path></svg>',
            'user-profile' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z" fill="currentColor"></path></svg>',
        ];

        return $icons[$iconName] ?? '<svg width="1em" height="1em" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/></svg>';
    }
}
