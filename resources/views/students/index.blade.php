<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>ScolaGest — Étudiants</title>
</head>
<body>
    <h1>Liste des étudiants</h1>

    @if ($students->isEmpty())
        <p>Aucun étudiant enregistré.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de naissance </th>
                    <th>Filière</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->matricule }}</td>
                        <td>{{ $student->nom }}</td>
                        <td>{{ $student->prenom }}</td>
                        <td>{{ $student->date_naissance?->format('d/m/Y') }}</td>
                        <td>{{ $student->filiere }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
