<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#F6FAFB">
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
        'accent': '#0D9488',
        'success': '#0D7A5F',
        'on-success': '#FFFFFF',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'light-primary': '#005284',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0E6BA8',
        'light-on-primary-container': '#D5E8FF',
        'light-secondary': '#006A61',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#86F2E4',
        'light-on-secondary-container': '#006F66',
        'light-tertiary': '#774100',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#9A5600',
        'light-on-tertiary-container': '#FFE1CA',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F6FAFB',
        'light-on-background': '#181C1D',
        'light-surface': '#F6FAFB',
        'light-surface-dim': '#D6DBDC',
        'light-surface-bright': '#F6FAFB',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F0F4F5',
        'light-surface-container': '#EAEFF0',
        'light-surface-container-high': '#E5E9EA',
        'light-surface-container-highest': '#DFE3E4',
        'light-on-surface': '#181C1D',
        'light-surface-variant': '#DCE3EE',
        'light-on-surface-variant': '#404750',
        'light-outline': '#717881',
        'light-outline-variant': '#C0C7D1',
        'light-inverse-surface': '#2C3132',
        'light-inverse-on-surface': '#EDF1F2',
        'light-inverse-primary': '#99CBFF',
        'dark-primary': '#99CBFF',
        'dark-on-primary': '#003354',
        'dark-primary-container': '#0E6BA8',
        'dark-on-primary-container': '#D5E8FF',
        'dark-secondary': '#6BD8CB',
        'dark-on-secondary': '#003732',
        'dark-secondary-container': '#29A195',
        'dark-on-secondary-container': '#001D1A',
        'dark-tertiary': '#FFB877',
        'dark-on-tertiary': '#4B2700',
        'dark-tertiary-container': '#9A5600',
        'dark-on-tertiary-container': '#FFE1CA',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#0F1415',
        'dark-on-background': '#DFE3E4',
        'dark-surface': '#0F1415',
        'dark-surface-dim': '#0F1415',
        'dark-surface-bright': '#353A3B',
        'dark-surface-container-lowest': '#0A0F10',
        'dark-surface-container-low': '#181C1D',
        'dark-surface-container': '#1C2021',
        'dark-surface-container-high': '#262B2C',
        'dark-surface-container-highest': '#313637',
        'dark-on-surface': '#DFE3E4',
        'dark-surface-variant': '#404750',
        'dark-on-surface-variant': '#C0C7D1',
        'dark-outline': '#8A919B',
        'dark-outline-variant': '#404750',
        'dark-inverse-surface': '#DFE3E4',
        'dark-inverse-on-surface': '#2C3132',
        'dark-inverse-primary': '#00629D',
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
@include('components.site-support-widget')
@include('components.cookie-consent-banner')
</body>
</html>
