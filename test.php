<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-bold text-blue-600">BookMyTable</h1>
            <nav>
                <ul class="flex space-x-6 text-gray-700 font-medium">
                    <li><a href="#" class="hover:text-blue-600">Home</a></li>
                    <li><a href="#" class="hover:text-blue-600">Restaurants</a></li>
                    <li><a href="#" class="hover:text-blue-600">About</a></li>
                    <li><a href="login.php" class="hover:text-blue-600">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-blue-50">
        <div class="container mx-auto text-center py-20 px-6">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-blue-600">Reserve Your Table in Minutes</h2>
            <p class="text-gray-700 mb-8">Find the best restaurants near you and book your table instantly.</p>

            <!-- Booking Form -->
            <form class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md grid md:grid-cols-4 gap-4">
                <input type="text" placeholder="Location" class="border rounded px-4 py-2 w-full">
                <input type="date" class="border rounded px-4 py-2 w-full">
                <input type="time" class="border rounded px-4 py-2 w-full">
                <button type="submit" class="bg-blue-600 text-white font-semibold rounded px-4 py-2 hover:bg-blue-700 transition">Book Now</button>
            </form>
        </div>
    </section>

    <!-- Restaurants Section -->
    <section class="container mx-auto py-16 px-6">
        <h3 class="text-3xl font-bold mb-8 text-gray-800">Popular Restaurants</h3>
        <div class="grid md:grid-cols-3 gap-8">

            <!-- Restaurant Card 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://source.unsplash.com/600x400/?restaurant" alt="Restaurant" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h4 class="text-xl font-semibold mb-2">The Gourmet Kitchen</h4>
                    <p class="text-gray-600 mb-4">Fine dining, Italian & Continental cuisine.</p>

                    <!-- Seat Selection -->
                    <div class="mb-4">
                        <span class="text-gray-700 font-medium">Select Seats:</span>
                        <div class="grid grid-cols-5 gap-2 mt-2">
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">1</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">2</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">3</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">4</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">5</button>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">⭐ 4.8</span>
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Book</a>
                    </div>
                </div>
            </div>

            <!-- Restaurant Card 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://source.unsplash.com/600x400/?food" alt="Restaurant" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h4 class="text-xl font-semibold mb-2">Urban Cafe</h4>
                    <p class="text-gray-600 mb-4">Casual dining, Coffee & Snacks.</p>

                    <!-- Seat Selection -->
                    <div class="mb-4">
                        <span class="text-gray-700 font-medium">Select Seats:</span>
                        <div class="grid grid-cols-5 gap-2 mt-2">
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">1</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">2</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">3</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">4</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">5</button>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">⭐ 4.5</span>
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Book</a>
                    </div>
                </div>
            </div>

            <!-- Restaurant Card 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://source.unsplash.com/600x400/?dining" alt="Restaurant" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h4 class="text-xl font-semibold mb-2">Sushi House</h4>
                    <p class="text-gray-600 mb-4">Authentic Japanese cuisine & Sushi.</p>

                    <!-- Seat Selection -->
                    <div class="mb-4">
                        <span class="text-gray-700 font-medium">Select Seats:</span>
                        <div class="grid grid-cols-5 gap-2 mt-2">
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">1</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">2</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">3</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">4</button>
                            <button class="seat bg-gray-200 px-2 py-1 rounded hover:bg-green-400 transition">5</button>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-700 font-medium">⭐ 4.7</span>
                        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Book</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white shadow mt-16">
        <div class="container mx-auto py-6 px-6 text-center text-gray-600">
            &copy; 2025 BookMyTable. All rights reserved.
        </div>
    </footer>

    <!-- Seat Selection JS -->
    <script>
        const seats = document.querySelectorAll('.seat');
        seats.forEach(seat => {
            seat.addEventListener('click', () => {
                seat.classList.toggle('bg-green-600');
                seat.classList.toggle('text-white');
            });
        });
    </script>

</body>
</html>
