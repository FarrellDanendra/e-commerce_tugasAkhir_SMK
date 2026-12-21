<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register Page</title>
    <link rel="icon" href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}" type="image/png">
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@1.37.0/tsparticles.min.js"></script>
    <style>
        body {
            background-color: #0a74da;
            font-family: 'Arial', sans-serif;
            overflow: hidden;
        }

        #tsparticles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">
    <div id="tsparticles"></div>
    <div class="relative w-full h-full flex items-center justify-center">
        <div class="relative bg-white bg-opacity-10 p-8 rounded-lg shadow-lg w-full max-w-md">
            <h1 class="text-center text-white text-2xl mb-4">Daftar</h1>
            <form action="{{ route('register') }}" method="POST" class="space-y-4" id="demo-form">
                @csrf
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-user text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="text" name="name" placeholder="Your Name" required />
                </div>
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-envelope text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="email" name="email" placeholder="Your Email" required />
                </div>
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-map-marker-alt text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="text" name="alamat" placeholder="Your Address" />
                </div>
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-phone text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="number" name="nomor_telepon" placeholder="Your Phone Number" />
                </div>
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-lock text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="password" name="password" placeholder="Password" required />
                </div>
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-lock text-white mr-3"></i>
                    <input class="appearance-none bg-transparent border-none w-full text-gray-300 py-1 px-2 focus:outline-none"
                        type="password" name="password_confirmation" placeholder="Repeat Password" required />
                </div>
                <div class="g-recaptcha" data-sitekey="{{ env('6LcQ5uYqAAAAABdgA__EIb6PW3DBZSdBW5NlKm_Y') }}"></div>
                <button class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 focus:outline-none w-full"
                    type="submit">Register</button>
            </form>
            <div class="text-center text-white mt-4">
                Already have an account?
                <a class="underline" href="{{ route('login') }}">Login here</a>
            </div>
        </div>
    </div>
    <script>
        tsParticles.load("tsparticles", {
            particles: {
                number: { value: 50, density: { enable: true, value_area: 800 } },
                color: { value: ["#ffffff", "#ff0000", "#00ff00", "#0000ff"] },
                shape: { type: "circle" },
                opacity: { value: 0.5, random: true },
                size: { value: 10, random: true, anim: { enable: true, speed: 10, size_min: 0.1 } },
                line_linked: { enable: false },
                move: { enable: true, speed: 6, out_mode: "out" }
            },
            interactivity: {
                events: {
                    onhover: { enable: true, mode: "repulse" },
                    onclick: { enable: true, mode: "push" }
                },
                modes: {
                    repulse: { distance: 200, duration: 0.4 },
                    push: { particles_nb: 4 }
                }
            },
            retina_detect: true
        });
    </script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    function onSubmit(token) {
      document.getElementById("demo-form").submit();
    }
  </script>
</body>

</html>
