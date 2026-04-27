<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Médicaments</title>
</head>
<body>
    <h1>Liste des Médicaments</h1>
    <a href="?page=insererMedoc">Ajouter un nouveau médicament</a>
    
    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">  
                <th>code</th>
                <th>Désignation</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $medoc): ?>
                    <tr>
                        <td><?= htmlspecialchars($medoc['code_medicament']) ?></td>
                        <td><?= htmlspecialchars($medoc['designation']) ?></td>
                        <td><?= htmlspecialchars($medoc['description']) ?></td>
                        <td><?= htmlspecialchars($medoc['prix']) ?></td>
                        <td>
                            <a href="#">Modifier</a> | <a href="?page=delete&id=<?= $medoc['code_medicament'] ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Aucun médicament trouvé dans la base de données.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>