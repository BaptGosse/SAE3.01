<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de votre course</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #38761d; }
        .card { background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-brown { background-color: #3d2b1f; color: white; }
    </style>
</head>
<body class="flex flex-col items-center py-10">

    <h1 class="text-4xl font-bold text-white mb-8">Création de votre course</h1>

    <div class="card w-full max-w-2xl p-8 mb-10">
        <form action="<?php echo e(route('race.store')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Nom de la course *</label>
                    <input type="text" name="race_name" class="w-full border p-2 rounded" placeholder="Ex: Trail des Sapins" required>
                </div>
                <div>
                    <label class="block font-semibold">Raid associé *</label>
                    <select name="raid_id" class="w-full border p-2 rounded" required>
                        <option value="" disabled selected>Choisir un Raid</option>
                        <?php $__currentLoopData = $raids; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $raid): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($raid->raid_id); ?>"><?php echo e($raid->raid_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Responsable *</label>
                    <select name="user_id" class="w-full border p-2 rounded" required>
                        <?php $__currentLoopData = $membres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $membre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($membre->user_id); ?>"><?php echo e($membre->user_firstname); ?> <?php echo e($membre->user_lastname); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold">Difficulté *</label>
                    <select name="race_difficulty" class="w-full border p-2 rounded" required>
                        <?php $__currentLoopData = $difficulties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($level); ?>"><?php echo e($level); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold">Départ *</label>
                    <input type="datetime-local" name="race_start" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block font-semibold">Fin *</label>
                    <input type="datetime-local" name="race_end" class="w-full border p-2 rounded" required>
                </div>
            </div>

            <hr class="my-4">

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold text-sm">Réduction Licenciés</label>
                    <input type="number" step="0.01" name="race_licprice" class="w-full border p-2 rounded" placeholder="€">
                </div>
                <div>
                    <label class="block font-semibold text-sm">Prix Repas</label>
                    <input type="number" step="0.01" name="race_meal_price" class="w-full border p-2 rounded" placeholder="€">
                </div>
                <div>
                    <label class="block font-semibold text-sm">Âge Majorité</label>
                    <input type="number" name="race_major_age" class="w-full border p-2 rounded" placeholder="18">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-sm">Participants (Min/Max)</label>
                    <div class="flex space-x-2">
                        <input type="number" name="race_min_participant" placeholder="Min" class="w-1/2 border p-2 rounded">
                        <input type="number" name="race_max_participant" placeholder="Max" class="w-1/2 border p-2 rounded">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-sm">Équipes (Min/Max)</label>
                    <div class="flex space-x-2">
                        <input type="number" name="race_min_team" placeholder="Min" class="w-1/2 border p-2 rounded">
                        <input type="number" name="race_max_team" placeholder="Max" class="w-1/2 border p-2 rounded">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-sm">Max participants par équipe</label>
                <input type="number" name="race_max_participant_team" class="w-full border p-2 rounded">
            </div>

            <div class="flex items-center space-x-2 pt-2">
                <input type="checkbox" name="race_puce" value="1" id="puce">
                <label for="puce" class="font-semibold">Puce électronique requise</label>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full btn-brown font-bold py-3 rounded-lg hover:opacity-90 uppercase">
                    Enregistrer la course
                </button>
            </div>
        </form>
    </div>

</body>
</html><?php /**PATH /home/adrien/Bureau/SAE/groupe3/laravel/resources/views/races/create.blade.php ENDPATH**/ ?>