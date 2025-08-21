 <!-- Navbar -->
  <nav class="bg-gray-900 shadow-md">
    <div class="container mx-auto flex justify-between items-center p-4">
      <h1 class="text-xl text-whitefont-bold">MyPortfolio</h1>
      <ul class="flex gap-6 ">
        <li><a href="{{ route('home') }}" class="text-white">Home</a></li>
        {{-- <li><a href="{{ route('about') }}" class="text-white">About</a></li> --}}
        {{-- <li><a href="{{ route('skills') }}" class="hover:text-blue-600">Skills</a></li> --}}
        {{-- <li><a href="{{ route('projects') }}" class="hover:text-blue-600">Projects</a></li> --}}
        <li><a href="{{ route('contact') }}" class="text-white">Contact</a></li>
        <li><a href="{{ route('register') }}" class="text-white">Register</a></li>
      </ul>
    </div>
  </nav>
