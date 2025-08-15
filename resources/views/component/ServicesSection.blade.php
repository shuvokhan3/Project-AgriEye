
    <style>
        .services {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8fffe 0%, #e8f8f5 100%);
            position: relative;
        }

        .services::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="rgba(34,139,34,0.03)"/><circle cx="80" cy="40" r="0.8" fill="rgba(34,139,34,0.02)"/><circle cx="40" cy="70" r="1.2" fill="rgba(34,139,34,0.03)"/><circle cx="90" cy="80" r="0.6" fill="rgba(34,139,34,0.02)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .section-title {
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 3rem;
            font-weight: 800;
            color: #2d5a35;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #4caf50, #8bc34a);
            border-radius: 2px;
        }

        .section-title p {
            font-size: 1.3rem;
            color: #5a7a5e;
            font-weight: 400;
            margin-top: 30px;
        }

        .video-container {
            position: relative;
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            margin-bottom: 60px;
            overflow: hidden;
        }

        .video-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #4caf50, #8bc34a, #2e7d32);
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .play-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(76, 175, 80, 0.9);
            border-radius: 50%;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .play-overlay:hover {
            background: rgba(76, 175, 80, 1);
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-overlay i {
            color: white;
            font-size: 2rem;
            margin-left: 3px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .service-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(76, 175, 80, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .service-card:hover::before {
            left: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .service-icon i {
            font-size: 2rem;
            color: white;
        }

        .service-card h4 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2d5a35;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .service-card p {
            color: #666;
            line-height: 1.6;
            font-size: 1rem;
            position: relative;
            z-index: 2;
        }

        .video-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .video-title h3 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2d5a35;
            margin-bottom: 15px;
        }

        .video-title p {
            color: #666;
            font-size: 1.1rem;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 60px;
            padding: 40px 0;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: #4caf50;
            display: block;
            line-height: 1;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #666;
            font-weight: 600;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .section-title h2 {
                font-size: 2.2rem;
            }

            .video-container {
                padding: 20px;
            }

            .services-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .service-card {
                padding: 30px 20px;
            }
        }

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>


<!-- Services Section -->
<section id="services" class="services section">
    <div class="container">
        <!-- Section Title -->
        <div>
            <h2 style="color: green">Start Live live Streaming</h2>
        </div>
        <div style="padding-bottom: 60px"></div>
        <div class="section-title text-center fade-in">
            <!-- Video Container -->
            <div class="video-container fade-in">
                {{--            <div class="video-title">--}}
                {{--                <h3>See Our Farm in Action</h3>--}}
                {{--                <p>Discover how we grow and deliver the freshest vegetables from farm to your table</p>--}}
                {{--            </div>--}}

                <div class="video-wrapper" id="videoWrapper">
                    <!-- Replace this YouTube embed with your actual video -->
                    <iframe width="600" height="315" src="https://www.youtube.com/embed/DoVGbPa0jHw?si=VHnhGjUL8WPPAEyP" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <div class="play-overlay" id="playButton">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>
        </div>


        <!-- Services Grid -->
        <div class="services-grid">
            <div class="service-card fade-in">
                <div class="service-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h4>Early Disease Detection</h4>
                <p>AI-powered drones scan rice fields and detect diseases at the earliest stage to prevent crop loss.</p>
            </div>

            <div class="service-card fade-in">
                <div class="service-icon">
                    <i class="fas fa-video"></i>
                </div>
                <h4>Live Field Monitoring</h4>
                <p>Stream real-time video from your fields and get instant AI-based health analysis.</p>
            </div>

            <div class="service-card fade-in">
                <div class="service-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h4>Smart Alerts & Reports</h4>
                <p>Receive actionable alerts and detailed health reports for your crops directly on your dashboard.</p>
            </div>

            <div class="service-card fade-in">
                <div class="service-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Data-Driven Decisions</h4>
                <p>Leverage AI insights to optimize pesticide use, improve yield, and reduce costs.</p>
            </div>
        </div>


        {{--        <!-- Stats Row -->--}}
{{--        <div class="stats-row fade-in">--}}
{{--            <div class="stat-item">--}}
{{--                <span class="stat-number">500+</span>--}}
{{--                <span class="stat-label">Happy Customers</span>--}}
{{--            </div>--}}
{{--            <div class="stat-item">--}}
{{--                <span class="stat-number">50+</span>--}}
{{--                <span class="stat-label">Vegetable Varieties</span>--}}
{{--            </div>--}}
{{--            <div class="stat-item">--}}
{{--                <span class="stat-number">100%</span>--}}
{{--                <span class="stat-label">Organic Products</span>--}}
{{--            </div>--}}
{{--            <div class="stat-item">--}}
{{--                <span class="stat-number">24/7</span>--}}
{{--                <span class="stat-label">Customer Support</span>--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    // Fade in animation on scroll
    function animateOnScroll() {
        const elements = document.querySelectorAll('.fade-in');
        const windowHeight = window.innerHeight;

        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < windowHeight - elementVisible) {
                element.classList.add('visible');
            }
        });
    }

    // Video interaction
    const playButton = document.getElementById('playButton');
    const videoWrapper = document.getElementById('videoWrapper');

    playButton.addEventListener('click', function() {
        playButton.style.display = 'none';
        const iframe = document.getElementById('farmVideo');
        const src = iframe.src;
        iframe.src = src.replace('?enablejsapi=1', '?enablejsapi=1&autoplay=1');
    });

    // Initialize animations
    window.addEventListener('scroll', animateOnScroll);
    window.addEventListener('load', animateOnScroll);

    // Counter animation
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');

        counters.forEach(counter => {
            const target = parseInt(counter.textContent.replace(/[^0-9]/g, ''));
            const symbol = counter.textContent.replace(/[0-9]/g, '');
            let count = 0;
            const speed = target / 100;

            const updateCounter = () => {
                if (count < target) {
                    count += Math.ceil(speed);
                    counter.textContent = count + symbol;
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target + symbol;
                }
            };

            // Start animation when element is visible
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    updateCounter();
                    observer.disconnect();
                }
            });

            observer.observe(counter);
        });
    }

    // Initialize counter animation
    document.addEventListener('DOMContentLoaded', animateCounters);
</script>
