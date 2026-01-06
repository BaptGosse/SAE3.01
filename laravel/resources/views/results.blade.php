<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes classements</title>
    @vite(['resources/css/results.css'])
</head>
<body>
    <div class="results-container">
        <h1>Historique de vos courses</h1>
        
        <table class="results-table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Équipe</th>
                    <th>Points</th>
                    <th>Temps (s)</th>
                    <th>Classement</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participations as $team)
                <tr>
                    <td>
                        <div>{{ $team->race->race_name ?? 'Course introuvable' }}</div> 
                    </td>
                    <td>
                        <div>{{ $team->team_name ?? 'Nom d\'équipe introuvable' }}</div> 
                    </td>
                    <td class="points-cell">{{ $team->team_total_point ?? 0 }} pts</td> 
                    <td class="time-cell">{{ $team->formatted_time  ?? '00:00:00' }}</td>
                    <td>
                        <div class="rank-badge {{ $team->rank == 1 ? 'rank-1' : '' }}">
                            {{ $team->rank }}
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>