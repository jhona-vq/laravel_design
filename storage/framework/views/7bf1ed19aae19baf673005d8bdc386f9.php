<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Resume Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

<style>
    body {
        margin: 0;
        padding-top: 80px; 
        background: linear-gradient(to bottom, #ffffff, #FBF6D2 );
        min-height: 100vh; 
        background-attachment: fixed; 
    }

    nav {
        background: #ffffff; 
        color: rgb(247, 247, 247);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
    }

    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px; 
    }

    .logo img {
        height: 50px; 
        width: auto; 
    }

    ul {
        list-style: none;
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    nav a {
        color: black;
        text-decoration: none;
        font-size: 15px;
        transition: background-color 0.3s ease;
        padding: 5px 10px;
        border-radius: 5px;
    }

    nav a:hover {
        background-color: #FBF6D2; 
    }

    .menu-toggle {
        display: none;
        font-size: 28px;
        cursor: pointer;
        color: black; 
    }

    /* Mobile View */
    @media (max-width: 768px) {
        ul {
            display: none;
            flex-direction: column;
            background: #FFDEC8; 
            position: absolute;
            top: 60px;
            right: 0;
            width: 200px;
            padding: 10px;
        }

        ul.show {
            display: flex;
        }

        .menu-toggle {
            display: block;
            color: black; 
        }
    }

    @media (max-width: 992px) {
        .navbar-collapse {
            background-color: #FFDEC8; 
            padding: 10px;
        }
    }
</style>


</head>
<body>

<nav>
    <div class="nav-container">
        <div class="logo">
            <a href="<?php echo e(url('/')); ?>">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="logo">
                <span class="fw-bold text-dark">Eset Up</span>
            </a>
        </div>
        <div class="menu-toggle" id="menu-toggle">&#9776;</div>
        <ul id="nav-links">
            <li><a href="<?php echo e(url('/')); ?>" class="<?php echo e(Request::is('/') ? 'active' : ''); ?>">Home</a></li>
            <li><a href="<?php echo e(url('/about')); ?>" class="<?php echo e(Request::is('about') ? 'active' : ''); ?>">About</a></li>
            <li><a href="<?php echo e(url('/resume')); ?>" class="<?php echo e(Request::is('resume') ? 'active' : ''); ?>">Resume</a></li>
            <li><a href="<?php echo e(url('/portfolio')); ?>" class="<?php echo e(Request::is('portfolio') ? 'active' : ''); ?>">Portfolio</a></li>
            <li><a href="<?php echo e(url('/services')); ?>" class="<?php echo e(Request::is('services') ? 'active' : ''); ?>">Services</a></li>
            <li><a href="<?php echo e(url('/contact')); ?>" class="<?php echo e(Request::is('contact') ? 'active' : ''); ?>">Contact</a></li>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </ul>
    </div>
</nav>

<div class='container'>
     <?php echo $__env->yieldContent('dito_papasok'); ?>
     <?php echo $__env->yieldContent('content'); ?>
</div>

<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        document.getElementById('nav-links').classList.toggle('show');
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
<?php /**PATH C:\Users\BOY\Pictures\FirstActivity\resources\views/layouts/apps.blade.php ENDPATH**/ ?>