<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .active,
    nav a:hover {
      border-bottom: 2px solid white;
    }

    nav a {
      border-bottom: 2px solid transparent;
      transition: all 0.5s;
    }
  </style>
</head>

<body class="bg-gray-100">
  <header class="text-white body-font bg-black mb-8">
    <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
      <a class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round"
          stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-500 rounded-full"
          viewBox="0 0 24 24">
          <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
        </svg>
        <span class="ml-3 text-xl text-white">Crud</span>
      </a>
      <nav class="md:ml-auto flex flex-wrap items-center text-base justify-center">
        <a class="<?php echo $active_page == 'home' ? 'active' : '' ?> mr-5 hover:text-gray-200 cursor-pointer"
          href="./home.php">Read</a>
        <a class="<?php echo $active_page == 'create' ? 'active' : '' ?> mr-5 hover:text-gray-200 cursor-pointer"
          href="./create.php">Create</a>
        <a class="<?php echo $active_page == 'edit' ? 'active' : '' ?> mr-5 hover:text-gray-200 cursor-pointer"
          href="./edit.php?id=1">Update</a>
        <a class="<?php echo $active_page == 'delete' ? 'active' : '' ?> mr-5 hover:text-gray-200 cursor-pointer"
          href="./deletePage.php">Delete</a>
      </nav>
      <?php if ($active_page == 'about'): ?>
        <button
          class="inline-flex items-center text-black bg-white border-0 py-1 px-3 focus:outline-none hover:bg-gray-200 rounded text-base mt-4 md:mt-0">Contact
          <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            class="w-4 h-4 ml-1" viewBox="0 0 24 24">
            <path d="M5 12h14M12 5l7 7-7 7"></path>
          </svg>
        </button>
      <?php endif ?>
    </div>
  </header>
  <main class="h-screen flex flex-col">