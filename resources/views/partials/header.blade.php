<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moringa Export Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <!-- Fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
        
        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('assets/images/logo.png') }}"
                 class="h-11 w-auto transition-transform duration-300 hover:scale-105">
        </a>

        <!-- MENU -->
        <div class="flex items-center space-x-5 text-[16px] font-semibold">

            <a href="{{ route('home') }}"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                Home
            </a>

            <a href="{{ route('home') }}#about"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                About Us
            </a>

            <a href="{{ route('news') }}"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                News
            </a>

            <a href="{{ route('service') }}"
                    class="relative transition-all duration-300 hover:text-green-700
                    after:absolute after:-bottom-1 after:left-0
                    after:w-0 after:h-[2px] after:bg-green-700
                    after:transition-all after:duration-300
                    hover:after:w-full">
                    Our Service
            </a>

            <a href="{{ route('product') }}"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                Products
            </a>

            <a href="#contact"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                Contact
            </a>

            <a href="{{ route('resource') }}"
               class="relative transition-all duration-300 hover:text-green-700
                      after:absolute after:-bottom-1 after:left-0
                      after:w-0 after:h-[2px] after:bg-green-700
                      after:transition-all after:duration-300
                      hover:after:w-full">
                Resource
            </a>

        </div>
    </div>
</nav>