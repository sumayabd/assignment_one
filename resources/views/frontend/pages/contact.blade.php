
@extends('layouts.master')
@section('content')

<!-- Success Message -->
    @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

<!-- Contact Form Section -->
<main class="flex-grow flex items-start justify-center mt-12"> 
  <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-lg">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Contact Me</h2>
    
    <!-- Form -->
    <form method="POST" action="{{ route('submit-contact') }}" class="space-y-4">
      @csrf   
      <div>
        <label class="block text-gray-700 mb-1">Name</label>
        <input type="text" name="name" placeholder="Your Name" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" placeholder="Your Email" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Subject</label>
        <input type="text" name="subject" placeholder="Subject" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Message</label>
        <textarea name="message" rows="4" placeholder="Your Message..." 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
      </div>

        <button type="submit" 
        class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
        Send Message
        </button>
    </form>
  </div>
</main>
@endsection