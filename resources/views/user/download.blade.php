<!DOCTYPE html>
<html lang="en">
  <head>
    @include('user.components.head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <style>
        
        .fade-in-on-scroll {
            transition: transform 0.8s ease-out, opacity 0.8s ease-out;
            transform: translateY(40px);
            opacity: 0;
        }

        .fade-in-on-scroll.is-visible {
            transform: translateY(0);
            opacity: 1;
        }

        .animated-border {
            position: relative;
            border-radius: 0.75rem; /* rounded-lg */
            overflow: hidden;
            background: rgba(13, 17, 23, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(48, 54, 61, 0.5);
            padding: 2rem;
        }

        /* .animated-border::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent,
                rgba(59, 130, 246, 0.5),
                transparent 30%
            );
            animation: rotate 6s linear infinite;
            z-index: 1;
        } */
        
        @keyframes rotate {
            100% {
                transform: rotate(1turn);
            }
        }
        
        .animated-border > * {
            position: relative;
            z-index: 2;
        }

        .container-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .container-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .tab-button {
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        
        .tab-button.active {
            border-color: var(--primary);
            color: black;
            background-color: rgba(37, 99, 235, 0.1);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
        @include('user.components.sidebar')
      
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial -->
        <!-- partial:partials/_navbar.html -->
        @include('user.components.nav')
        
        <!-- partial -->
        <div class="main-panel">
          <main class="container mx-auto px-6 py-16 md:py-24">
        
            <section id="hero" class="text-center mb-24">
                <div class="animate-float w-24 h-24 mx-auto mb-6 bg-blue-700 rounded-full flex items-center justify-center border-4 border-blue-500">
                    <ion-icon name="download-outline" class="text-5xl text-white"></ion-icon>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold text-slate-800 leading-tight mb-4">
                    Download <span class="text-blue-700">Hii Accounting</span>
                </h1>
                <p class="max-w-3xl mx-auto text-lg text-slate-400 mb-8">
                    Get the latest version of our powerful, intuitive accounting software. Streamline your finances and take control of your business today.
                </p>
                {{-- <a href="#downloads" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition-transform hover:scale-105 inline-block">
                    Choose your Platform
                </a> --}}
            </section>

            <section class="fade-in-on-scroll">
                
                <div class="flex justify-center border-b border-slate-700 mb-12">
                    <button data-tab="windows" class="tab-button active flex items-center space-x-2 py-4 px-8 text-lg font-semibold text-slate-400">
                        <ion-icon name="logo-windows"></ion-icon>
                        <span>Windows</span>
                    </button>
                    {{-- <button data-tab="macos" class="tab-button flex items-center space-x-2 py-4 px-8 text-lg font-semibold text-slate-400">
                        <ion-icon name="logo-apple"></ion-icon>
                        <span>macOS</span>
                    </button>
                    <button data-tab="linux" class="tab-button flex items-center space-x-2 py-4 px-8 text-lg font-semibold text-slate-400">
                        <ion-icon name="logo-tux"></ion-icon>
                        <span>Linux</span>
                    </button> --}}
                </div>

                <div>
                    <div id="windows" class="tab-content active">
                        <div class="animated-border">
                            <div class="grid md:grid-cols-2 gap-8 items-center">
                                <div>
                                    <h3 class="text-3xl font-bold text-white mb-2">Hii Accounting for Windows</h3>
                                    <p class="text-slate-100 mb-6">Optimized for performance and compatibility on Windows 10 and 11.</p>
                                    <div class="space-y-4">
                                        <a href="#" class="w-full bg-blue-800 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all hover:scale-105">
                                            <ion-icon name="download-outline" class="text-2xl"></ion-icon>
                                            <span>Download Server (x64 Installer)</span>
                                        </a>
                                        <a href="#" class="w-full bg-slate-900 hover:bg-slate-700 text-slate-200 font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all">
                                            <span>Download Client (x64 Installer)</span>
                                        </a>
                                    </div>
                                    <div class="text-xs text-slate-100 mt-4">
                                        <p>Version 1.0 | Released: Sep 25, 2025</p>
                                        <p>File Size: 500 MB</p>
                                    </div>
                                </div>
                                <div class="bg-slate-900 p-6 rounded-lg border border-slate-700">
                                    <h4 class="font-bold text-lg text-white mb-4">System Requirements</h4>
                                    <ul class="space-y-2 text-slate-300">
                                        <li class="flex items-start"><ion-icon name="hardware-chip-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>OS:</strong> Windows 10 (v1903) or later</li>
                                        <li class="flex items-start"><ion-icon name="desktop-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Processor:</strong> 1.6 GHz or faster, 2-core</li>
                                        <li class="flex items-start"><ion-icon name="layers-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>RAM:</strong> 4 GB (8 GB recommended)</li>
                                        <li class="flex items-start"><ion-icon name="save-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Disk Space:</strong> 1 GB of available space</li>
                                    </ul>
                                    <h4 class="font-bold text-lg text-white mt-6 mb-4">Release Notes</h4>
                                    <ul class="list-disc list-inside text-sm text-slate-400 space-y-1">
                                        <li>New: AI-powered expense categorization.</li>
                                        <li>Improved: Dashboard loading performance.</li>
                                        <li>Fixed: A bug with multi-currency invoicing.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div id="macos" class="tab-content">
                        <div class="animated-border">
                            <div class="grid md:grid-cols-2 gap-8 items-center">
                                <div>
                                    <h3 class="text-3xl font-bold text-white mb-2">Hii Accounting for macOS</h3>
                                    <p class="text-slate-400 mb-6">Native application for Apple Silicon and Intel-based Macs.</p>
                                    <div class="space-y-4">
                                        <a href="#" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all hover:scale-105">
                                            <ion-icon name="download-outline" class="text-2xl"></ion-icon>
                                            <span>Download (Apple Silicon)</span>
                                        </a>
                                        <a href="#" class="w-full bg-slate-700 hover:bg-slate-600 text-slate-200 font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all">
                                            <span>Download (Intel)</span>
                                        </a>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-4">
                                        <p>Version 2025.4.1 | Released: Sep 25, 2025</p>
                                        <p>File Size: 115 MB</p>
                                    </div>
                                </div>
                                <div class="bg-slate-900 p-6 rounded-lg border border-slate-700">
                                    <h4 class="font-bold text-lg text-white mb-4">System Requirements</h4>
                                    <ul class="space-y-2 text-slate-300">
                                        <li class="flex items-start"><ion-icon name="hardware-chip-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>OS:</strong> macOS Monterey (12.0) or later</li>
                                        <li class="flex items-start"><ion-icon name="desktop-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Processor:</strong> Apple M1 chip or Intel Core i5</li>
                                        <li class="flex items-start"><ion-icon name="layers-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>RAM:</strong> 8 GB</li>
                                        <li class="flex items-start"><ion-icon name="save-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Disk Space:</strong> 450 MB of available space</li>
                                    </ul>
                                    <h4 class="font-bold text-lg text-white mt-6 mb-4">Release Notes</h4>
                                    <ul class="list-disc list-inside text-sm text-slate-400 space-y-1">
                                        <li>New: Touch Bar support for quick actions.</li>
                                        <li>Improved: iCloud Drive synchronization.</li>
                                        <li>Fixed: Dark mode UI inconsistencies.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="linux" class="tab-content">
                        <div class="animated-border">
                            <div class="grid md:grid-cols-2 gap-8 items-center">
                                <div>
                                    <h3 class="text-3xl font-bold text-white mb-2">Hii Accounting for Linux</h3>
                                    <p class="text-slate-400 mb-6">Available as a .deb package for Debian/Ubuntu-based systems.</p>
                                    <div class="space-y-4">
                                        <a href="#" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all hover:scale-105">
                                            <ion-icon name="download-outline" class="text-2xl"></ion-icon>
                                            <span>Download (.deb package)</span>
                                        </a>
                                        <a href="#" class="w-full bg-slate-700 hover:bg-slate-600 text-slate-200 font-semibold py-3 px-6 rounded-lg text-center flex items-center justify-center space-x-2 transition-all">
                                            <span>Download (AppImage)</span>
                                        </a>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-4">
                                        <p>Version 2025.4.0 | Released: Sep 20, 2025</p>
                                        <p>File Size: 135 MB</p>
                                    </div>
                                </div>
                                <div class="bg-slate-900 p-6 rounded-lg border border-slate-700">
                                    <h4 class="font-bold text-lg text-white mb-4">System Requirements</h4>
                                    <ul class="space-y-2 text-slate-300">
                                        <li class="flex items-start"><ion-icon name="hardware-chip-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>OS:</strong> Ubuntu 22.04+, Debian 11+, or similar</li>
                                        <li class="flex items-start"><ion-icon name="desktop-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Libraries:</strong> glibc 2.31 or later</li>
                                        <li class="flex items-start"><ion-icon name="layers-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>RAM:</strong> 4 GB</li>
                                        <li class="flex items-start"><ion-icon name="save-outline" class="mr-2 mt-1 text-blue-400"></ion-icon><strong>Disk Space:</strong> 500 MB of available space</li>
                                    </ul>
                                    <h4 class="font-bold text-lg text-white mt-6 mb-4">Release Notes</h4>
                                    <ul class="list-disc list-inside text-sm text-slate-400 space-y-1">
                                        <li>New: Command-line interface for automation.</li>
                                        <li>Improved: System tray icon functionality.</li>
                                        <li>Fixed: Font rendering on high-DPI displays.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </section>

            <section class="mt-24 md:mt-32 fade-in-on-scroll">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-800">Quick Installation Guide</h2>
                    <p class="text-slate-700 mt-2">Get up and running in just a few minutes.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="container-card p-6 rounded-xl">
                        <h3 class="font-bold text-xl text-slate-800 mb-3">1. Download</h3>
                        <p class="text-slate-600">Choose the correct version for your operating system from the section above and click the download button. Wait for the file to finish downloading.</p>
                    </div>
                    <div class="container-card p-6 rounded-xl">
                        <h3 class="font-bold text-xl text-slate-800 mb-3">2. Install</h3>
                        <p class="text-slate-600">Locate the downloaded file. On Windows, right click on the .exe installer then click on run as Administrator.</p>
                    </div>
                    <div class="container-card p-6 rounded-xl">
                        <h3 class="font-bold text-xl text-slate-800 mb-3">3. Launch</h3>
                        <p class="text-slate-600">Open Hii Accounting from your Applications menu or desktop. On first launch, you'll be guided through setting up your company profile.</p>
                    </div>
                </div>
            </section>

            </main>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
            @include('user.components.footer')
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    
    @include('user.components.script')
    <script>
        // JavaScript for Tab Functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.dataset.tab;

                // Update button states
                tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');

                // Update content visibility
                tabContents.forEach(content => {
                    content.classList.remove('active');
                    if (content.id === tab) {
                        content.classList.add('active');
                    }
                });
            });
        });

        // JavaScript for Fade-in-on-Scroll Animation
        const scrollElements = document.querySelectorAll('.fade-in-on-scroll');

        const elementInView = (el, dividend = 1) => {
            const elementTop = el.getBoundingClientRect().top;
            return (
                elementTop <= (window.innerHeight || document.documentElement.clientHeight) / dividend
            );
        };

        const displayScrollElement = (element) => {
            element.classList.add('is-visible');
        };

        const hideScrollElement = (element) => {
            element.classList.remove('is-visible');
        }

        const handleScrollAnimation = () => {
            scrollElements.forEach((el) => {
                if (elementInView(el, 1.25)) {
                    displayScrollElement(el);
                } 
                // Optional: To make the animation replay if you scroll up and down
                // else {
                //     hideScrollElement(el);
                // }
            })
        }

        window.addEventListener('scroll', () => {
            handleScrollAnimation();
        });

        // Trigger on initial load
        handleScrollAnimation();
    </script>
    
  </body>
</html>