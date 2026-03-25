<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <style>
            /* Global Styles */
            body {
                font-family: 'Arial', sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f0f0f0;
                color: #333;
                transition: background-color 0.3s, color 0.3s;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                text-align: center;
            }

            /* Dark Mode Styles */
            body.dark {
                background-color: #121212;
                color: #e0e0e0;
            }

            a {
                text-decoration: none;
            }

            /* Links Styles */
            a {
                padding: 10px 20px;
                margin: 5px;
                border-radius: 5px;
                font-weight: bold;
                font-size: 16px;
                transition: all 0.3s ease;
            }

            /* Link Default Styles */
            a.text-black {
                color: #000;
                border: 1px solid transparent;
                background-color: #fff;
            }

            /* Link Hover Styles */
            a.text-black:hover {
                color: #333;
                background-color: #e5e5e5;
                border-color: #ddd;
            }

            /* Dark Mode Link Styles */
            a.dark:text-white {
                color: #fff;
                border: 1px solid transparent;
                background-color: #333;
            }

            /* Dark Mode Link Hover Styles */
            a.dark:hover {
                color: #ddd;
                background-color: #444;
                border-color: #555;
            }

            /* Focus Ring Styles */
            a:focus-visible {
                outline: none;
                box-shadow: 0 0 0 3px rgba(255, 45, 32, 0.5);
            }

            /* Buttons & Interactivity */
            button, .btn {
                cursor: pointer;
                padding: 10px 20px;
                background-color: darkgreen;
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                font-weight: bold;
                transition: background-color 0.3s;
            }

            /* Button Hover Effects */
            button:hover, .btn:hover {
                background-color: #006400; /* Darker green on hover */
            }

            /* Responsiveness for Mobile Devices */
            @media (max-width: 600px) {
                nav {
                    flex-direction: column;
                    align-items: flex-start;
                }

                a {
                    padding: 12px 25px;
                    font-size: 14px;
                }

                button, .btn {
                    width: 100%;
                    padding: 12px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased dark:bg-black dark:text-white/50">
        
        @if (Route::has('login'))
            <nav class="-mx-3 flex flex-1 justify-end">
                @auth
                @else
                    <div class="button-container">
                        <a
                            href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                            >
                                Register
                            </a>
                        @endif
                    </div>
                @endauth
            </nav>
        @endif

    </body>
</html>
