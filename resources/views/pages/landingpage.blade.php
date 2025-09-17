<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imagina - AI Image Generation</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
    /* Custom styles for animations and font */
    body {
        font-family: 'Inter', sans-serif;
        background-color: #0a0a0a;
        /* Dark background */
    }

    .glass-effect {
        background: rgba(17, 17, 17, 0.6);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .gradient-text {
        background: linear-gradient(90deg, #a855f7, #ec4899, #f59e0b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Infinite Scrolling Gallery Background */
    .scrolling-gallery {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        gap: 1rem;
        overflow: hidden;
        mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 15%, black 85%, transparent 100%);
    }

    .scrolling-column {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        flex-shrink: 0;
        min-width: 250px;
        /* Adjust based on preference */
        animation: scroll-vertical linear infinite;
    }

    .scrolling-column img {
        width: 100%;
        height: auto;
        border-radius: 0.75rem;
        object-fit: cover;
    }

    @keyframes scroll-vertical {
        0% {
            transform: translateY(0);
        }

        100% {
            transform: translateY(-100%);
        }
    }

    /* Different animation durations for parallax effect */
    .scrolling-column:nth-child(1) {
        animation-duration: 40s;
    }

    .scrolling-column:nth-child(2) {
        animation-duration: 60s;
    }

    .scrolling-column:nth-child(3) {
        animation-duration: 35s;
    }

    .scrolling-column:nth-child(4) {
        animation-duration: 55s;
    }

    .scrolling-column:nth-child(5) {
        animation-duration: 45s;
    }

    .scrolling-column:nth-child(6) {
        animation-duration: 50s;
    }

    .scrolling-column:nth-child(7) {
        animation-duration: 42s;
    }

    /* Keyframe for a subtle 3D hover effect on cards */
    .card-hover-3d:hover {
        transform: scale(1.03) rotateX(2deg) rotateY(2deg);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }

    /* Hero Image Container - for 3D elements */
    .hero-image-container {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Example 3D cube for Hero */
    .hero-3d-cube {
        width: 80px;
        height: 80px;
        background: linear-gradient(45deg, #a855f7, #ec4899);
        border-radius: 15px;
        transform: rotateX(45deg) rotateY(45deg);
        animation: cube-rotate 15s infinite linear;
        position: absolute;
        opacity: 0.7;
        filter: blur(2px);
        box-shadow: 0 0 30px rgba(168, 85, 247, 0.7);
    }

    .hero-3d-cube:nth-child(1) {
        top: 20%;
        left: 10%;
        width: 60px;
        height: 60px;
        animation-duration: 18s;
        box-shadow: 0 0 20px rgba(236, 72, 153, 0.6);
    }

    .hero-3d-cube:nth-child(2) {
        bottom: 15%;
        right: 12%;
        width: 90px;
        height: 90px;
        animation-duration: 20s;
        box-shadow: 0 0 40px rgba(245, 158, 11, 0.7);
    }

    .hero-3d-cube:nth-child(3) {
        top: 50%;
        left: 5%;
        width: 50px;
        height: 50px;
        animation-duration: 10s;
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.5);
    }

    .hero-3d-cube:nth-child(4) {
        bottom: 30%;
        left: 20%;
        width: 70px;
        height: 70px;
        animation-duration: 22s;
        box-shadow: 0 0 25px rgba(236, 72, 153, 0.6);
    }

    .hero-3d-cube:nth-child(5) {
        top: 10%;
        right: 25%;
        width: 40px;
        height: 40px;
        animation-duration: 16s;
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.5);
    }

    @keyframes cube-rotate {
        0% {
            transform: rotateX(0deg) rotateY(0deg) scale(1);
        }

        25% {
            transform: rotateX(90deg) rotateY(45deg) scale(1.05);
        }

        50% {
            transform: rotateX(180deg) rotateY(90deg) scale(1);
        }

        75% {
            transform: rotateX(270deg) rotateY(135deg) scale(0.95);
        }

        100% {
            transform: rotateX(360deg) rotateY(180deg) scale(1);
        }
    }

    .carousel-scene {
        position: relative;
        width: 100%;
        height: 500px;
        /* Increased height for better view */
        perspective: 1500px;
        /* Creates the 3D space */
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 4rem;
    }

    .carousel {
        width: 280px;
        /* Width of the panels */
        height: 320px;
        /* Height of the panels */
        position: relative;
        transform-style: preserve-3d;
        animation: rotate-carousel 40s linear infinite;
    }

    /* Pause animation on hover for better user experience */
    .carousel-scene:hover .carousel {
        animation-play-state: paused;
    }

    .carousel-panel {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        /* Hides the back of the panel when it rotates away */
        border-radius: 0.75rem;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .carousel-panel img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Add a subtle reflection */
        -webkit-box-reflect: below 1px linear-gradient(transparent, transparent, rgba(0, 0, 0, 0.4));
    }

    /* Arranging the panels in a circle */
    .carousel-panel:nth-child(1) {
        transform: rotateY(0deg) translateZ(400px);
    }

    .carousel-panel:nth-child(2) {
        transform: rotateY(45deg) translateZ(400px);
    }

    .carousel-panel:nth-child(3) {
        transform: rotateY(90deg) translateZ(400px);
    }

    .carousel-panel:nth-child(4) {
        transform: rotateY(135deg) translateZ(400px);
    }

    .carousel-panel:nth-child(5) {
        transform: rotateY(180deg) translateZ(400px);
    }

    .carousel-panel:nth-child(6) {
        transform: rotateY(225deg) translateZ(400px);
    }

    .carousel-panel:nth-child(7) {
        transform: rotateY(270deg) translateZ(400px);
    }

    .carousel-panel:nth-child(8) {
        transform: rotateY(315deg) translateZ(400px);
    }

    /* Keyframes for the rotation animation */
    @keyframes rotate-carousel {
        0% {
            transform: rotateY(0deg);
        }

        100% {
            transform: rotateY(-360deg);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .carousel-scene {
            perspective: 1000px;
            height: 400px;
        }

        .carousel {
            width: 200px;
            height: 260px;
        }

        .carousel-panel:nth-child(1) {
            transform: rotateY(0deg) translateZ(280px);
        }

        .carousel-panel:nth-child(2) {
            transform: rotateY(45deg) translateZ(280px);
        }

        .carousel-panel:nth-child(3) {
            transform: rotateY(90deg) translateZ(280px);
        }

        .carousel-panel:nth-child(4) {
            transform: rotateY(135deg) translateZ(280px);
        }

        .carousel-panel:nth-child(5) {
            transform: rotateY(180deg) translateZ(280px);
        }

        .carousel-panel:nth-child(6) {
            transform: rotateY(225deg) translateZ(280px);
        }

        .carousel-panel:nth-child(7) {
            transform: rotateY(270deg) translateZ(280px);
        }

        .carousel-panel:nth-child(8) {
            transform: rotateY(315deg) translateZ(280px);
        }
    }

    /* Add this to your main <style> block in the <head> */

    .faq-accordion {
        perspective: 1000px;
        /* Creates the 3D space for children elements */
    }

    .faq-item {
        background: rgba(17, 17, 17, 0.6);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 0.75rem;
        transition: all 0.3s ease-in-out;
    }

    /* 3D hover effect */
    .faq-item:hover {
        transform: perspective(1000px) rotateX(2deg) translateY(-4px) scale(1.01);
        border-color: rgba(168, 85, 247, 0.5);
        /* Purple border on hover */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .faq-question {
        font-size: 1.125rem;
        /* text-lg */
        font-weight: 600;
        /* font-semibold */
        color: white;
        padding: 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        list-style: none;
        /* Removes the default disclosure arrow */
    }

    .faq-question::-webkit-details-marker {
        display: none;
        /* Hides the default marker in Safari */
    }

    /* Custom animated plus/minus icon */
    .faq-icon {
        position: relative;
        width: 1.25rem;
        /* w-5 */
        height: 1.25rem;
        /* h-5 */
        transition: transform 0.3s ease-in-out;
    }

    .faq-icon::before,
    .faq-icon::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 14px;
        height: 2px;
        background-color: #d1d5db;
        /* gray-300 */
        border-radius: 2px;
        transition: transform 0.3s ease-in-out;
    }

    .faq-icon::before {
        transform: translate(-50%, -50%) rotate(0deg);
    }

    .faq-icon::after {
        transform: translate(-50%, -50%) rotate(90deg);
    }

    /* Rotate the icon to form a minus sign when open */
    .group[open] .faq-icon {
        transform: rotate(180deg);
    }

    .group[open] .faq-icon::after {
        transform: translate(-50%, -50%) rotate(0deg);
    }


    /* Smooth animation for the answer content */
    .faq-answer {
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .faq-item[open]>.faq-answer {
        max-height: 200px;
        /* Adjust if your answers are longer */
        opacity: 1;
        transform: translateY(0);
    }

    .faq-answer p {
        padding: 0 1.5rem 1.5rem 1.5rem;
        color: #9ca3af;
        /* text-gray-400 */
    }
    </style>
</head>

<body class="text-gray-200 overflow-x-hidden">

    <header class="fixed top-0 left-0 right-0 z-50 glass-effect">
        <nav class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-white">Imagina<span class="text-purple-400">.</span></a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="#features" class="hover:text-purple-400 transition-colors">Features</a>
                <a href="#gallery" class="hover:text-purple-400 transition-colors">Showcase</a>
                <a href="#pricing" class="hover:text-purple-400 transition-colors">Pricing</a>
                <a href="#faq" class="hover:text-purple-400 transition-colors">FAQ</a>
            </div>
            <div class="flex items-center gap-4">
                <button class="hidden sm:block bg-transparent text-white font-semibold py-2 px-6 rounded-lg">
                    Login
                </button>
                <button
                    class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-6 rounded-lg transition-transform duration-300 ease-in-out transform hover:scale-105">
                    Sign Up
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section class="relative h-screen flex flex-col items-center justify-center text-center overflow-hidden">
            <div class="scrolling-gallery" aria-hidden="true">
                <div class="scrolling-column">
                    <img src="https://images.unsplash.com/photo-1593339923273-3c94a57262cc?w=500&q=80"
                        alt="AI-generated neon city landscape">
                    <img src="https://images.unsplash.com/photo-1563241527-542e78745912?w=500&q=80"
                        alt="AI-generated fantastical creature in a mystical forest">
                    <img src="https://images.unsplash.com/photo-1536924940846-227afb31e2a5?w=500&q=80"
                        alt="AI-generated abstract digital art with vibrant colors">
                    <img src="https://images.unsplash.com/photo-1534796636912-3b95b3ab5986?w=500&q=80"
                        alt="AI-generated astronaut in a surreal space environment">
                    <img src="https://images.unsplash.com/photo-1593339923273-3c94a57262cc?w=500&q=80"
                        alt="AI-generated neon city landscape">
                    <img src="https://images.unsplash.com/photo-1563241527-542e78745912?w=500&q=80"
                        alt="AI-generated fantastical creature in a mystical forest">
                    <img src="https://images.unsplash.com/photo-1536924940846-227afb31e2a5?w=500&q=80"
                        alt="AI-generated abstract digital art with vibrant colors">
                    <img src="https://images.unsplash.com/photo-1534796636912-3b95b3ab5986?w=500&q=80"
                        alt="AI-generated astronaut in a surreal space environment">
                </div>
                <div class="scrolling-column">
                    <img src="https://images.unsplash.com/photo-1612438814739-177536ebd31f?w=500&q=80"
                        alt="AI-generated futuristic car design">
                    <img src="https://images.unsplash.com/photo-1596755619149-6a66a1523d70?w=500&q=80"
                        alt="AI-generated serene Japanese garden, digital painting">
                    <img src="https://images.unsplash.com/photo-1521119989659-a83eee488004?w=500&q=80"
                        alt="AI-generated hyperrealistic portrait, close-up">
                    <img src="https://images.unsplash.com/photo-1629904249110-38e6d3202e86?w=500&q=80"
                        alt="AI-generated intricate steampunk machinery">
                    <img src="https://images.unsplash.com/photo-1612438814739-177536ebd31f?w=500&q=80"
                        alt="AI-generated futuristic car design">
                    <img src="https://images.unsplash.com/photo-1596755619149-6a66a1523d70?w=500&q=80"
                        alt="AI-generated serene Japanese garden, digital painting">
                    <img src="https://images.unsplash.com/photo-1521119989659-a83eee488004?w=500&q=80"
                        alt="AI-generated hyperrealistic portrait, close-up">
                    <img src="https://images.unsplash.com/photo-1629904249110-38e6d3202e86?w=500&q=80"
                        alt="AI-generated intricate steampunk machinery">
                </div>
                <div class="scrolling-column hidden md:flex">
                    <img src="https://images.unsplash.com/photo-1501471487920-9987fada88c3?w=500&q=80"
                        alt="AI-generated underwater vibrant coral reef">
                    <img src="https://images.unsplash.com/photo-1580327344181-c11ac2a25a40?w=500&q=80"
                        alt="AI-generated majestic castle in the sky, fantasy art">
                    <img src="https://images.unsplash.com/photo-1662086342171-2d7117c0a823?w=500&q=80"
                        alt="AI-generated minimalist architectural concept">
                    <img src="https://images.unsplash.com/photo-1505761671935-60b3a742750f?w=500&q=80"
                        alt="AI-generated playful robot character, cartoon style">
                    <img src="https://images.unsplash.com/photo-1501471487920-9987fada88c3?w=500&q=80"
                        alt="AI-generated underwater vibrant coral reef">
                    <img src="https://images.unsplash.com/photo-1580327344181-c11ac2a25a40?w=500&q=80"
                        alt="AI-generated majestic castle in the sky, fantasy art">
                    <img src="https://images.unsplash.com/photo-1662086342171-2d7117c0a823?w=500&q=80"
                        alt="AI-generated minimalist architectural concept">
                    <img src="https://images.unsplash.com/photo-1505761671935-60b3a742750f?w=500&q=80"
                        alt="AI-generated playful robot character, cartoon style">
                </div>
                <div class="scrolling-column hidden lg:flex">
                    <img src="https://images.unsplash.com/photo-1555097482-7aa745084393?w=500&q=80"
                        alt="AI-generated surreal desert landscape with floating islands">
                    <img src="https://images.unsplash.com/photo-1509882208889-ac8d415352f2?w=500&q=80"
                        alt="AI-generated detailed macro shot of a butterfly wing">
                    <img src="https://images.unsplash.com/photo-1524169220946-126834845472?w=500&q=80"
                        alt="AI-generated ancient ruins overgrown with luminous flora">
                    <img src="https://images.unsplash.com/photo-1632516643720-e7f5d7d608e4?w=500&q=80"
                        alt="AI-generated high-tech circuit board pattern">
                    <img src="https://images.unsplash.com/photo-1555097482-7aa745084393?w=500&q=80"
                        alt="AI-generated surreal desert landscape with floating islands">
                    <img src="https://images.unsplash.com/photo-1509882208889-ac8d415352f2?w=500&q=80"
                        alt="AI-generated detailed macro shot of a butterfly wing">
                    <img src="https://images.unsplash.com/photo-1524169220946-126834845472?w=500&q=80"
                        alt="AI-generated ancient ruins overgrown with luminous flora">
                    <img src="https://images.unsplash.com/photo-1632516643720-e7f5d7d608e4?w=500&q=80"
                        alt="AI-generated high-tech circuit board pattern">
                </div>
                <div class="scrolling-column hidden xl:flex">
                    <img src="https://images.unsplash.com/photo-1532123675048-773bd75df1b4?w=500&q=80"
                        alt="AI-generated abstract galaxy nebula art">
                    <img src="https://images.unsplash.com/photo-1608889563879-99a38b5d38a8?w=500&q=80"
                        alt="AI-generated detailed cyberpunk character illustration">
                    <img src="https://images.unsplash.com/photo-1562465358-45b64c013349?w=500&q=80"
                        alt="AI-generated whimsical forest spirit, watercolor style">
                    <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=500&q=80"
                        alt="AI-generated futuristic city skyline at sunset">
                    <img src="https://images.unsplash.com/photo-1532123675048-773bd75df1b4?w=500&q=80"
                        alt="AI-generated abstract galaxy nebula art">
                    <img src="https://images.unsplash.com/photo-1608889563879-99a38b5d38a8?w=500&q=80"
                        alt="AI-generated detailed cyberpunk character illustration">
                    <img src="https://images.unsplash.com/photo-1562465358-45b64c013349?w=500&q=80"
                        alt="AI-generated whimsical forest spirit, watercolor style">
                    <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=500&q=80"
                        alt="AI-generated futuristic city skyline at sunset">
                </div>
                <div class="scrolling-column hidden 2xl:flex">
                    <img src="https://images.unsplash.com/photo-1617994392085-6ab23243a2ba?w=500&q=80"
                        alt="AI-generated vibrant cosmic explosion">
                    <img src="https://images.unsplash.com/photo-1599229849811-482b88147903?w=500&q=80"
                        alt="AI-generated intricate mechanical owl">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&q=80"
                        alt="AI-generated serene mountain landscape, oil painting">
                    <img src="https://images.unsplash.com/photo-1598124146153-2883a95f9c94?w=500&q=80"
                        alt="AI-generated cozy fantasy cottage at night">
                    <img src="https://images.unsplash.com/photo-1617994392085-6ab23243a2ba?w=500&q=80"
                        alt="AI-generated vibrant cosmic explosion">
                    <img src="https://images.unsplash.com/photo-1599229849811-482b88147903?w=500&q=80"
                        alt="AI-generated intricate mechanical owl">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&q=80"
                        alt="AI-generated serene mountain landscape, oil painting">
                    <img src="https://images.unsplash.com/photo-1598124146153-2883a95f9c94?w=500&q=80"
                        alt="AI-generated cozy fantasy cottage at night">
                </div>
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/80 to-black/50"></div>

            <div class="hero-image-container absolute inset-0 pointer-events-none">
                <div class="hero-3d-cube"></div>
                <div class="hero-3d-cube"></div>
                <div class="hero-3d-cube"></div>
                <div class="hero-3d-cube"></div>
                <div class="hero-3d-cube"></div>
            </div>

            <div class="relative z-10 px-4 w-full max-w-4xl">
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-4 leading-tight">
                    Unleash Your <span class="gradient-text">Creative Vision</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto mb-8">
                    Generate production-quality assets for your creative projects with unprecedented quality, speed, and
                    style-consistency.
                </p>

                <div class="mt-8 max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" placeholder="A cinematic shot of a raccoon in a library..."
                            class="w-full py-4 pl-6 pr-32 rounded-full bg-gray-800/50 border border-gray-700 focus:ring-purple-500 focus:border-purple-500 text-white placeholder-gray-400">
                        <button
                            class="absolute inset-y-0 right-2 my-2 bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-full">
                            Generate
                        </button>
                    </div>
                </div>

                <div class="mt-6 text-sm text-gray-400">
                    <span class="font-semibold text-gray-300">Trending:</span>
                    <a href="#" class="ml-2 hover:underline">Sticker Art</a>,
                    <a href="#" class="ml-2 hover:underline"> Isometric Game Art</a>,
                    <a href="#" class="ml-2 hover:underline"> Photorealistic Portraits</a>
                </div>
            </div>
        </section>

        <section id="features" class="py-20 bg-black">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold text-white mb-2">Explore Our Featured Models</h2>
                <p class="text-gray-400 mb-12">Fine-tuned models to generate a variety of styles.</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <div
                        class="rounded-xl overflow-hidden relative group cursor-pointer card-hover-3d transition-transform duration-300 ease-out">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&q=80"
                            alt="AI-generated ultra-realistic portrait"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-xl font-bold text-white">PhotoReal</h3>
                    </div>
                    <div
                        class="rounded-xl overflow-hidden relative group cursor-pointer card-hover-3d transition-transform duration-300 ease-out">
                        <img src="https://images.unsplash.com/photo-1598124146153-2883a95f9c94?w=500&q=80"
                            alt="AI-generated vibrant anime character"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-xl font-bold text-white">Anime v2</h3>
                    </div>
                    <div
                        class="rounded-xl overflow-hidden relative group cursor-pointer card-hover-3d transition-transform duration-300 ease-out">
                        <img src="https://images.unsplash.com/photo-1636233294132-2233f8f1c8a0?w=500&q=80"
                            alt="AI-generated whimsical 3D animated scene"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-xl font-bold text-white">3D Animation</h3>
                    </div>
                    <div
                        class="rounded-xl overflow-hidden relative group cursor-pointer card-hover-3d transition-transform duration-300 ease-out">
                        <img src="https://images.unsplash.com/photo-1617994392085-6ab23243a2ba?w=500&q=80"
                            alt="AI-generated epic fantasy landscape with a dragon"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-xl font-bold text-white">Epic Fantasy</h3>
                    </div>
                </div>
            </div>
        </section>


        <section id="pricing" class="relative py-20 bg-black overflow-hidden">
            <div class="absolute top-0 left-0 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl animate-pulse"></div>
            <div
                class="absolute bottom-0 right-0 w-96 h-96 bg-pink-600/20 rounded-full blur-3xl animate-pulse animation-delay-4000">
            </div>
            <section id="gallery" class="py-20 overflow-hidden">


                <div class="container mx-auto px-6 text-center">
                    <h2 class="text-4xl font-bold text-white mb-2">Creations Showcase</h2>
                    <p class="text-gray-400 mb-12">See what's possible with Imagina's AI.</p>
                </div>

                <div class="carousel-scene">
                    <div class="carousel">
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1620954495284-2a457490a1b6?w=500&q=80"
                                alt="AI generated futuristic city night">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1599229849811-482b88147903?w=500&q=80"
                                alt="AI generated fantasy forest with glowing flora">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1635805737704-51f332483d36?w=500&q=80"
                                alt="AI generated detailed robot portrait">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?w=500&q=80"
                                alt="AI generated surreal underwater scene">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=500&q=80"
                                alt="AI generated abstract geometric patterns">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1634983808819-20a2d54e4a07?w=500&q=80"
                                alt="AI generated anime style character close up">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1555169062-013468b47731?w=500&q=80"
                                alt="AI generated majestic snowy mountain landscape">
                        </div>
                        <div class="carousel-panel">
                            <img src="https://images.unsplash.com/photo-1603565816030-6b389e43b8a9?w=500&q=80"
                                alt="AI generated stylized animal portrait">
                        </div>
                    </div>
                </div>
            </section>

            <div class="container mx-auto px-6 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Flexible Plans for Everyone</h2>
                <p class="text-gray-400 mb-12 max-w-2xl mx-auto">Start for free, then upgrade when you need more power.
                    Save big with our yearly plans!</p>

                <div class="flex items-center justify-center space-x-4 mb-12">
                    <span class="font-medium text-white">Monthly</span>
                    <label for="billing-toggle" class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" id="billing-toggle" class="sr-only peer">
                        <div
                            class="w-14 h-8 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-600">
                        </div>
                    </label>
                    <span class="font-medium text-white">
                        Yearly <span class="text-sm text-green-400">(Save 20%)</span>
                    </span>
                </div>


                <div class="flex flex-wrap items-center justify-center gap-8">

                    <div
                        class="w-full max-w-sm p-8 rounded-2xl glass-effect border border-gray-700 hover:border-purple-500 transition-all duration-300 transform hover:-translate-y-2">
                        <h3 class="text-2xl font-bold text-white">Hobbyist</h3>
                        <p class="text-gray-400 mt-2">Perfect for getting started</p>
                        <div class="my-8">
                            <span class="text-5xl font-extrabold text-white">$0</span>
                            <span class="text-gray-400">/month</span>
                        </div>
                        <ul class="space-y-4 text-gray-300 text-left">
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>50 Generations/month</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Basic Quality</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Personal Use License</li>
                        </ul>
                        <button
                            class="w-full mt-8 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition-colors">Get
                            Started</button>
                    </div>

                    <div
                        class="w-full max-w-sm p-8 rounded-2xl glass-effect border-2 border-purple-500 relative transform lg:scale-105 group transition-all duration-300 hover:-translate-y-2">
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 bg-purple-500 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider">
                            Most Popular</div>
                        <h3 class="text-2xl font-bold text-purple-400">Pro</h3>
                        <p class="text-gray-400 mt-2">For creators & professionals</p>
                        <div class="my-8">
                            <span class="text-5xl font-extrabold text-white">$15</span>
                            <span class="text-gray-400">/month</span>
                        </div>
                        <ul class="space-y-4 text-gray-300 text-left">
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>1500 Generations/month</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Highest Quality & Resolution</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Commercial Use License</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Priority Support</li>
                        </ul>
                        <button
                            class="w-full mt-8 bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-700 hover:to-pink-600 text-white font-bold py-3 rounded-lg transition-all duration-300 transform group-hover:scale-105">Choose
                            Pro</button>
                    </div>

                    <div
                        class="w-full max-w-sm p-8 rounded-2xl glass-effect border border-gray-700 hover:border-pink-500 transition-all duration-300 transform hover:-translate-y-2">
                        <h3 class="text-2xl font-bold text-white">Studio</h3>
                        <p class="text-gray-400 mt-2">For agencies & teams</p>
                        <div class="my-8">
                            <span class="text-5xl font-extrabold text-white">$45</span>
                            <span class="text-gray-400">/month</span>
                        </div>
                        <ul class="space-y-4 text-gray-300 text-left">
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Unlimited Generations</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Team Collaboration Tools</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>Dedicated Support Manager</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>API Access</li>
                        </ul>
                        <button
                            class="w-full mt-8 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition-colors">Contact
                            Sales</button>
                    </div>

                </div>
            </div>
                 <section id="faq" class="py-20">
            <div class="container mx-auto px-6 max-w-3xl">
                <h2 class="text-4xl font-bold text-white mb-12 text-center">Frequently Asked Questions</h2>
                <div class="faq-accordion space-y-4">
                    <details class="faq-item group" open>
                        <summary class="faq-question">
                            <span>What is an AI image generator?</span>
                            <div class="faq-icon"></div>
                        </summary>
                        <div class="faq-answer">
                            <p>An AI image generator is a tool that uses artificial intelligence, specifically machine
                                learning models, to create new images from text descriptions (prompts). You simply
                                describe what you want to see, and the AI brings it to life.</p>
                        </div>
                    </details>
                    <details class="faq-item group">
                        <summary class="faq-question">
                            <span>Can I use the generated images for commercial projects?</span>
                            <div class="faq-icon"></div>
                        </summary>
                        <div class="faq-answer">
                            <p>Yes! With our Pro and Studio plans, you receive a full commercial license for any images
                                you create, allowing you to use them in marketing, products, and more without any
                                restrictions.</p>
                        </div>
                    </details>
                    <details class="faq-item group">
                        <summary class="faq-question">
                            <span>What kind of prompts work best?</span>
                            <div class="faq-icon"></div>
                        </summary>
                        <div class="faq-answer">
                            <p>The more descriptive, the better! Try including details about the subject, the style
                                (e.g., "digital painting," "photorealistic"), the lighting ("dramatic lighting," "soft
                                morning light"), and the mood. Experimentation is key to discovering amazing results.
                            </p>
                        </div>
                    </details>
                    <details class="faq-item group">
                        <summary class="faq-question">
                            <span>How does the credit system work?</span>
                            <div class="faq-icon"></div>
                        </summary>
                        <div class="faq-answer">
                            <p>Each plan comes with a monthly allotment of generation credits. One standard image
                                generation typically costs one credit. Higher-resolution images or more complex tasks
                                may use more credits. Unused credits do not roll over to the next month.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        </section>

    </main>

    <footer class="bg-black border-t border-gray-800">
        <div class="container mx-auto px-6 py-8 text-center text-gray-400">
            <p>&copy; 2025 Imagina. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>
