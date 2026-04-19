<?php
require 'config.php';

try {
    // Add categories
    $categories = ['Smartphones', 'Ordinateurs portables', 'Accessoires audio', 'Écrans', 'Stockage', 'Connectique'];
    
    foreach ($categories as $cat) {
        $pdo->prepare("INSERT IGNORE INTO categories (name) VALUES (?)")->execute([$cat]);
    }

    // Get category IDs
    $cat_map = [];
    foreach ($pdo->query("SELECT id, name FROM categories") as $row) {
        $cat_map[$row['name']] = $row['id'];
    }

    $products = [
        ['iPhone 15 Pro Max', 'Apple', $cat_map['Smartphones'], 1200000, 5, 'Rayon A1', '2024', '512GB', 'Le dernier flagship d\'Apple avec écran Super Retina XDR et processeur A17 Pro.', 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=400&q=80'],
        ['MacBook Pro 16"', 'Apple', $cat_map['Ordinateurs portables'], 2500000, 3, 'Rayon B2', 'M3 Max', '32GB RAM, 1TB SSD', 'Ordinateur portable professionnel avec puce M3 Max.', 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=400&q=80'],
        ['AirPods Pro (2nd Gen)', 'Apple', $cat_map['Accessoires audio'], 150000, 12, 'Rayon C1', '2023', 'Batterie 6h', 'Écouteurs avec réduction active du bruit.', 'https://images.unsplash.com/photo-1606220945770-b5b6c2c9f188?w=400&q=80'],
        ['Samsung Galaxy S24 Ultra', 'Samsung', $cat_map['Smartphones'], 950000, 8, 'Rayon A2', '2024', '256GB', 'Smartphone Android premium avec S Pen et zoom 100x.', 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400&q=80'],
        ['Dell XPS 13', 'Dell', $cat_map['Ordinateurs portables'], 1800000, 4, 'Rayon B1', 'Intel Core i7', '16GB RAM, 512GB SSD', 'Ultrabook compact avec écran InfinityEdge.', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&q=80'],
        ['Sony WH-1000XM5', 'Sony', $cat_map['Accessoires audio'], 220000, 6, 'Rayon C2', '2023', 'Batterie 30h', 'Casque sans fil premium avec réduction de bruit.', 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400&q=80'],
        ['LG UltraFine 27"', 'LG', $cat_map['Écrans'], 450000, 2, 'Rayon D1', '4K UHD', '27 pouces', 'Moniteur 4K UHD avec dalle IPS premium.', 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400&q=80'],
        ['Samsung T7 Shield', 'Samsung', $cat_map['Stockage'], 80000, 15, 'Rayon E1', '2023', '1TB', 'SSD externe portable IP65 haute performance.', 'https://images.unsplash.com/photo-1597138822943-53ba6ac0e8d5?w=400&q=80'],
        ['Anker PowerCore 20K', 'Anker', $cat_map['Connectique'], 35000, 20, 'Rayon F1', '2023', '20000mAh', 'Batterie externe compacte avec charge rapide.', 'https://images.unsplash.com/photo-1609594040430-807f837ef2e5?w=400&q=80'],
        ['Logitech MX Master 3S', 'Logitech', $cat_map['Connectique'], 65000, 10, 'Rayon F2', '2023', 'Bluetooth + USB', 'Souris ergonomique sans fil professionnelle.', 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=400&q=80'],
        ['Google Pixel 8 Pro', 'Google', $cat_map['Smartphones'], 850000, 7, 'Rayon A3', '2024', '256GB', 'Smartphone avec IA et appareil photo révolutionnaire.', 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=400&q=80'],
        ['Lenovo ThinkPad X1', 'Lenovo', $cat_map['Ordinateurs portables'], 1500000, 6, 'Rayon B3', 'Core i7 Gen 13', '16GB RAM, 512GB SSD', 'Portable professionnel robuste et fiable.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80'],
        ['Bose QuietComfort 45', 'Bose', $cat_map['Accessoires audio'], 280000, 5, 'Rayon C3', '2023', 'Batterie 24h', 'Casque premium avec réduction de bruit Bose.', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80'],
        ['Dell S3422DW', 'Dell', $cat_map['Écrans'], 320000, 3, 'Rayon D2', 'Ultrawide', '34 pouces', 'Écran ultrawide 3440x1440 pour productivité.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80'],
        ['WD Red Pro 12TB', 'Western Digital', $cat_map['Stockage'], 280000, 8, 'Rayon E2', '12TB', 'Disque dur', 'Disque optimisé pour NAS et serveurs.', 'https://images.unsplash.com/photo-1552820728-8ac41f1ce891?w=400&q=80'],
        ['USB-C Hub Multiport', 'Anker', $cat_map['Connectique'], 45000, 25, 'Rayon F3', '2024', '7 ports', 'Hub USB-C complet avec HDMI et charge.', 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400&q=80'],
        ['OnePlus 12', 'OnePlus', $cat_map['Smartphones'], 780000, 9, 'Rayon A4', '2024', '512GB', 'Smartphone haute performance Snapdragon 8.', 'https://images.unsplash.com/photo-1511707267537-b85faf00021e?w=400&q=80'],
        ['ASUS ROG Strix G16', 'ASUS', $cat_map['Ordinateurs portables'], 2200000, 2, 'Rayon B4', 'RTX 4090', '32GB RAM, 1TB SSD', 'Portable gaming haute performance RTX 4090.', 'https://images.unsplash.com/photo-1588872657840-338906bb3bf3?w=400&q=80'],
        ['JBL Flip 6', 'JBL', $cat_map['Accessoires audio'], 95000, 14, 'Rayon C4', '2023', 'Batterie 12h', 'Enceinte Bluetooth portable avec son 360°.', 'https://images.unsplash.com/photo-1589003077984-894e133814c9?w=400&q=80'],
        ['ASUS ProArt PA278QV', 'ASUS', $cat_map['Écrans'], 580000, 4, 'Rayon D3', 'Professionnel', '27 pouces', 'Écran professionnel avec calibrage 100% Adobe RGB.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80'],
        ['Seagate Barracuda 4TB', 'Seagate', $cat_map['Stockage'], 65000, 11, 'Rayon E3', '4TB', 'Disque dur', 'Disque haute performance pour desktop.', 'https://images.unsplash.com/photo-1552820728-8ac41f1ce891?w=400&q=80'],
        ['Razer DeathAdder V3', 'Razer', $cat_map['Connectique'], 85000, 18, 'Rayon F4', 'Gaming', '30000 DPI', 'Souris gaming avec capteur optique haute précision.', 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=400&q=80'],
        ['Xiaomi 14 Ultra', 'Xiaomi', $cat_map['Smartphones'], 720000, 6, 'Rayon A5', '2024', '512GB', 'Smartphone haut de gamme avec appareil photo Leica.', 'https://images.unsplash.com/photo-1511707267537-b85faf00021e?w=400&q=80'],
        ['HP Pavilion 15', 'HP', $cat_map['Ordinateurs portables'], 1200000, 7, 'Rayon B5', 'Core i5', '8GB RAM, 512GB SSD', 'Portable familial polyvalent et fiable.', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&q=80'],
        ['Sennheiser Momentum 4', 'Sennheiser', $cat_map['Accessoires audio'], 320000, 4, 'Rayon C5', '2023', 'Batterie 60h', 'Casque premium avec autonomie exceptionnelle.', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80'],
        ['BenQ PD2500Q', 'BenQ', $cat_map['Écrans'], 380000, 3, 'Rayon D4', '2560x1440', '25 pouces', 'Écran QHD pour design graphique.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80'],
        ['Kingston A3000 1TB', 'Kingston', $cat_map['Stockage'], 95000, 16, 'Rayon E4', '1TB', 'SSD NVMe', 'SSD NVMe haute vitesse PCIe 4.0.', 'https://images.unsplash.com/photo-1597138822943-53ba6ac0e8d5?w=400&q=80'],
        ['Corsair K95 Platinum', 'Corsair', $cat_map['Connectique'], 150000, 8, 'Rayon F5', 'Gaming', 'Mécanique RGB', 'Clavier gaming mécanique avec Cherry MX.', 'https://images.unsplash.com/photo-1587829191301-72dd5e53c2bf?w=400&q=80'],
        ['Samsung Galaxy A54', 'Samsung', $cat_map['Smartphones'], 520000, 13, 'Rayon A6', '2024', '128GB', 'Smartphone milieu de gamme avec AMOLED 120Hz.', 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400&q=80'],
        ['Acer Aspire 5', 'Acer', $cat_map['Ordinateurs portables'], 950000, 5, 'Rayon B6', 'Ryzen 5', '8GB RAM, 512GB SSD', 'Portable équilibré avec GPU dédié.', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&q=80'],
        ['Marshall Acton III', 'Marshall', $cat_map['Accessoires audio'], 185000, 6, 'Rayon C6', '2023', 'Batterie 20h', 'Enceinte Bluetooth rétro premium.', 'https://images.unsplash.com/photo-1589003077984-894e133814c9?w=400&q=80'],
        ['ViewSonic VP2468a', 'ViewSonic', $cat_map['Écrans'], 340000, 4, 'Rayon D5', '24"', '1920x1200', 'Écran professionnel calibré.', 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80'],
        ['Crucial P5 Plus 2TB', 'Crucial', $cat_map['Stockage'], 125000, 10, 'Rayon E5', '2TB', 'SSD NVMe', 'SSD rapide PCIe 4.0 avec cache DRAM.', 'https://images.unsplash.com/photo-1597138822943-53ba6ac0e8d5?w=400&q=80'],
        ['SteelSeries Arctis 9', 'SteelSeries', $cat_map['Connectique'], 120000, 12, 'Rayon F6', 'Gaming', 'Dual wireless', 'Casque gaming sans fil dual connection.', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80'],
        ['Motorola Edge 50', 'Motorola', $cat_map['Smartphones'], 650000, 8, 'Rayon A7', '2024', '256GB', 'Smartphone abordable avec 50MP.', 'https://images.unsplash.com/photo-1511707267537-b85faf00021e?w=400&q=80'],
        ['MSI Bravo 15', 'MSI', $cat_map['Ordinateurs portables'], 1680000, 3, 'Rayon B7', 'Ryzen 7 + RTX 4060', '16GB RAM, 512GB SSD', 'Portable gaming budget Ryzen 7 RTX 4060.', 'https://images.unsplash.com/photo-1588872657840-338906bb3bf3?w=400&q=80'],
        ['Philips Fidelio L3', 'Philips', $cat_map['Accessoires audio'], 240000, 5, 'Rayon C7', '2023', 'Batterie 35h', 'Casque sans fil avec son neutre.', 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80'],
        ['LG 27UP550', 'LG', $cat_map['Écrans'], 520000, 2, 'Rayon D6', '4K 27"', '3840x2160', 'Écran 4K USB-C courbe profesionnelle.', 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400&q=80'],
    ];

    $insert = $pdo->prepare("INSERT INTO accessories (name, brand, category_id, price, stock_quantity, shelf_location, version, capacity, description, image_url) VALUES (?,?,?,?,?,?,?,?,?,?)");
    
    $added = 0;
    foreach ($products as $p) {
        try {
            $insert->execute($p);
            $added++;
        } catch (Exception $e) {
            // Skip duplicates
        }
    }

    echo json_encode(['success' => true, 'added' => $added, 'total' => count($products)]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>