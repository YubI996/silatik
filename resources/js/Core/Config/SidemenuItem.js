export const navItems = [
    {
        label: "Home",
        href: "/dashboard",
        icon: "home"
    },
    {
        "label": "Aduan Masyarakat",
        "href": "/service",
        "icon": "briefcase",
        "permission": "my_request.browse | request.browse | assignment.browse",
        submenu:[
            {
                label: 'Penugasan',
                href: '/assignment',
                permission: 'assignment.browse',
            },
            {
                label: 'Aduan Masyarakat',
                href: '/requests',
                permission: 'request.browse',
            },
            {
                label: 'Aduan Saya',
                href: '/my-requests',
                permission: 'my_request.browse',
            }
        ]
    },
    {
        "label": "Master Data",
        "href": "/master",
        "icon": "inbox-stack",
        "permission": "report_catalog.browse | object_pelaporan.browse | opd.browse | bagian.browse | pertanyaan.browse",
        submenu:[
            {
                label: 'Katalog Aduan',
                href: '/report-catalogs',
                permission: 'report_catalog.browse',
            },
            {
                label: 'Object Pelaporan',
                href: '/object-pelaporans',
                permission: 'object_pelaporan.browse',
            },
            {
                label: 'Pertanyaan Aduan',
                href: '/pertanyaans',
                permission: 'pertanyaan.browse',
            },
            {
                label: 'OPD',
                href: '/opds',
                permission: 'opd.browse',
            },
            {
                label: 'Bagian',
                href: '/bagians',
                permission: 'bagian.browse',
            },
            {
                label: 'Banner',
                href: '/banners',
                permission: 'banner.browse',
            },
            {
                label: 'FAQ',
                href: '/faqs',
                permission: 'faq.browse',
            },
        ]
    },
    {
        "label": "Laporan",
        "href": "/report",
        "icon": "document-chart-bar",
        "permission": "report.browse",
        submenu:[
            {
                label: 'Laporan',
                href: '/report',
                permission: 'report.browse',
            },
            {
                label: 'Laporan Petugas',
                href: '/report-generate',
                permission: 'report.browse',
            },
        ]
    },
    {
        label: "User Management",
        href: "/users",
        icon: "users",
        permission: "user.browse | role.browse | user_log.browse",
        submenu:[
            {
                label: "User",
                href: "/user",
                permission: "user.browse",
            },
            {
                label: "Role & Hak Akses",
                href: "/role-and-permission",
                permission: "role.browse",
            },
            {
                label: "User Log",
                href: "/user-log",
                permission: "user_log.browse",
            },
        ]
    },
    {
        label: "Survei Management",
        href: "/survei",
        icon: "cube",
        permission: "pertanyaan_survei.browse | survei.browse",
        submenu:[
            {
                label: 'Pertanyaan Survei',
                href: '/pertanyaan-surveis',
                permission: 'pertanyaan_survei.browse',
            },
            {
                label: 'Survei',
                href: '/surveis',
                permission: 'survei.browse',
            },
        ]
    },
];