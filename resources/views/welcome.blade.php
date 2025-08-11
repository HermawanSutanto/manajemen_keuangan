<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Software House</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Navbar -->
  <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-blue-600">TechNova</h1>
      <nav class="space-x-6 hidden md:flex">
        <a href="#services" class="hover:text-blue-600">Services</a>
        <a href="#portfolio" class="hover:text-blue-600">Portfolio</a>
        <a href="#about" class="hover:text-blue-600">About</a>
        <a href="#contact" class="hover:text-blue-600">Contact</a>
      </nav>
      <a href="#contact" class="hidden md:inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        Get Started
      </a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-blue-50 to-blue-100 py-20">
    <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center">
      <div class="flex-1">
        <h2 class="text-4xl md:text-5xl font-bold leading-tight">We Build Digital Solutions for Your Business</h2>
        <p class="mt-4 text-lg text-gray-600">
          From web development to mobile apps, we help companies transform ideas into reality.
        </p>
        <div class="mt-6 space-x-4">
          <a href="#services" class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 transition">Our Services</a>
          <a href="#portfolio" class="bg-gray-200 px-5 py-3 rounded-lg hover:bg-gray-300 transition">View Portfolio</a>
        </div>
      </div>
      <div class="flex-1 mt-10 md:mt-0">
        <img src="https://via.placeholder.com/500x350" alt="Software development" class="rounded-lg shadow-lg">
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
      <h3 class="text-3xl font-bold mb-10">Our Services</h3>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
          <h4 class="text-xl font-semibold mb-2">Web Development</h4>
          <p class="text-gray-600">Custom websites and web applications tailored to your needs.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
          <h4 class="text-xl font-semibold mb-2">Mobile Apps</h4>
          <p class="text-gray-600">iOS and Android apps to bring your product to the mobile market.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-lg shadow hover:shadow-lg transition">
          <h4 class="text-xl font-semibold mb-2">UI/UX Design</h4>
          <p class="text-gray-600">Beautiful and user-friendly designs that engage users.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-8 mt-10">
    <div class="max-w-7xl mx-auto px-4 text-center">
      <p>&copy; 2025 TechNova Software House. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>
