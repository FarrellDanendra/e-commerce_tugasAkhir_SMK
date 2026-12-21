{{-- <x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
{{-- <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-center text-2xl font-bold mb-4">Reset Password</h2>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="mb-4">
            <label for="email" class="block font-semibold">Email Address:</label>
            <input type="email" name="email" id="email" class="w-full border p-2 rounded"
                value="{{ request()->email }}" required>
        </div>

        <div class="mb-4">
            <label for="password" class="block font-semibold">New Password:</label>
            <input type="password" name="password" id="password" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block font-semibold">Confirm Password:</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                class="w-full border p-2 rounded" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded">
            Reset Password
        </button>
    </form>
</div> --}}
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Forgot Password</title>
    <link rel="icon"
        href="{{ asset('images/Orange_and_Gray_Tag_Cart_Virtual_Shop_Logo__3_-removebg-preview.png') }}"
        type="image/png">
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
            <h1 class="text-center text-white text-2xl mb-4">Forget Password</h1>
            <form class="space-y-4" action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <!-- Email -->
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-envelope text-white mr-3"></i>
                    <input
                        class="appearance-none bg-transparent border-none w-full text-white mr-3 py-1 px-2 leading-tight focus:outline-none"
                        type="email" name="email" placeholder="Email Address" required />
                </div>
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <!-- Password -->
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-lock text-white mr-3"></i>
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-300 mr-3 py-1 px-2 leading-tight focus:outline-none"
                        type="password" name="password" placeholder="New Password" required />
                </div>
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <!-- Password -->
                <div class="flex items-center border-b border-gray-600 py-2">
                    <i class="fas fa-lock text-white mr-3"></i>
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-300 mr-3 py-1 px-2 leading-tight focus:outline-none"
                        type="password" name="password" placeholder="Confirm Password" required />
                </div>
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <!-- Submit Button -->
                <button
                    class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 w-full"
                    type="submit"> Reset Password</button>
            </form>
        </div>
    </div>
    <script>
        tsParticles.load("tsparticles", {
            particles: {
                number: {
                    value: 50,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: ["#ffffff", "#ff0000", "#00ff00", "#0000ff"]
                },
                shape: {
                    type: "circle",
                    stroke: {
                        width: 0,
                        color: "#000000"
                    },
                    polygon: {
                        nb_sides: 5
                    },
                    image: {
                        src: "img/github.svg",
                        width: 100,
                        height: 100
                    }
                },
                opacity: {
                    value: 0.5,
                    random: true,
                    anim: {
                        enable: false,
                        speed: 1,
                        opacity_min: 0.1,
                        sync: false
                    }
                },
                size: {
                    value: 10,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 10,
                        size_min: 0.1,
                        sync: false
                    }
                },
                line_linked: {
                    enable: false,
                    distance: 200,
                    color: "#ffffff",
                    opacity: 0.4,
                    width: 2
                },
                move: {
                    enable: true,
                    speed: 6,
                    direction: "none",
                    random: false,
                    straight: false,
                    out_mode: "out",
                    bounce: false,
                    attract: {
                        enable: false,
                        rotateX: 600,
                        rotateY: 1200
                    }
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    onhover: {
                        enable: true,
                        mode: "repulse"
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 400,
                        line_linked: {
                            opacity: 1
                        }
                    },
                    bubble: {
                        distance: 400,
                        size: 40,
                        duration: 2,
                        opacity: 8,
                        speed: 3
                    },
                    repulse: {
                        distance: 200,
                        duration: 0.4
                    },
                    push: {
                        particles_nb: 4
                    },
                    remove: {
                        particles_nb: 2
                    }
                }
            },
            retina_detect: true,
            background: {
                color: "#0a74da",
                image: "",
                position: "50% 50%",
                repeat: "no-repeat",
                size: "cover"
            }
        });
        tsParticles.load("tsparticles", {
            particles: {
                number: {
                    value: 50,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: ["#ffffff", "#ff0000", "#00ff00", "#0000ff"]
                },
                shape: {
                    type: "circle"
                },
                opacity: {
                    value: 0.5,
                    random: true
                },
                size: {
                    value: 10,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 10,
                        size_min: 0.1
                    }
                },
                line_linked: {
                    enable: false
                },
                move: {
                    enable: true,
                    speed: 6,
                    out_mode: "out"
                }
            },
            interactivity: {
                events: {
                    onhover: {
                        enable: true,
                        mode: "repulse"
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    }
                },
                modes: {
                    repulse: {
                        distance: 200,
                        duration: 0.4
                    },
                    push: {
                        particles_nb: 4
                    }
                }
            },
            retina_detect: true
        });
    </script>
</body>

</html>
