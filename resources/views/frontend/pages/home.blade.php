@extends('layouts.master')
@section('content')
  <!-- Hero Section -->
  <section class="text-center py-16 bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
      <h2 class="text-4xl font-bold">Hi, I'm Sumaya Islam</h2>
      <p class="mt-4 text-lg">A Passionate Web Developer</p>
      <a href="#contact" class="mt-6 inline-block bg-white text-blue-600 px-6 py-2 rounded-lg shadow hover:bg-gray-200">Hire Me</a>
  </section>

  <!-- About -->
    <section id="about" class="container mx-auto py-12 px-4">
      <h3 class=" text-center text-2xl font-semibold mb-4">About Me</h3>
      <p class="text-gray-700 text-center">
        I am a web developer specialized in building modern websites using HTML, CSS, Tailwind, PHP & Laravel.
      </p>
    </section>

  <!-- Skills -->
  <section id="skills" class="bg-white py-12 px-4">
    <div class="container mx-auto">
      <h3 class=" text-center text-2xl font-semibold mb-6">My Skills</h3>
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        <div class="bg-gray-100 p-4 rounded shadow text-center">HTML</div>
        <div class="bg-gray-100 p-4 rounded shadow text-center">CSS</div>
        <div class="bg-gray-100 p-4 rounded shadow text-center">Tailwind</div>
        <div class="bg-gray-100 p-4 rounded shadow text-center">JavaScript</div>
        <div class="bg-gray-100 p-4 rounded shadow text-center">PHP</div>
        <div class="bg-gray-100 p-4 rounded shadow text-center">Laravel</div>
      </div>
    </div>
  </section>

  <!-- Projects -->
  <section id="projects" class="container mx-auto py-12 px-4">
    <h3 class=" text-center text-2xl font-semibold mb-6">My Projects</h3>
    <div class="grid md:grid-cols-3 gap-6">
      
      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-bold">Project 1</h4>
        <p class="text-gray-600">Short description about this project.</p>
      </div>

      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-bold">Project 2</h4>
        <p class="text-gray-600">Short description about this project.</p>
      </div>

      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-bold">Project 3</h4>
        <p class="text-gray-600">Short description about this project.</p>
      </div>
      
    </div>
  </section>
@endsection

