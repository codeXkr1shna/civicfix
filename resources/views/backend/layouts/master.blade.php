<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "inverse-surface": "#2d3135",
                        "surface-variant": "#e0e3e8",
                        "on-error-container": "#93000a",
                        "primary": "#003f87",
                        "primary-container": "#0056b3",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#5b646b",
                        "on-primary-fixed-variant": "#004491",
                        "tertiary-fixed-dim": "#c4c7ca",
                        "surface-bright": "#f7f9ff",
                        "on-primary": "#ffffff",
                        "tertiary-fixed": "#e0e3e6",
                        "tertiary-container": "#55595c",
                        "on-secondary-fixed": "#141d23",
                        "secondary-container": "#d8e1ea",
                        "on-error": "#ffffff",
                        "surface-tint": "#115cb9",
                        "surface-container": "#ebeef3",
                        "on-primary-container": "#bbd0ff",
                        "surface-container-highest": "#e0e3e8",
                        "secondary-fixed": "#dbe4ed",
                        "primary-fixed-dim": "#acc7ff",
                        "outline-variant": "#c2c6d4",
                        "on-secondary-fixed-variant": "#3f484f",
                        "on-tertiary-container": "#ccd0d3",
                        "on-tertiary-fixed-variant": "#43474a",
                        "background": "#f7f9ff",
                        "surface-container-low": "#f1f4f9",
                        "on-surface-variant": "#424752",
                        "on-primary-fixed": "#001a40",
                        "on-tertiary-fixed": "#181c1e",
                        "on-background": "#181c20",
                        "surface-container-high": "#e5e8ee",
                        "primary-fixed": "#d7e2ff",
                        "inverse-primary": "#acc7ff",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#bfc8d0",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d7dadf",
                        "surface": "#f7f9ff",
                        "inverse-on-surface": "#eef1f6",
                        "tertiary": "#3e4244",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#575f67",
                        "on-surface": "#181c20",
                        "outline": "#727784",
                        "error": "#ba1a1a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "unit": "4px",
                        "stack-sm": "8px",
                        "container-max": "1280px",
                        "stack-md": "16px",
                        "gutter": "24px",
                        "stack-lg": "32px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", { "lineHeight": "1", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "1.4", "fontWeight": "500" }],
                        "headline-lg": ["28px", { "lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "headline-xl": ["36px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-md": ["20px", { "lineHeight": "1.4", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-background text-on-background">
    <!-- SideNavBar -->
    @include('backend.includes.sidebar')
    <!-- Main Content Area -->
    <div class="ml-64 min-h-screen flex flex-col">
        <!-- TopAppBar -->
        @include('backend.includes.header')
        <!-- Page Canvas -->
        @yield('content')
    </div>
    @stack('scripts')
</body>

</html>