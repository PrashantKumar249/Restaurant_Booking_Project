<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Book My Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto flex items-center justify-between py-4 px-6">
            <div class="text-2xl font-bold text-orange-600">Book My Table</div>
            <div class="space-x-6">
                <a href="index.php" class="text-gray-700 hover:text-orange-600">Home</a>
                <a href="#menu" class="text-gray-700 hover:text-orange-600">Menu</a>
                <a href="about.php" class="text-gray-700 hover:text-orange-600">About</a>
                <a href="#contact" class="text-gray-700 hover:text-orange-600">Contact</a>
                <a href="login.php" class="text-white bg-orange-600 hover:bg-orange-700 px-4 py-2 rounded-full">Login</a>
            </div>
        </nav>
    </header>

    <!-- About Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h1 class="text-4xl font-bold text-orange-600 text-center mb-8">About Book My Table</h1>
            <div class="flex flex-col md:flex-row gap-8 items-center">
                <div class="md:w-1/2">
                    <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Restaurant Interior" class="rounded-lg shadow-md w-full">
                </div>
                <div class="md:w-1/2 text-gray-600">
                    <h2 class="text-2xl font-semibold mb-4">Our Story</h2>
                    <p class="mb-4">Welcome to Book My Table, where culinary excellence meets seamless convenience. Established with a passion for fine dining, our restaurant is dedicated to creating memorable experiences for every guest. From our carefully crafted menu to our warm and inviting ambiance, we strive to make every visit special.</p>
                    <p class="mb-4">Our mission is to provide an effortless booking experience, allowing you to reserve your table with ease and enjoy a delightful dining experience. Whether you're celebrating a special occasion or simply craving a delicious meal, Book My Table is here to serve you.</p>
                    <p class="font-semibold">Join us and discover why we’re the preferred choice for food lovers!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-orange-600 mb-8">Meet Our Team</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 bg-gray-100 rounded-lg shadow-md hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Chef" class="rounded-full w-32 h-32 mx-auto mb-4">
                    <h3 class="text-xl font-semibold">Chef Rajesh</h3>
                    <p class="text-gray-600">Master Chef with 20 years of culinary expertise.</p>
                </div>
                <div class="p-6 bg-gray-100 rounded-lg shadow-md hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Manager" class="rounded-full w-32 h-32 mx-auto mb-4">
                    <h3 class="text-xl font-semibold">Anita Sharma</h3>
                    <p class="text-gray-600">Restaurant Manager ensuring top-notch service.</p>
                </div>
                <div class="p-6 bg-gray-100 rounded-lg shadow-md hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Host" class="rounded-full w-32 h-32 mx-auto mb-4">
                    <h3 class="text-xl font-semibold">Vikram Singh</h3>
                    <p class="text-gray-600">Head Host creating a warm welcome for all.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Book My Table</h3>
                    <p class="text-gray-400">Your one-stop solution for hassle-free restaurant bookings.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-orange-600">Home</a></li>
                        <li><a href="#menu" class="text-gray-400 hover:text-orange-600">Menu</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-orange-600">About</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-orange-600">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-orange-600">Facebook</a>
                        <a href="#" class="text-gray-400 hover:text-orange-600">Instagram</a>
                        <a href="#" class="text-gray-400 hover:text-orange-600">Twitter</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center text-gray-400">
                <p>&copy; 2025 Book My Table. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>