<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('frontend/assets/index-BBmArIMp.css') }}">
    <script type="module" src="{{ asset('frontend/assets/index-BvkmF15R.js') }}"></script>
    <script>
        // Fix asset loading by setting correct base URL
        window.__VITE_BASE__ = '{{ asset('frontend/') }}/';
    </script>
</head>
<body>
    <div id="app">
        <div style="padding: 20px; text-align: center; color: #666;">
            Loading Vue.js application...
        </div>
    </div>
    
    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}',
            user: @json(auth()->check() ? auth()->user() : null),
            apiUrl: '{{ config('app.url') }}/api',
            isAuthenticated: {{ auth()->check() ? 'true' : 'false' }}
        };
        console.log('Laravel user data:', window.Laravel);
        
        // Prevent jQuery errors by providing a complete stub
        if (typeof $ === 'undefined') {
            window.$ = window.jQuery = function(selector) {
                return {
                    ready: function(fn) { if (fn) setTimeout(fn, 0); return this; },
                    attr: function() { return this; },
                    addClass: function() { return this; },
                    removeClass: function() { return this; },
                    on: function() { return this; },
                    off: function() { return this; },
                    click: function() { return this; },
                    hide: function() { return this; },
                    show: function() { return this; },
                    val: function() { return ''; },
                    text: function() { return ''; },
                    html: function() { return ''; },
                    css: function() { return this; },
                    each: function() { return this; },
                    find: function() { return this; },
                    length: 0
                };
            };
            $.fn = window.$.prototype = {};
            $.ajaxSetup = function() {};
            $.ajax = function() { return { done: function() { return this; }, fail: function() { return this; } }; };
            $.get = function() { return { done: function() { return this; }, fail: function() { return this; } }; };
            $.post = function() { return { done: function() { return this; }, fail: function() { return this; } }; };
        }
    </script>
</body>
</html>