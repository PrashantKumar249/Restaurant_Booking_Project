<?php
include("include/header.php");
?>

<!-- Hero Section -->
<section id="home" class="relative bg-cover bg-center h-[70vh] sm:h-screen flex items-center justify-center" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
    <div class="text-center text-white px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6 animate-slide-up">Savor the Moment, Reserve Your Table</h1>
        <p class="text-base sm:text-lg md:text-xl mb-6 sm:mb-8 max-w-2xl mx-auto animate-slide-up delay-100">Indulge in exquisite dining with seamless table bookings. Your perfect meal awaits!</p>
        <form id="bookingForm" class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
            <input type="date" class="p-2 sm:p-3 rounded-lg text-gray-700 bg-white bg-opacity-95 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" required>
            <input type="time" class="p-2 sm:p-3 rounded-lg text-gray-700 bg-white bg-opacity-95 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" required>
            <input type="number" class="p-2 sm:p-3 rounded-lg text-gray-700 bg-white bg-opacity-95 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" placeholder="Guests" min="1" required>
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-semibold text-sm sm:text-base transition-colors duration-200">Book Now</button>
        </form>
    </div>
</section>

<!-- Features Section -->
<section id="menu" class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-white to-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-orange-500 mb-6 sm:mb-8 lg:mb-12">Why Book With Us?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-10">
            <div class="p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <svg class="w-12 h-12 mx-auto mb-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg sm:text-xl lg:text-2xl font-semibold text-gray-800 mb-3">Instant Booking</h3>
                <p class="text-gray-600 text-sm sm:text-base">Secure your table in seconds with our user-friendly platform.</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <svg class="w-12 h-12 mx-auto mb-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9h18v6H3V9zm0 0l9 6 9-6"></path>
                </svg>
                <h3 class="text-lg sm:text-xl lg:text-2xl font-semibold text-gray-800 mb-3">Curated Menu</h3>
                <p class="text-gray-600 text-sm sm:text-base">Discover a variety of delectable dishes crafted with passion.</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <svg class="w-12 h-12 mx-auto mb-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <h3 class="text-lg sm:text-xl lg:text-2xl font-semibold text-gray-800 mb-3">Warm Ambiance</h3>
                <p class="text-gray-600 text-sm sm:text-base">Enjoy a cozy and inviting dining environment every time.</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-12 sm:py-16 lg:py-20 bg-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-center text-orange-500 mb-6 sm:mb-8 lg:mb-12">Our Story</h2>
        <div class="flex flex-col lg:flex-row gap-8 items-center">
            <div class="lg:w-1/2">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant Interior" class="rounded-2xl shadow-lg w-full h-auto">
            </div>
            <div class="lg:w-1/2 text-gray-600">
                <p class="text-sm sm:text-base lg:text-lg leading-relaxed mb-4">At Book My Table, we’re passionate about creating unforgettable dining experiences. Our restaurant combines exquisite cuisine, impeccable service, and a warm ambiance to make every visit special.</p>
                <p class="text-sm sm:text-base lg:text-lg leading-relaxed">Whether it’s a romantic dinner, a family gathering, or a casual meal, we make table reservations effortless so you can focus on enjoying the moment. Join us and taste the difference!</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-center text-orange-500 mb-6 sm:mb-8 lg:mb-12">Get in Touch</h2>
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="lg:w-1/2">
                <form id="contactForm" class="space-y-4">
                    <input type="text" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" placeholder="Your Name" required>
                    <input type="email" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" placeholder="Your Email" required>
                    <textarea class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-400 focus:outline-none text-sm sm:text-base" placeholder="Your Message" rows="5" required></textarea>
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold text-sm sm:text-base transition-colors duration-200">Send Message</button>
                </form>
            </div>
            <div class="lg:w-1/2 text-gray-600 space-y-4">
                <p class="text-sm sm:text-base"><strong>Address:</strong> 123 Food Street, Gourmet City</p>
                <p class="text-sm sm:text-base"><strong>Phone:</strong> +91 98765 43210</p>
                <p class="text-sm sm:text-base"><strong>Email:</strong> contact@bookmytable.com</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-8 sm:py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4 text-orange-500">Book My Table</h3>
                <p class="text-gray-300 text-sm sm:text-base">Your one-stop solution for hassle-free restaurant bookings. Enjoy dining like never before!</p>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4 text-orange-500">Quick Links</h3>
                <ul class="space-y-2 text-sm sm:text-base">
                    <li><a href="index.php" class="text-gray-300 hover:text-orange-500 transition-colors duration-200">Home</a></li>
                    <li><a href="#menu" class="text-gray-300 hover:text-orange-500 transition-colors duration-200">Menu</a></li>
                    <li><a href="about.php" class="text-gray-300 hover:text-orange-500 transition-colors duration-200">About</a></li>
                    <li><a href="#contact" class="text-gray-300 hover:text-orange-500 transition-colors duration-200">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-semibold mb-4 text-orange-500">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors duration-200"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 2H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 15h-3v-5.5c0-1.4-1.1-2.5-2.5-2.5S11 10.1 11 11.5V17H8V8h3v1.1c.7-1 1.9-1.6 3.2-1.6 2.5 0 4.8 2.2 4.8 4.9V17zM5 7h2v2H5V7zm0 4h2v6H5v-6z"></path>
                        </svg></a>
                    <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors duration-200"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 15h-2.5v-2.5h-2.5V17H7v-5h5v-2.5H7V7h2.5V4.5H12V7h5v5z"></path>
                        </svg></a>
                    <a href="#" class="text-gray-300 hover:text-orange-500 transition-colors duration-200"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H7v-3h3V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.8c4.56-.93 8-4.96 8-9.8z"></path>
                        </svg></a>
                </div>
            </div>
        </div>
        <div class="mt-8 text-center text-gray-300 text-sm sm:text-base">
            <p>&copy; 2025 Book My Table. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
    /* Custom animations */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-up {
        animation: slideUp 0.8s ease-out forwards;
    }

    .delay-100 {
        animation-delay: 0.1s;
    }
</style>
</body>

</html>