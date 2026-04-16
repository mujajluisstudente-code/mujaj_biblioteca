<?php
require_once 'config.php';

if (isset($_POST['restituisci']) && isset($_POST['id_prestito'])) {
    $id_prestito = $_POST['id_prestito'];
    $sql = "UPDATE Prestiti SET restituito = TRUE WHERE id_prestito = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_prestito]);
    $message = "Libro restituito con successo!";
}

if (isset($_POST['aggiungi_libro'])) {
    $titolo = $_POST['titolo'];
    $anno_pubblicazione = $_POST['anno_pubblicazione'];
    $isbn = $_POST['isbn'];
    $id_autore = $_POST['id_autore'];
    
    $sql = "INSERT INTO Libri (titolo, anno_pubblicazione, isbn, id_autore) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titolo, $anno_pubblicazione, $isbn, $id_autore]);
    $message = "Libro aggiunto con successo!";
}

if (isset($_POST['aggiungi_prestito'])) {
    $id_libro = $_POST['id_libro'];
    $id_utente = $_POST['id_utente'];
    $data_inizio = $_POST['data_inizio'];
    $data_fine_prevista = $_POST['data_fine_prevista'];
    
    $sql = "INSERT INTO Prestiti (id_libro, id_utente, data_inizio, data_fine_prevista, restituito) VALUES (?, ?, ?, ?, FALSE)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_libro, $id_utente, $data_inizio, $data_fine_prevista]);
    $message = "Prestito registrato con successo!";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Biblioteca</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        .message {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #667eea;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .btn-restituisci {
            background: #ff6b6b;
            padding: 5px 10px;
            font-size: 14px;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-restituito {
            background-color: #4CAF50;
            color: white;
        }
        .badge-non-restituito {
            background-color: #ff9800;
            color: white;
        }
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Gestione Biblioteca</h1>
        
        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="section">
                <h2>➕ Aggiungi Nuovo Libro</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Titolo:</label>
                        <input type="text" name="titolo" required>
                    </div>
                    <div class="form-group">
                        <label>Anno Pubblicazione:</label>
                        <input type="number" name="anno_pubblicazione" required>
                    </div>
                    <div class="form-group">
                        <label>ISBN:</label>
                        <input type="text" name="isbn" required>
                    </div>
                    <div class="form-group">
                        <label>Autore:</label>
                        <select name="id_autore" required>
                            <option value="">Seleziona un autore</option>
                            <?php
                            $stmt = $pdo->query("SELECT id_autore, nome, cognome FROM Autori ORDER BY cognome");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id_autore']}'>{$row['cognome']} {$row['nome']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="aggiungi_libro">Aggiungi Libro</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📖 Registra Nuovo Prestito</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Libro:</label>
                        <select name="id_libro" required>
                            <option value="">Seleziona un libro</option>
                            <?php
                            $sql = "SELECT l.id_libro, l.titolo, a.cognome, a.nome 
                                    FROM Libri l 
                                    JOIN Autori a ON l.id_autore = a.id_autore 
                                    ORDER BY l.titolo";
                            $stmt = $pdo->query($sql);
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id_libro']}'>{$row['titolo']} - {$row['cognome']} {$row['nome']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Utente:</label>
                        <select name="id_utente" required>
                            <option value="">Seleziona un utente</option>
                            <?php
                            $stmt = $pdo->query("SELECT id_utente, nome, cognome FROM Utenti ORDER BY cognome");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id_utente']}'>{$row['cognome']} {$row['nome']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Data Inizio:</label>
                        <input type="date" name="data_inizio" required>
                    </div>
                    <div class="form-group">
                        <label>Data Fine Prevista:</label>
                        <input type="date" name="data_fine_prevista" required>
                    </div>
                    <button type="submit" name="aggiungi_prestito">Registra Prestito</button>
                </form>
            </div>
        </div>
        
        <div class="section">
            <h2>🔍 Prestiti per Utente</h2>
            <form method="GET" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label>Seleziona Utente:</label>
                    <select name="id_utente_ricerca" onchange="this.form.submit()">
                        <option value="">-- Seleziona un utente --</option>
                        <?php
                        $stmt = $pdo->query("SELECT id_utente, nome, cognome FROM Utenti ORDER BY cognome");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = (isset($_GET['id_utente_ricerca']) && $_GET['id_utente_ricerca'] == $row['id_utente']) ? 'selected' : '';
                            echo "<option value='{$row['id_utente']}' $selected>{$row['cognome']} {$row['nome']}</option>";
                        }
                        ?>
                    </select>
                </div>
            </form>
            
            <?php if (isset($_GET['id_utente_ricerca']) && $_GET['id_utente_ricerca']): 
                $id_utente = $_GET['id_utente_ricerca'];
                
                $stmt = $pdo->prepare("SELECT nome, cognome FROM Utenti WHERE id_utente = ?");
                $stmt->execute([$id_utente]);
                $utente = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $sql = "SELECT p.id_prestito, l.titolo, a.cognome as autore_cognome, a.nome as autore_nome, 
                               p.data_inizio, p.data_fine_prevista, p.restituito
                        FROM Prestiti p
                        JOIN Libri l ON p.id_libro = l.id_libro
                        JOIN Autori a ON l.id_autore = a.id_autore
                        WHERE p.id_utente = ?
                        ORDER BY p.data_inizio DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_utente]);
                $prestiti = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                
                <h3>Prestiti di <?php echo $utente['cognome'] . ' ' . $utente['nome']; ?></h3>
                
                <?php if (count($prestiti) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Titolo</th>
                                <th>Autore</th>
                                <th>Data Inizio</th>
                                <th>Data Fine Prevista</th>
                                <th>Stato</th>
                                <th>Azione</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prestiti as $prestito): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($prestito['titolo']); ?></td>
                                    <td><?php echo htmlspecialchars($prestito['autore_cognome'] . ' ' . $prestito['autore_nome']); ?></td>
                                    <td><?php echo $prestito['data_inizio']; ?></td>
                                    <td><?php echo $prestito['data_fine_prevista']; ?></td>
                                    <td>
                                        <?php if ($prestito['restituito']): ?>
                                            <span class="badge badge-restituito">✓ Restituito</span>
                                        <?php else: ?>
                                            <span class="badge badge-non-restituito">⏳ In prestito</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$prestito['restituito']): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id_prestito" value="<?php echo $prestito['id_prestito']; ?>">
                                                <button type="submit" name="restituisci" class="btn-restituisci">📖 Restituisci</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #999;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Nessun prestito trovato per questo utente.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
