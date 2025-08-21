<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-30 font-sans">
  
  <!-- Header Section -->
  <div class="bg-gray-50 py-8 text-center mt-10">
    <h1 class="text-3xl text-gray-900">Create Account</h1>
    <p class="text-sm text-gray-600 mt-1">
      <a href="#" class="text-gray-500 hover:text-gray-800">HOME</a> / 
      <span class="text-gray-800">CREATE ACCOUNT</span>
    </p>
  </div>

  <!-- Form Section -->
  <div class="max-w-6xl mx-auto mt-10 px-8">
    <h2 class="text-2xl font-bold mb-6">CREATE ACCOUNT</h2>

    <div class="bg-gray-100 p-8  shadow-sm">
      <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- First Name -->
        <div>
          <label class="block text-gray-700 mb-2">First Name</label>
          <input type="text" placeholder="First Name" 
                 class="w-full border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <!-- Last Name -->
        <div>
          <label class="block text-gray-700 mb-2">Last Name</label>
          <input type="text" placeholder="Last Name" 
                 class="w-full border border-gray-300  px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <!-- Email -->
        <div>
          <label class="block text-gray-700 mb-2">Email</label>
          <input type="email" placeholder="Email" 
                 class="w-full border border-gray-300  px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <!-- Password -->
        <div>
          <label class="block text-gray-700 mb-2">Password</label>
          <input type="password" placeholder="Enter your password" 
                 class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
        </div>

        <!-- Submit Button -->
        <div class="col-span-1 md:col-span-2">
          <button type="submit" 
                  class="bg-orange-400 hover:bg-orange-600 text-white font-semibold px-10 py-3  shadow">
            Create Account
          </button>
        </div>

      </form>
    </div>
  </div>

</body>
</html>

