<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Custom Cute Beige & Blush Theme Styles -->
        <style>
            body.cute-beige-theme {
                background-color: #F7F2E9;
                color: #4A3F35;
            }
            .cute-card {
                background-color: #FFFDF9;
                border: 1px solid #EAE0D2;
                border-radius: 1.5rem;
                box-shadow: 0 12px 30px -10px rgba(138, 114, 91, 0.12);
            }
            .cute-graphic-panel {
                background-color: #FCECEF;
                border-bottom: 1px solid #F3DCE1;
            }
            @media (min-width: 1024px) {
                .cute-graphic-panel {
                    border-bottom: none;
                    border-left: 1px solid #F3DCE1;
                }
            }
            .cute-btn-primary {
                background-color: #E899A8;
                color: #FFFFFF;
                border-radius: 9999px;
                padding: 0.55rem 1.4rem;
                font-weight: 500;
                box-shadow: 0 4px 12px rgba(232, 153, 168, 0.35);
                transition: all 0.25s ease;
            }
            .cute-btn-primary:hover {
                background-color: #DC7F91;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(220, 127, 145, 0.45);
            }
            .cute-btn-secondary {
                background-color: #FDECEF;
                color: #B85D6F;
                border: 1px solid #F5D0D8;
                border-radius: 9999px;
                padding: 0.45rem 1.25rem;
                font-weight: 500;
                transition: all 0.25s ease;
            }
            .cute-btn-secondary:hover {
                background-color: #FADCE2;
                transform: translateY(-1px);
            }
            .cute-link {
                color: #D46A7E;
            }
            .cute-link:hover {
                color: #B85064;
            }
        </style>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
                *,:after,:before{box-sizing:border-box;border:0 solid;margin:0;padding:0}
                html{line-height:1.5;font-family:ui-sans-serif,system-ui,sans-serif}
                body{margin:0}
                a{color:inherit;text-decoration:none}
                svg{display:block;vertical-align:middle}
                .relative{position:relative}.absolute{position:absolute}.inset-0{inset:0}
                .flex{display:flex}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}
                .items-center{align-items:center}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.justify-between{justify-content:space-between}
                .flex-1{flex:1}.shrink-0{flex-shrink:0}.min-h-screen{min-height:100vh}
                .w-full{width:100%}.w-1\.5{width:.375rem}.w-2\.5{width:.625rem}.w-3\.5{width:.875rem}.w-\[438px\]{width:438px}
                .h-1\.5{height:.375rem}.h-2\.5{height:.625rem}.h-3\.5{height:.875rem}.h-14\.5{height:3.625rem}
                .max-w-\[335px\]{max-width:335px}.max-w-none{max-width:none}
                .p-4{padding:1rem}.p-6{padding:1.5rem}.px-2\.5{padding-left:.625rem;padding-right:.625rem}.px-5{padding-left:1.25rem;padding-right:1.25rem}.py-0\.5{padding-top:.125rem;padding-bottom:.125rem}.py-1{padding-top:.25rem;padding-bottom:.25rem}.py-1\.5{padding-top:.375rem;padding-bottom:.375rem}.py-2{padding-top:.5rem;padding-bottom:.5rem}
                .pt-5{padding-top:1.25rem}.pb-6{padding-bottom:1.5rem}
                .mb-1{margin-bottom:.25rem}.mb-2{margin-bottom:.5rem}.mb-4{margin-bottom:1rem}.mb-6{margin-bottom:1.5rem}
                .mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.ml-1{margin-left:.25rem}.-mt-\[6\.6rem\]{margin-top:-6.6rem}.-ml-8{margin-left:-2rem}.-mb-px{margin-bottom:-1px}
                .gap-3{gap:.75rem}.gap-4{gap:1rem}.space-x-1>:not(:last-child){margin-right:.25rem}.space-y-3>:not(:last-child){margin-bottom:.75rem}
                .border{border-width:1px;border-style:solid}.border-t{border-top-width:1px;border-top-style:solid}
                .text-xs{font-size:.75rem}.text-sm{font-size:.875rem}.text-\[11px\]{font-size:11px}.text-\[13px\]{font-size:13px}.leading-\[20px\]{line-height:20px}.leading-normal{line-height:1.5}
                .font-medium{font-weight:500}.italic{font-style:italic}.underline{text-decoration:underline}.underline-offset-4{text-underline-offset:4px}
                .inline-block{display:inline-block}.inline-flex{display:inline-flex}.hidden{display:none}.overflow-hidden{overflow:hidden}
                .rounded-2xl{border-radius:1rem}.rounded-full{border-radius:9999px}.aspect-\[335\/364\]{aspect-ratio:335/364}
                .mix-blend-darken{mix-blend-mode:darken}.mix-blend-color{mix-blend-mode:color}.mix-blend-multiply{mix-blend-mode:multiply}.mix-blend-hard-light{mix-blend-mode:hard-light}
                .text-\[\#F53003\]{color:#E899A8}.text-\[\#1B1B18\]{color:#4A3F35}.text-\[\#F3BEC7\]{color:#F5C6D0}.text-\[\#706f6c\]{color:#857769}
                @media(min-width:1024px){
                    .lg\:p-8{padding:2rem}.lg\:p-20{padding:5rem}.lg\:pb-10{padding-bottom:2.5rem}
                    .lg\:max-w-4xl{max-width:56rem}.lg\:flex-row{flex-direction:row}.lg\:justify-center{justify-content:center}
                    .lg\:grow{flex-grow:1}.lg\:mb-0{margin-bottom:0}.lg\:mb-6{margin-bottom:1.5rem}.lg\:mt-10{margin-top:2.5rem}
                    .lg\:ml-0{margin-left:0}.lg\:-ml-px{margin-left:-1px}.lg\:w-\[438px\]{width:438px}.lg\:aspect-auto{aspect-ratio:auto}.lg\:block{display:block}
                }
            </style>
        @endif
    </head>
    
    <body class="cute-beige-theme flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="cute-btn-primary inline-block text-sm leading-normal">
                            Dashboard ✨
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="cute-btn-secondary inline-block text-sm leading-normal">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="cute-btn-primary inline-block text-sm leading-normal">
                                Register ✨
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="flex items-center justify-center w-full lg:grow">
            <main class="cute-card flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row overflow-hidden">
                <div class="text-[13px] leading-[20px] flex-1 p-6 pb-6 lg:p-20 lg:pb-10">
                    <h1 class="mb-1 font-medium text-[#4A3F35]" style="font-size: 1.15rem;">Let's get started 🌸</h1>
                    <p class="mb-4 text-[#857769]">With so many options available to you,<br /> we suggest you start with the following:</p>
                    
                    <ul class="flex flex-col mb-4 lg:mb-6">
                        <li class="flex items-center gap-4 py-2 relative">
                            <span class="relative py-1">
                                <span class="flex items-center justify-center rounded-full bg-[#FDECEF] w-3.5 h-3.5 border border-[#F5D0D8]">
                                    <span class="rounded-full bg-[#E899A8] w-1.5 h-1.5"></span>
                                </span>
                            </span>
                            <span>
                                Read the
                                <a href="https://laravel.com/docs" target="_blank" class="cute-link inline-flex items-center space-x-1 font-medium underline underline-offset-4 ml-1">
                                    <span>Documentation</span>
                                    <svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5">
                                        <path d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001" stroke="currentColor" stroke-linecap="square" />
                                    </svg>
                                </a>
                            </span>
                        </li>
                        <li class="flex items-center gap-4 py-2 relative">
                            <span class="relative py-1">
                                <span class="flex items-center justify-center rounded-full bg-[#FDECEF] w-3.5 h-3.5 border border-[#F5D0D8]">
                                    <span class="rounded-full bg-[#E899A8] w-1.5 h-1.5"></span>
                                </span>
                            </span>
                            <span>
                                Watch video tutorials at
                                <a href="https://laracasts.com" target="_blank" class="cute-link inline-flex items-center space-x-1 font-medium underline underline-offset-4 ml-1">
                                    <span>Laracasts</span>
                                    <svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5">
                                        <path d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001" stroke="currentColor" stroke-linecap="square" />
                                    </svg>
                                </a>
                            </span>
                        </li>
                    </ul>

                    <ul class="flex gap-3 text-sm leading-normal mb-6">
                        <li>
                            <a href="https://cloud.laravel.com" target="_blank" class="cute-btn-primary inline-block text-sm leading-normal">
                                Deploy now ☁️
                            </a>
                        </li>
                    </ul>

                    <!-- Posts Feed Section -->
                    <div class="mt-6 pt-5 border-t border-[#EAE0D2] space-y-3">
                        <h2 class="font-medium text-[#4A3F35] text-sm">Recent Posts 🌷</h2>

                        @forelse($posts as $post)
                            <div class="p-4 rounded-2xl bg-[#F7F2E9] border border-[#EAE0D2]">
                                <div class="flex items-center justify-between text-xs text-[#857769] mb-1">
                                    <span class="font-medium text-[#B85D6F]">
                                        {{ $post->user->name ?? 'Unknown User' }}
                                    </span>
                                    <span>
                                <span>
    {{ $post->created_at?->format('M d, Y') ?? 'Just now' }}
</span>

                                    </span>
                                </div>

                                <p class="text-[#4A3F35] text-sm mb-2">
                                    {{ $post->description }}
                                </p>

                                <span class="inline-block text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-[#FDECEF] text-[#B85D6F] border border-[#F5D0D8]">
                                    POST #{{ $post->id }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-[#857769] italic">
                                No posts yet. ✨
                            </p>
                        @endforelse
                    </div>

                    <p class="mt-6 lg:mt-10 text-[#857769]">
                        v{{ app()->version() }}
                        <a href="https://github.com/laravel/framework/blob/13.x/CHANGELOG.md" target="_blank" class="cute-link inline-flex items-center space-x-1 font-medium underline underline-offset-4 ml-1">
                            <span>View changelog</span>
                            <svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5">
                                <path d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001" stroke="currentColor" stroke-linecap="square" />
                            </svg>
                        </a>
                    </p>
                </div>

                <div class="cute-graphic-panel relative lg:-ml-px -mb-px lg:mb-0 aspect-[335/364] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden">
                    {{-- Laravel Logo --}}
                    <svg class="w-full text-[#E899A8] max-w-none" viewBox="0 0 438 104" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.2036 -3H0V102.197H49.5189V86.7187H17.2036V-3Z" fill="currentColor" />
                        <path d="M110.256 41.6337C108.061 38.1275 104.945 35.3731 100.905 33.3681C96.8667 31.3647 92.8016 30.3618 88.7131 30.3618C83.4247 30.3618 78.5885 31.3389 74.201 33.2923C69.8111 35.2456 66.0474 37.928 62.9059 41.3333C59.7643 44.7401 57.3198 48.6726 55.5754 53.1293C53.8287 57.589 52.9572 62.274 52.9572 67.1813C52.9572 72.1925 53.8287 76.8995 55.5754 81.3069C57.3191 85.7173 59.7636 89.6241 62.9059 93.0293C66.0474 96.4361 69.8119 99.1155 74.201 101.069C78.5885 103.022 83.4247 103.999 88.7131 103.999C92.8016 103.999 96.8667 102.997 100.905 100.994C104.945 98.9911 108.061 96.2359 110.256 92.7282V102.195H126.563V32.1642H110.256V41.6337ZM108.76 75.7472C107.762 78.4531 106.366 80.8078 104.572 82.8112C102.776 84.8161 100.606 86.4183 98.0637 87.6206C95.5202 88.823 92.7004 89.4238 89.6103 89.4238C86.5178 89.4238 83.7252 88.823 81.2324 87.6206C78.7388 86.4183 76.5949 84.8161 74.7998 82.8112C73.004 80.8078 71.6319 78.4531 70.6856 75.7472C69.7356 73.0421 69.2644 70.1868 69.2644 67.1821C69.2644 64.1758 69.7356 61.3205 70.6856 58.6154C71.6319 55.9102 73.004 53.5571 74.7998 51.5522C76.5949 49.5495 78.738 47.9451 81.2324 46.7427C83.7252 45.5404 86.5178 44.9396 89.6103 44.9396C92.7012 44.9396 95.5202 45.5404 98.0637 46.7427C100.606 47.9451 102.776 49.5487 104.572 51.5522C106.367 53.5571 107.762 55.9102 108.76 58.6154C109.756 61.3205 110.256 64.1758 110.256 67.1821C110.256 70.1868 109.756 73.0421 108.76 75.7472Z" fill="currentColor" />
                        <path d="M242.805 41.6337C240.611 38.1275 237.494 35.3731 233.455 33.3681C229.416 31.3647 225.351 30.3618 221.262 30.3618C215.974 30.3618 211.138 31.3389 206.75 33.2923C202.36 35.2456 198.597 37.928 195.455 41.3333C192.314 44.7401 189.869 48.6726 188.125 53.1293C186.378 57.589 185.507 62.274 185.507 67.1813C185.507 72.1925 186.378 76.8995 188.125 81.3069C189.868 85.7173 192.313 89.6241 195.455 93.0293C198.597 96.4361 202.361 99.1155 206.75 101.069C211.138 103.022 215.974 103.999 221.262 103.999C225.351 103.999 229.416 102.997 233.455 100.994C237.494 98.9911 240.611 96.2359 242.805 92.7282V102.195H259.112V32.1642H242.805V41.6337ZM241.31 75.7472C240.312 78.4531 238.916 80.8078 237.122 82.8112C235.326 84.8161 233.156 86.4183 230.614 87.6206C228.07 88.823 225.251 89.4238 222.16 89.4238C219.068 89.4238 216.275 88.823 213.782 87.6206C211.289 86.4183 209.145 84.8161 207.35 82.8112C205.554 80.8078 204.182 78.4531 203.236 75.7472C202.286 73.0421 201.814 70.1868 201.814 67.1821C201.814 64.1758 202.286 61.3205 203.236 58.6154C204.182 55.9102 205.554 53.5571 207.35 51.5522C209.145 49.5495 211.288 47.9451 213.782 46.7427C216.275 45.5404 219.068 44.9396 222.16 44.9396C225.251 44.9396 228.07 45.5404 230.614 46.7427C233.156 47.9451 235.326 49.5487 237.122 51.5522C238.917 53.5571 240.312 55.9102 241.31 58.6154C242.306 61.3205 242.806 64.1758 242.806 67.1821C242.805 70.1868 242.305 73.0421 241.31 75.7472Z" fill="currentColor" />
                        <path d="M438 -3H421.694V102.197H438V-3Z" fill="currentColor" />
                        <path d="M139.43 102.197H155.735V48.2834H183.712V32.1665H139.43V102.197Z" fill="currentColor" />
                        <path d="M324.49 32.1665L303.995 85.794L283.498 32.1665H266.983L293.748 102.197H314.242L341.006 32.1665H324.49Z" fill="currentColor" />
                        <path d="M376.571 30.3656C356.603 30.3656 340.797 46.8497 340.797 67.1828C340.797 89.6597 356.094 104 378.661 104C391.29 104 399.354 99.1488 409.206 88.5848L398.189 80.0226C398.183 80.031 389.874 90.9895 377.468 90.9895C363.048 90.9895 356.977 79.3111 356.977 73.269H411.075C413.917 50.1328 398.775 30.3656 376.571 30.3656ZM357.02 61.0967C357.145 59.7487 359.023 43.3761 376.442 43.3761C393.861 43.3761 395.978 59.7464 396.099 61.0967H357.02Z" fill="currentColor" />
                    </svg>

                    {{-- 13 --}}
                    <svg class="w-[438px] max-w-none relative -mt-[6.6rem] -ml-8 lg:ml-0" style="--stroke-color:#8C5863;" viewBox="0 0 440 392" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g class="text-[#5C4B3E]">
                            <mask id="path-1-mask" maskUnits="userSpaceOnUse" x="-0.328613" y="103" width="338" height="299" fill="black">
                                <rect fill="white" x="-0.328613" y="103" width="338" height="299"/>
                                <path d="M234.936 400.8C204.136 400.8 178.936 392.4 159.336 375.6C140.136 358.8 130.536 337 130.536 310.2H200.736C200.736 318.2 203.736 324.8 209.736 330C215.736 335.2 223.736 337.8 233.736 337.8C243.336 337.8 251.136 335 257.136 329.4C263.536 323.8 266.736 316.6 266.736 307.8C266.736 299.8 263.936 293.2 258.336 288C252.736 282.8 245.536 280.2 236.736 280.2H199.536V218.4H236.736C243.536 218.4 249.336 216 254.136 211.2C258.936 206.4 261.336 200.4 261.336 193.2C261.336 184.8 258.736 178.2 253.536 173.4C248.336 168.6 241.736 166.2 233.736 166.2C226.536 166.2 220.336 168.4 215.136 172.8C210.336 177.2 207.936 182.8 207.936 189.6H141.336C141.336 164.8 150.136 144.6 167.736 129C185.336 113 207.936 105 235.536 105C263.136 105 285.536 112.2 302.736 126.6C320.336 141 329.136 160 329.136 183.6C329.136 200.8 324.536 214.8 315.336 225.6C306.136 236 294.336 243.2 279.936 247.2C297.136 252 310.736 260.2 320.736 271.8C331.136 283.4 336.336 298 336.336 315.6C336.336 340.4 326.936 360.8 308.136 376.8C289.336 392.8 264.936 400.8 234.936 400.8Z"/>
                                <path d="M26.8714 167.6H1.67139V105.2H94.6714V400.2H26.8714V167.6Z"/>
                            </mask>
                            <path d="M234.936 400.8C204.136 400.8 178.936 392.4 159.336 375.6C140.136 358.8 130.536 337 130.536 310.2H200.736C200.736 318.2 203.736 324.8 209.736 330C215.736 335.2 223.736 337.8 233.736 337.8C243.336 337.8 251.136 335 257.136 329.4C263.536 323.8 266.736 316.6 266.736 307.8C266.736 299.8 263.936 293.2 258.336 288C252.736 282.8 245.536 280.2 236.736 280.2H199.536V218.4H236.736C243.536 218.4 249.336 216 254.136 211.2C258.936 206.4 261.336 200.4 261.336 193.2C261.336 184.8 258.736 178.2 253.536 173.4C248.336 168.6 241.736 166.2 233.736 166.2C226.536 166.2 220.336 168.4 215.136 172.8C210.336 177.2 207.936 182.8 207.936 189.6H141.336C141.336 164.8 150.136 144.6 167.736 129C185.336 113 207.936 105 235.536 105C263.136 105 285.536 112.2 302.736 126.6C320.336 141 329.136 160 329.136 183.6C329.136 200.8 324.536 214.8 315.336 225.6C306.136 236 294.336 243.2 279.936 247.2C297.136 252 310.736 260.2 320.736 271.8C331.136 283.4 336.336 298 336.336 315.6C336.336 340.4 326.936 360.8 308.136 376.8C289.336 392.8 264.936 400.8 234.936 400.8Z" fill="currentColor"/>
                            <path d="M26.8714 167.6H1.67139V105.2H94.6714V400.2H26.8714V167.6Z" fill="currentColor"/>
                        </g>

                        <g class="text-[#F5C6D0]">
                            <path d="M260.6 400.8C229.8 400.8 204.6 392.4 185 375.6C165.8 358.8 156.2 337 156.2 310.2H226.4C226.4 318.2 229.4 324.8 235.4 330C241.4 335.2 249.4 337.8 259.4 337.8C269 337.8 276.8 335 282.8 329.4C289.2 323.8 292.4 316.6 292.4 307.8C292.4 299.8 289.6 293.2 284 288C278.4 282.8 271.2 280.2 262.4 280.2H225.2V218.4H262.4C269.2 218.4 275 216 279.8 211.2C284.6 206.4 287 200.4 287 193.2C287 184.8 284.4 178.2 279.2 173.4C274 168.6 267.4 166.2 259.4 166.2C252.2 166.2 246 168.4 240.8 172.8C236 177.2 233.6 182.8 233.6 189.6H167C167 164.8 175.8 144.6 193.4 129C211 113 233.6 105 261.2 105C288.8 105 311.2 112.2 328.4 126.6C346 141 354.8 160 354.8 183.6C354.8 200.8 350.2 214.8 341 225.6C331.8 236 320 243.2 305.6 247.2C322.8 252 336.4 260.2 346.4 271.8C356.8 283.4 362 298 362 315.6C362 340.4 352.6 360.8 333.8 376.8C315 392.8 290.6 400.8 260.6 400.8Z" fill="currentColor"/>
                            <path d="M52.5357 167.6H27.3357V105.2H120.336V400.2H52.5357V167.6Z" fill="currentColor"/>
                        </g>

                        <g class="mix-blend-multiply text-[#F7D794]">
                            <path d="M286.264 400.8C255.464 400.8 230.264 392.4 210.664 375.6C191.464 358.8 181.864 337 181.864 310.2H252.064C252.064 318.2 255.064 324.8 261.064 330C267.064 335.2 275.064 337.8 285.064 337.8C294.664 337.8 302.464 335 308.464 329.4C314.864 323.8 318.064 316.6 318.064 307.8C318.064 299.8 315.264 293.2 309.664 288C304.064 282.8 296.864 280.2 288.064 280.2H250.864V218.4H288.064C294.864 218.4 300.664 216 305.464 211.2C310.264 206.4 312.664 200.4 312.664 193.2C312.664 184.8 310.064 178.2 304.864 173.4C299.664 168.6 293.064 166.2 285.064 166.2C277.864 166.2 271.664 168.4 266.464 172.8C261.664 177.2 259.264 182.8 259.264 189.6H192.664C192.664 164.8 201.464 144.6 219.064 129C236.664 113 259.264 105 286.864 105C314.464 105 336.864 112.2 354.064 126.6C371.664 141 380.464 160 380.464 183.6C380.464 200.8 375.864 214.8 366.664 225.6C357.464 236 345.664 243.2 331.264 247.2C348.464 252 362.064 260.2 372.064 271.8C382.464 283.4 387.664 298 387.664 315.6C387.664 340.4 378.264 360.8 359.464 376.8C340.664 392.8 316.264 400.8 286.264 400.8Z" fill="currentColor"/>
                            <path d="M78.2 167.6H53V105.2H146V400.2H78.2V167.6Z" fill="currentColor"/>
                        </g>

                        <g class="mix-blend-multiply text-[#E899A8]">
                            <path d="M337.593 400.8C306.793 400.8 281.593 392.4 261.993 375.6C242.793 358.8 233.193 337 233.193 310.2H303.393C303.393 318.2 306.393 324.8 312.393 330C318.393 335.2 326.393 337.8 336.393 337.8C345.993 337.8 353.793 335 359.793 329.4C366.193 323.8 369.393 316.6 369.393 307.8C369.393 299.8 366.593 293.2 360.993 288C355.393 282.8 348.193 280.2 339.393 280.2H302.193V218.4H339.393C346.193 218.4 351.993 216 356.793 211.2C361.593 206.4 363.993 200.4 363.993 193.2C363.993 184.8 361.393 178.2 356.193 173.4C350.993 168.6 344.393 166.2 336.393 166.2C329.193 166.2 322.993 168.4 317.793 172.8C312.993 177.2 310.593 182.8 310.593 189.6H243.993C243.993 164.8 252.793 144.6 270.393 129C287.993 113 310.593 105 338.193 105C365.793 105 388.193 112.2 405.393 126.6C422.993 141 431.793 160 431.793 183.6C431.793 200.8 427.193 214.8 417.993 225.6C408.793 236 396.993 243.2 382.593 247.2C399.793 252 413.393 260.2 423.393 271.8C433.793 283.4 438.993 298 438.993 315.6C438.993 340.4 429.593 360.8 410.793 376.8C391.993 392.8 367.593 400.8 337.593 400.8Z" fill="currentColor"/>
                            <path d="M129.529 167.6H104.329V105.2H197.329V400.2H129.529V167.6Z" fill="currentColor"/>
                        </g>
                    </svg>
                </div>
            </main>
        </div>

        <div class="mt-4 text-xs text-[#857769]">
            <p>Cuadra, Vanessa Kyle B. 🌷</p>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>
