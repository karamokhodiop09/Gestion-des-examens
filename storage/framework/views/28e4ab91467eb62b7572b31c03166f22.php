<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Examens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- Inclusion de Bootstrap 5 pour le design -->
    <link href="https://jsdelivr.net" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    
    <script src="https://jsdelivr.net"></script>

    <style>
        /* Structure Layout globale avec barre latérale */
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        #title {
            text-transform: capitalize;
        } 

        #etoile { 
            text-decoration: none; 
            color: red; 
            font-size: 20px;
        } 

        table {
            width: 100%;
            border-collapse: collapse;
        } 

        th {
            background: rgba(124, 58, 237, 0.1); 
            color: #7c3aed; 
            padding: 12px; 
            text-align: left;
            font-weight: 600;
        } 

        td { 
            background: #ffffff; 
            color: #2b2b2a; 
            padding: 12px; 
            border-bottom: 1px solid #eef0f3;
        } 

        tr:nth-child(even) td { 
            background: #fdfdfd;
        } 

        /* Barre latérale fixe (Sidebar) */
        .sidebar {
            width: 280px;
            background-color: #1e1e2e;
            color: #ffffff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding: 24px;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }

        .sidebar-item {
            margin-bottom: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #a5a5b5;
            border: 1px solid white;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background-color: rgba(38, 14, 177, 0.9);
            color: #ffffff;
        }

        /* Pied de la barre latérale */
        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: auto;
        }

        /* Zone de contenu principal à droite */
        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - 280px);
        }

        /* Topbar supérieure pour le statut et profil */
        .topbar {
            background-color: #007bfd;
            height: 70px;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            border-bottom: 1px solid #eef0f3;
        }

        .content-container {
            padding: 40px;
            flex: 1;
            width: 100%;
        }

        .table-responsive {
            background: #ffffff;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        /* Animation de clignotement pour la pastille de notification */
@keyframes pulse {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 6px rgba(220, 53, 69, 0);
    }
    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
    }
}

    </style>
</head>
<body>

    <!-- 1. BARRE DE NAVIGATION LATÉRALE (SIDEBAR) -->
    <div class="sidebar">
        <a class="sidebar-brand" href="<?php echo e(url('/dashboard')); ?>">
            <span>🎓</span> ISI EXAMS
        </a>
        
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(url('/dashboard')); ?>">
                    <span>📊</span> Dashboard
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(request()->is('*students*') ? 'active' : ''); ?>" href="<?php echo e(route('Exams.students.index')); ?>">
                    <span>👥</span> Étudiants
                </a>
            </li>

            
            <?php if(Auth::check() && Auth::user()->role === 'admin'): ?>
                <li class="sidebar-item">
                    <a class="sidebar-link <?php echo e(request()->is('*professeurs*') ? 'active' : ''); ?>" href="<?php echo e(route('Professeurs.index')); ?>">
                        <span>👨‍🏫</span> Professeurs
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(request()->is('filieres*') ? 'active' : ''); ?>" href="<?php echo e(route('Filieres.index')); ?>">
                    <span>📂</span> Filières
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(request()->is('courses*') ? 'active' : ''); ?>" href="<?php echo e(route('Cours.index')); ?>">
                    <span>📖</span> Cours
                </a>
            </li>

                        <!-- NOUVEL ONGLET DES RÉCLAMATIONS -->
            <li class="sidebar-item">
                <a class="sidebar-link <?php echo e(request()->is('reclamations*') ? 'active' : ''); ?>" href="<?php echo e(route('Reclamations.index')); ?>">
                    <span>⚠️</span> Réclamations
                     
                <?php if(isset($reclamationsEnAttenteCount) && $reclamationsEnAttenteCount > 0): ?>
                    <?php if(Auth::user()->role === 'professeur' || Auth::user()->role === 'admin'): ?>
                        <span class="badge bg-danger rounded-circle p-2 d-flex align-items-center justify-content-center animate-pulse" 
                            style="width: 20px; height: 20px; font-size: 11px; font-weight: 800; animation: pulse 2s infinite;">
                            <?php echo e($reclamationsEnAttenteCount); ?>

                        </span>
                    <?php endif; ?>
                <?php endif; ?>
                </a>
            </li>

            
            <?php if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'professeur')): ?>
                <li class="sidebar-item">
                    <a class="sidebar-link <?php echo e(request()->is('salles*') ? 'active' : ''); ?>" href="<?php echo e(route('Salles.index')); ?>">
                        <span>🏛️</span> Salles
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link text-warning <?php echo e(request()->is('examens') ? 'active' : ''); ?>" href="<?php echo e(route('Exams.index')); ?>">
                        <span>📝</span> Examens
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Bas de la barre latérale -->
        <div class="sidebar-footer">
            <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-link sidebar-link w-100 text-start border-0 bg-transparent text-danger p-0" style="font-weight: 600; box-shadow: none;">
                        <span>🚪</span> Déconnexion
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="sidebar-link text-success">
                    <span>🔑</span> Se connecter
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. ZONE DE CONTENU PRINCIPAL (À DROITE) -->
    <div class="main-content">
        
        <!-- BARRE SUPÉRIEURE (TOPBAR) -->
       <!-- BARRE SUPÉRIEURE (TOPBAR) -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <?php if(auth()->guard()->check()): ?>
            <!-- Menu Déroulant (Dropdown) pour l'utilisateur connecté -->
            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2 border-0 bg-transparent p-0 text-start dropdown-toggle shadow-none" 
                        type="button" 
                        id="topbarUserDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false"
                        style="color: inherit;">
                    
                    <!-- Nom de l'utilisateur -->
                    <span class="text-white fw-bold fs-6"><?php echo e(Auth::user()->prenom); ?> <?php echo e(Auth::user()->name); ?></span>
                    
                    <!-- Badge de statut dynamique -->
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <span class="badge bg-danger-subtle text-white border border-danger-subtle px-4 py-2 rounded-pill fw-bold text-uppercase" style="font-size: 11px; font-weight: bold">
                            🛡️ <?php echo e(Auth::user()->role); ?>

                        </span>
                    <?php elseif(Auth::user()->role === 'professeur'): ?>
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill fw-bold text-uppercase" style="font-size: 11px;">
                            👨‍🏫 <?php echo e(Auth::user()->role); ?>

                        </span>
                    <?php else: ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold text-uppercase" style="font-size: 11px;">
                            🎓 Étudiant
                        </span>
                    <?php endif; ?>
                </button>

                <!-- Liste Déroulante contenant le bouton Déconnexion -->
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-light-subtle rounded-3 mt-2" aria-labelledby="topbarUserDropdown">
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger fw-semibold d-flex align-items-center">
                                <span>🚪</span> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        <?php else: ?>
            
            <a class="btn btn-sm btn-outline-secondary fw-bold px-3 py-2 rounded-pill" href="<?php echo e(route('login')); ?>">Connexion</a>
            <a class="btn btn-sm btn-primary fw-bold px-3 py-2 rounded-pill" href="<?php echo e(route('register')); ?>">Inscription</a>
        <?php endif; ?>
    </div>
</div>


        <!-- Contenu injecté des sous-pages -->
        <div class="content-container">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    
<?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/layouts/app.blade.php ENDPATH**/ ?>