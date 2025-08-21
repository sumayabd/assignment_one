@extends('layouts.master')
@section('content')

   <!-- Success Message -->
    @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

  <!-- Register Form Section -->
<main class="flex-grow flex items-start justify-center mt-12"> 
  <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-lg">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">CREATE ACCOUNT</h2>
    
    <!-- Form -->
    <form method="POST" action="{{ route('submit-register') }}" class="space-y-4">
      @csrf   

      <!-- First Name -->
      <div>
        <label class="block text-gray-700 mb-1">First Name</label>
        <input type="text" name="first_name" placeholder="First Name" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Last Name -->
      <div>
        <label class="block text-gray-700 mb-1">Last Name</label>
        <input type="text" name="last_name" placeholder="Last Name" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Email -->
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" placeholder="Email Address" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Password -->
      <div>
        <label class="block text-gray-700 mb-1">Password</label>
        <input type="password" name="password" placeholder="Enter your Password" 
          class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Submit -->
      <button type="submit" 
        class="w-full bg-orange-400 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
        Create Account
      </button>
    </form>
  </div>
</main>
@endsection
