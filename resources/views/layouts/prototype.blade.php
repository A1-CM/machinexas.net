<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#FAFAF8">
  <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
  <meta name="description" content="@yield('description', 'Everyday money skills and household budgeting, in a calm and clear workspace.')">
  <title>@yield('title', 'Machinexas — money clarity')</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'accent': '#B5B9F0',
        'success': '#408175',
        'on-success': '#FFFFFF',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'light-primary': '#2E4540',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#408175',
        'light-on-primary-container': '#FFFFFF',
        'light-secondary': '#408175',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#E6E7FA',
        'light-on-secondary-container': '#2E4540',
        'light-tertiary': '#B5B9F0',
        'light-on-tertiary': '#0B0909',
        'light-tertiary-container': '#E6E7FA',
        'light-on-tertiary-container': '#2E4540',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FAFAF8',
        'light-on-background': '#0B0909',
        'light-surface': '#FAFAF8',
        'light-surface-dim': '#E8EAE7',
        'light-surface-bright': '#FAFAF8',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F4F5F2',
        'light-surface-container': '#EEF0ED',
        'light-surface-container-high': '#E8EAE7',
        'light-surface-container-highest': '#E2E5E1',
        'light-on-surface': '#0B0909',
        'light-surface-variant': '#E6E7FA',
        'light-on-surface-variant': '#2E4540',
        'light-outline': '#73827D',
        'light-outline-variant': '#D3DAD7',
        'light-inverse-surface': '#2E4540',
        'light-inverse-on-surface': '#FAFAF8',
        'light-inverse-primary': '#B5B9F0',
        'dark-primary': '#B5B9F0',
        'dark-on-primary': '#0B0909',
        'dark-primary-container': '#408175',
        'dark-on-primary-container': '#FFFFFF',
        'dark-secondary': '#80AFA5',
        'dark-on-secondary': '#0B0909',
        'dark-secondary-container': '#2E4540',
        'dark-on-secondary-container': '#E6E7FA',
        'dark-tertiary': '#B5B9F0',
        'dark-on-tertiary': '#0B0909',
        'dark-tertiary-container': '#2E4540',
        'dark-on-tertiary-container': '#E6E7FA',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#0B0909',
        'dark-on-background': '#FAFAF8',
        'dark-surface': '#0B0909',
        'dark-surface-dim': '#0B0909',
        'dark-surface-bright': '#2E4540',
        'dark-surface-container-lowest': '#121A18',
        'dark-surface-container-low': '#18211F',
        'dark-surface-container': '#1D2A27',
        'dark-surface-container-high': '#243632',
        'dark-surface-container-highest': '#2E4540',
        'dark-on-surface': '#FAFAF8',
        'dark-surface-variant': '#2E4540',
        'dark-on-surface-variant': '#D3DAD7',
        'dark-outline': '#73827D',
        'dark-outline-variant': '#2E4540',
        'dark-inverse-surface': '#FAFAF8',
        'dark-inverse-on-surface': '#0B0909',
        'dark-inverse-primary': '#2E4540',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '6px',
        'md': '8px',
        'lg': '12px',
        'xl': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Fraunces"', 'sans-serif'],
        'headline': ['"Fraunces"', 'sans-serif'],
        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
        'body': ['"Plus Jakarta Sans"', 'sans-serif'],
        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
        'mono': ['"IBM Plex Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.75px', fontWeight: '600' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-md': ['26px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['17px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'mono-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.3px', fontWeight: '600' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;1,9..144,600&amp;family=IBM+Plex+Mono:wght@500;600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
  @vite('resources/js/site-widgets.jsx')

</head>
<body class="@yield('body-class', 'bg-light-surface text-light-on-surface font-body antialiased overflow-x-hidden')">
@yield('content')
@include('components.public-chat-widget')
@include('components.cookie-consent-banner')
</body>
</html>
